<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Kota;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kamars = Kamar::with(['hotel.kota'])
                      ->orderBy('created_at', 'desc')
                      ->get();

        return view('admin.kamar.index', compact('kamars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kotas = Kota::orderBy('nama_kota')->get();
        $hotels = Hotel::with('kota')->orderBy('nama_hotel')->get();

        // Debug: pastikan data ada
        if ($kotas->isEmpty()) {
            Kota::create(['nama_kota' => 'Jakarta', 'provinsi' => 'DKI Jakarta']);
            Kota::create(['nama_kota' => 'Bandung', 'provinsi' => 'Jawa Barat']);
            $kotas = Kota::orderBy('nama_kota')->get();
        }

        if ($hotels->isEmpty()) {
            // Buat hotel sample jika kosong
            $jakarta = $kotas->where('nama_kota', 'Jakarta')->first();
            Hotel::create([
                'nama_hotel' => 'Sample Hotel Jakarta',
                'deskripsi' => 'Hotel sample',
                'lokasi' => 'Jakarta',
                'harga_per_malam' => 500000,
                'admin_id' => 1,
                'kota_id' => $jakarta->id ?? 1
            ]);
            $hotels = Hotel::with('kota')->orderBy('nama_hotel')->get();
        }

        return view('admin.kamar.create', compact('kotas', 'hotels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'nama_kamar' => 'required|string|max:255',
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'required|string|min:10',
            'fasilitas' => 'required|string|min:5',
            'jumlah_kamar_tersedia' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $gambar = $request->file('gambar');
                $gambarName = time() . '_' . Str::slug($request->nama_kamar) . '.' . $gambar->getClientOriginalExtension();
                $gambarPath = $gambar->storeAs('kamar_images', $gambarName, 'public');
            }

            Kamar::create([
                'hotel_id' => $request->hotel_id,
                'nama_kamar' => $request->nama_kamar,
                'tipe_kamar' => $request->tipe_kamar,
                'harga_per_malam' => $request->harga_per_malam,
                'kapasitas' => $request->kapasitas,
                'deskripsi' => $request->deskripsi,
                'fasilitas' => $request->fasilitas,
                'jumlah_kamar_tersedia' => $request->jumlah_kamar_tersedia,
                'gambar' => $gambarPath,
                'slug' => Str::slug($request->nama_kamar . ' ' . time()),
            ]);

            return redirect()->route('admin.kamar.index')
                ->with('success', 'Kamar berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kamar = Kamar::with(['hotel.kota'])->findOrFail($id);
        return view('admin.kamar.show', compact('kamar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kamar = Kamar::findOrFail($id);
        $kotas = Kota::orderBy('nama_kota')->get();
        $hotels = Hotel::orderBy('nama_hotel')->get();

        return view('admin.kamar.edit', compact('kamar', 'kotas', 'hotels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kamar = Kamar::findOrFail($id);

        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'nama_kamar' => 'required|string|max:255',
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'required|string|min:10',
            'fasilitas' => 'required|string|min:5',
            'jumlah_kamar_tersedia' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $gambarPath = $kamar->gambar;
            if ($request->hasFile('gambar')) {
                if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
                    Storage::disk('public')->delete($kamar->gambar);
                }

                $gambar = $request->file('gambar');
                $gambarName = time() . '_' . Str::slug($request->nama_kamar) . '.' . $gambar->getClientOriginalExtension();
                $gambarPath = $gambar->storeAs('kamar_images', $gambarName, 'public');
            }

            $kamar->update([
                'hotel_id' => $request->hotel_id,
                'nama_kamar' => $request->nama_kamar,
                'tipe_kamar' => $request->tipe_kamar,
                'harga_per_malam' => $request->harga_per_malam,
                'kapasitas' => $request->kapasitas,
                'deskripsi' => $request->deskripsi,
                'fasilitas' => $request->fasilitas,
                'jumlah_kamar_tersedia' => $request->jumlah_kamar_tersedia,
                'gambar' => $gambarPath,
                'slug' => Str::slug($request->nama_kamar . ' ' . $kamar->id),
            ]);

            return redirect()->route('admin.kamar.index')
                ->with('success', 'Kamar berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $kamar = Kamar::findOrFail($id);

            if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
                Storage::disk('public')->delete($kamar->gambar);
            }

            $kamar->delete();

            return redirect()->route('admin.kamar.index')
                ->with('success', 'Kamar berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get hotels by kota
     */
    public function getHotelsByKota($kotaId)
    {
        try {
            $hotels = Hotel::where('kota_id', $kotaId)
                          ->orderBy('nama_hotel')
                          ->get(['id', 'nama_hotel']);

            // Debug log
            \Log::info('Hotels for kota ' . $kotaId . ': ' . $hotels->count());

            return response()->json($hotels);
        } catch (\Exception $e) {
            \Log::error('Error getting hotels: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal mengambil data hotel', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Search kamar
     */
    public function search(Request $request)
    {
        $search = $request->get('search');

        $kamars = Kamar::with(['hotel.kota'])
                      ->where('nama_kamar', 'like', '%' . $search . '%')
                      ->orWhere('tipe_kamar', 'like', '%' . $search . '%')
                      ->orWhere('deskripsi', 'like', '%' . $search . '%')
                      ->orWhereHas('hotel', function($query) use ($search) {
                          $query->where('nama_hotel', 'like', '%' . $search . '%');
                      })
                      ->orderBy('created_at', 'desc')
                      ->get();

        return view('admin.kamar.index', compact('kamars'));
    }
}
