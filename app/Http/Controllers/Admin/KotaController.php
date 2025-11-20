<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data kota dari database
        $kotas = Kota::orderBy('created_at', 'desc')->get();

        // Kirim data ke view
        return view('admin.kota.index', compact('kotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama_kota' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle file upload
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $gambar = $request->file('gambar');
                $gambarName = time() . '_' . Str::slug($request->nama_kota) . '.' . $gambar->getClientOriginalExtension();
                $gambarPath = $gambar->storeAs('kota_images', $gambarName, 'public');
            }

            // Create new kota
            Kota::create([
                'nama_kota' => $request->nama_kota,
                'deskripsi' => $request->deskripsi,
                'gambar' => $gambarPath,
                'slug' => Str::slug($request->nama_kota),
            ]);

            return redirect()->route('admin.kota.index')
                ->with('success', 'Kota berhasil ditambahkan!');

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
        $kota = Kota::findOrFail($id);
        return view('admin.kota.show', compact('kota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kota = Kota::findOrFail($id);
        return view('admin.kota.edit', compact('kota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kota = Kota::findOrFail($id);

        // Check for duplicates manually (excluding current record)
        $existingCity = Kota::where('nama_kota', $request->nama_kota)
                           ->where('id', '!=', $kota->id)
                           ->first();
        
        if ($existingCity) {
            return redirect()->back()
                ->with('error', 'Nama kota sudah ada dalam database')
                ->withInput();
        }

        // Validasi data
        $request->validate([
            'nama_kota' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|min:10',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_kota.required' => 'Nama kota wajib diisi',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Gambar harus berformat jpeg, png, jpg, atau gif',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        try {
            // Handle file upload
            $gambarPath = $kota->gambar;
            if ($request->hasFile('gambar')) {
                // Delete old image if exists
                if ($kota->gambar && Storage::disk('public')->exists($kota->gambar)) {
                    Storage::disk('public')->delete($kota->gambar);
                }

                $gambar = $request->file('gambar');
                $gambarName = time() . '_' . Str::slug($request->nama_kota) . '.' . $gambar->getClientOriginalExtension();
                $gambarPath = $gambar->storeAs('kota_images', $gambarName, 'public');
            }

            // Update kota
            $kota->update([
                'nama_kota' => $request->nama_kota,
                'deskripsi' => $request->deskripsi,
                'gambar' => $gambarPath,
                'slug' => Str::slug($request->nama_kota),
            ]);

            return redirect()->route('admin.kota.index')
                ->with('success', 'Kota berhasil diperbarui!');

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
            $kota = Kota::findOrFail($id);

            // Delete image if exists
            if ($kota->gambar && Storage::disk('public')->exists($kota->gambar)) {
                Storage::disk('public')->delete($kota->gambar);
            }

            $kota->delete();

            return redirect()->route('admin.kota.index')
                ->with('success', 'Kota berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * API endpoint untuk mendapatkan data kota (jika diperlukan)
     */
    public function apiKotas()
    {
        $kotas = Kota::select('id', 'nama_kota', 'slug')->get();
        return response()->json($kotas);
    }

    /**
     * Search kota
     */
    public function search(Request $request)
    {
        $search = $request->get('search');

        $kotas = Kota::where('nama_kota', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin.kota.index', compact('kotas'));
    }
}
