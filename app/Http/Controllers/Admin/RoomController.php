<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Kota;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil hotel milik owner yang login
        $hotel = Hotel::where('admin_id', auth()->id())->first();

        // Jika hotel belum dibuat, tampilkan pesan error di halaman kamar
        if (!$hotel) {
            $rooms = [];
            $cities = Kota::all();

            return view('owner.kamar', compact('rooms', 'cities', 'hotel'))
                ->with('error', 'Anda harus membuat profile hotel terlebih dahulu sebelum mengelola kamar.');
        }

        // Ambil kamar yang terkait dengan hotel owner
        $rooms = Room::where('hotel_id', $hotel->id)->get();
        $cities = Kota::all();

        return view('owner.kamar', compact('rooms', 'cities', 'hotel'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Dapatkan hotel owner terlebih dahulu
        $hotel = Hotel::where('admin_id', auth()->id())->first();

        if (!$hotel) {
            return redirect()->route('owner.kamar')
                ->with('error', 'Hotel tidak ditemukan. Silahkan buat profile hotel terlebih dahulu.');
        }

        // Validasi data
        $validated = $request->validate([
            'nama_kamar' => 'required|string|max:255',
            'nomor_kamar' => 'required|string|max:10|unique:rooms,nomor_kamar',
            'tipe_kamar' => 'required|in:standard,deluxe,suite',
            'kota_id' => 'required|exists:kotas,id',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:available,occupied,maintenance',
            'fasilitas' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('room-photos', 'public');
        }

        // Tambahkan hotel_id ke data yang divalidasi
        $validated['hotel_id'] = $hotel->id;

        try {
            Room::create($validated);

            return redirect()->route('owner.kamar')
                ->with('success', 'Kamar berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Hapus file yang sudah diupload jika ada error
            if (isset($validated['foto'])) {
                Storage::disk('public')->delete($validated['foto']);
            }

            return redirect()->route('owner.kamar')
                ->with('error', 'Gagal menambah kamar: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $room = Room::findOrFail($id);

            // Authorization check - pastikan room milik hotel owner
            $hotel = Hotel::where('admin_id', auth()->id())->first();

            if (!$hotel || $room->hotel_id !== $hotel->id) {
                abort(403, 'Unauthorized action.');
            }

            // Hapus foto jika ada
            if ($room->foto) {
                Storage::disk('public')->delete($room->foto);
            }

            $room->delete();

            return redirect()->route('owner.kamar')
                ->with('success', 'Kamar berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->route('owner.kamar')
                ->with('error', 'Gagal menghapus kamar: ' . $e->getMessage());
        }
    }
}
