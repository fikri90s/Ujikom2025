<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    public function create()
    {
        // Cek apakah owner sudah punya hotel
        $hotel = Hotel::where('admin_id', auth()->id())->first();

        if ($hotel) {
            return redirect()->route('owner.dashboard')
                ->with('info', 'Anda sudah memiliki hotel.');
        }

        return view('owner.hotels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'telepon' => 'required|string|max:15',
            'email' => 'required|email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('hotel-photos', 'public');
        }

        // Tambahkan admin_id
        $validated['admin_id'] = auth()->id();

        try {
            Hotel::create($validated);

            return redirect()->route('owner.dashboard')
                ->with('success', 'Hotel berhasil dibuat!');

        } catch (\Exception $e) {
            // Hapus file yang sudah diupload jika ada error
            if (isset($validated['foto'])) {
                Storage::disk('public')->delete($validated['foto']);
            }

            return redirect()->back()
                ->with('error', 'Gagal membuat hotel: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function profile()
    {
        $hotel = Hotel::where('admin_id', auth()->id())->first();

        if (!$hotel) {
            return redirect()->route('owner.hotels.create')
                ->with('error', 'Anda harus membuat hotel terlebih dahulu.');
        }

        return view('owner.hotels.profile', compact('hotel'));
    }

    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);

        // Authorization check
        if ($hotel->admin_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('owner.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

        // Authorization check
        if ($hotel->admin_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'telepon' => 'required|string|max:15',
            'email' => 'required|email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($hotel->foto) {
                Storage::disk('public')->delete($hotel->foto);
            }
            $validated['foto'] = $request->file('foto')->store('hotel-photos', 'public');
        }

        $hotel->update($validated);

        return redirect()->route('owner.profile-hotel')
            ->with('success', 'Profile hotel berhasil diperbarui!');
    }
}
