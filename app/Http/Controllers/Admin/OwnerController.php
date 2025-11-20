<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\City;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
    // ==================== METHOD UNTUK MANAJEMEN KAMAR OWNER ====================

    /**
     * Menampilkan halaman manajemen kamar untuk owner
     */
    public function kamar()
    {
        try {
            // Ambil hotel milik owner yang sedang login
            $hotel = Hotel::where('user_id', auth()->id())->first();

            if (!$hotel) {
                // BUAT HOTEL OTOMATIS JIKA BELUM ADA
                $hotel = Hotel::create([
                    'user_id' => auth()->id(),
                    'nama_hotel' => 'Hotel ' . auth()->user()->name,
                    'alamat' => 'Alamat belum diisi',
                    'deskripsi' => 'Deskripsi hotel'
                ]);

                return redirect()->route('owner.kamar')->with('success', 'Hotel berhasil dibuat otomatis. Silakan tambah kamar pertama Anda!');
            }

            // Ambil kamar dari hotel ini
            $rooms = Room::where('hotel_id', $hotel->id)
                        ->with('kota')
                        ->get();

            // Ambil data kota dari database
            $cities = City::all();

            return view('owner.kamar', compact('rooms', 'cities', 'hotel'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error loading rooms: ' . $e->getMessage());
        }
    }

    /**
     * Menyimpan kamar baru
     */
    public function storeKamar(Request $request)
    {
        try {
            // Validasi data kamar
            $request->validate([
                'nama_kamar' => 'required|string|max:255',
                'nomor_kamar' => 'required|string|max:10|unique:rooms,nomor_kamar',
                'tipe_kamar' => 'required|in:standard,deluxe,suite',
                'kota_id' => 'required|exists:cities,id',
                'harga' => 'required|numeric|min:0',
                'status' => 'required|in:available,occupied,maintenance',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'fasilitas' => 'nullable|string'
            ]);

            // Ambil atau buat hotel milik owner yang sedang login
            $hotel = Hotel::where('user_id', auth()->id())->first();

            if (!$hotel) {
                // BUAT HOTEL OTOMATIS JIKA BELUM ADA
                $hotel = Hotel::create([
                    'user_id' => auth()->id(),
                    'nama_hotel' => 'Hotel ' . auth()->user()->name,
                    'alamat' => 'Alamat belum diisi',
                    'deskripsi' => 'Deskripsi hotel'
                ]);
            }

            // Handle upload foto kamar
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('room-images', 'public');
            }

            // Buat kamar baru
            Room::create([
                'hotel_id' => $hotel->id,
                'nama_kamar' => $request->nama_kamar,
                'nomor_kamar' => $request->nomor_kamar,
                'tipe_kamar' => $request->tipe_kamar,
                'kota_id' => $request->kota_id,
                'harga' => $request->harga,
                'status' => $request->status,
                'foto' => $fotoPath,
                'fasilitas' => $request->fasilitas
            ]);

            return redirect()->route('owner.kamar')->with('success', 'Kamar berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambah kamar: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus kamar
     */
    public function destroyKamar($id)
    {
        try {
            // Cari kamar berdasarkan ID
            $room = Room::findOrFail($id);

            // Ambil hotel milik owner yang sedang login
            $hotel = Hotel::where('user_id', auth()->id())->first();

            // Pastikan kamar ini milik hotel owner yang sedang login
            if (!$hotel || $room->hotel_id != $hotel->id) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus kamar ini.');
            }

            // Hapus foto kamar jika ada
            if ($room->foto) {
                Storage::disk('public')->delete($room->foto);
            }

            // Hapus kamar
            $room->delete();

            return redirect()->route('owner.kamar')->with('success', 'Kamar berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus kamar: ' . $e->getMessage());
        }
    }

    /**
     * Mengupdate kamar
     */
    public function updateKamar(Request $request, $id)
    {
        try {
            // Cari kamar berdasarkan ID
            $room = Room::findOrFail($id);

            // Ambil hotel milik owner yang sedang login
            $hotel = Hotel::where('user_id', auth()->id())->first();

            // Pastikan kamar ini milik hotel owner yang sedang login
            if (!$hotel || $room->hotel_id != $hotel->id) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengedit kamar ini.');
            }

            // Validasi data kamar
            $request->validate([
                'nama_kamar' => 'required|string|max:255',
                'nomor_kamar' => 'required|string|max:10|unique:rooms,nomor_kamar,' . $room->id,
                'tipe_kamar' => 'required|in:standard,deluxe,suite',
                'kota_id' => 'required|exists:cities,id',
                'harga' => 'required|numeric|min:0',
                'status' => 'required|in:available,occupied,maintenance',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'fasilitas' => 'nullable|string'
            ]);

            // Handle upload foto kamar baru
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($room->foto) {
                    Storage::disk('public')->delete($room->foto);
                }
                $fotoPath = $request->file('foto')->store('room-images', 'public');
                $room->foto = $fotoPath;
            }

            // Update data kamar
            $room->update([
                'nama_kamar' => $request->nama_kamar,
                'nomor_kamar' => $request->nomor_kamar,
                'tipe_kamar' => $request->tipe_kamar,
                'kota_id' => $request->kota_id,
                'harga' => $request->harga,
                'status' => $request->status,
                'fasilitas' => $request->fasilitas
            ]);

            return redirect()->route('owner.kamar')->with('success', 'Kamar berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate kamar: ' . $e->getMessage());
        }
    }

    /**
     * Mendapatkan data kamar untuk edit
     */
    public function editKamar($id)
    {
        try {
            // Cari kamar berdasarkan ID
            $room = Room::with('kota')->findOrFail($id);

            // Ambil hotel milik owner yang sedang login
            $hotel = Hotel::where('user_id', auth()->id())->first();

            // Pastikan kamar ini milik hotel owner yang sedang login
            if (!$hotel || $room->hotel_id != $hotel->id) {
                return response()->json(['error' => 'Anda tidak memiliki akses untuk mengedit kamar ini.'], 403);
            }

            return response()->json($room);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Kamar tidak ditemukan'], 404);
        }
    }

    // ==================== LIST OWNER ====================
    public function index()
    {
        try {
            // ✅ FIX: PAKAI QUERY MANUAL TANPA RELATION
            $owners = User::where('role', 'owner')->get();

            return view('admin.users.owner', compact('owners'));

        } catch (\Exception $e) {
            $owners = collect();
            return view('admin.users.owner', compact('owners'))->with('error', 'Error loading owners: ' . $e->getMessage());
        }
    }

    // ==================== TAMPILKAN FORM BUAT OWNER ====================
    public function create()
    {
        return view('admin.users.tambahowner');
    }

    // ==================== SIMPAN OWNER BARU + BUAT HOTEL ====================
    public function store(Request $request)
    {
        try {
            // Validasi data user
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8|confirmed',
                'phone' => 'required|string|max:15',

                // Data hotel
                'nama_hotel' => 'required|string|max:255',
                'alamat' => 'required|string',
                'deskripsi' => 'nullable|string',
                'foto_hotel' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ]);

            // Buat user owner
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'role' => 'owner',
                'is_active' => true,
                'email_verified_at' => now()
            ]);

            // Handle upload foto hotel
            $fotoPath = null;
            if ($request->hasFile('foto_hotel')) {
                $fotoPath = $request->file('foto_hotel')->store('hotel-images', 'public');
            }

            // Buat hotel untuk owner ini
            Hotel::create([
                'user_id' => $user->id, // Hubungkan dengan owner
                'nama_hotel' => $request->nama_hotel,
                'alamat' => $request->alamat,
                'deskripsi' => $request->deskripsi,
                'foto' => $fotoPath
            ]);

            return redirect()->route('admin.owners.index')->with('success', 'Owner berhasil ditambahkan beserta hotel!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambah owner: ' . $e->getMessage());
        }
    }

    // ==================== TAMPILKAN DETAIL OWNER ====================
    public function show($id)
    {
        try {
            $owner = User::where('role', 'owner')->findOrFail($id);
            $hotel = Hotel::where('user_id', $id)->first();

            return view('admin.owners.show', compact('owner', 'hotel'));

        } catch (\Exception $e) {
            return redirect()->route('admin.owners.index')->with('error', 'Owner tidak ditemukan');
        }
    }

    // ==================== TAMPILKAN FORM EDIT OWNER ====================
    public function edit($id)
    {
        try {
            $owner = User::where('role', 'owner')->findOrFail($id);
            $hotel = Hotel::where('user_id', $id)->first();

            return view('admin.owners.edit', compact('owner', 'hotel'));

        } catch (\Exception $e) {
            return redirect()->route('admin.owners.index')->with('error', 'Owner tidak ditemukan');
        }
    }

    // ==================== UPDATE DATA OWNER ====================
    public function update(Request $request, $id)
    {
        try {
            $owner = User::where('role', 'owner')->findOrFail($id);
            $hotel = Hotel::where('user_id', $id)->first();

            // Validasi
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $owner->id,
                'phone' => 'required|string|max:15',
                'nama_hotel' => 'required|string|max:255',
                'alamat' => 'required|string',
                'deskripsi' => 'nullable|string',
                'foto_hotel' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ]);

            // Update data user
            $owner->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone
            ]);

            // Update password jika diisi
            if ($request->password) {
                $request->validate(['password' => 'min:8|confirmed']);
                $owner->update(['password' => Hash::make($request->password)]);
            }

            // Update atau buat hotel
            if ($hotel) {
                // Handle upload foto hotel baru
                if ($request->hasFile('foto_hotel')) {
                    // Hapus foto lama jika ada
                    if ($hotel->foto) {
                        Storage::disk('public')->delete($hotel->foto);
                    }
                    $fotoPath = $request->file('foto_hotel')->store('hotel-images', 'public');
                    $hotel->foto = $fotoPath;
                }

                $hotel->update([
                    'nama_hotel' => $request->nama_hotel,
                    'alamat' => $request->alamat,
                    'deskripsi' => $request->deskripsi
                ]);
            } else {
                // Buat hotel baru jika belum ada
                $fotoPath = null;
                if ($request->hasFile('foto_hotel')) {
                    $fotoPath = $request->file('foto_hotel')->store('hotel-images', 'public');
                }

                Hotel::create([
                    'user_id' => $owner->id,
                    'nama_hotel' => $request->nama_hotel,
                    'alamat' => $request->alamat,
                    'deskripsi' => $request->deskripsi,
                    'foto' => $fotoPath
                ]);
            }

            return redirect()->route('admin.owners.index')->with('success', 'Data owner berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate owner: ' . $e->getMessage());
        }
    }

    // ==================== HAPUS OWNER ====================
    public function destroy($id)
    {
        try {
            $owner = User::where('role', 'owner')->findOrFail($id);
            $hotel = Hotel::where('user_id', $id)->first();

            // Hapus foto hotel jika ada
            if ($hotel && $hotel->foto) {
                Storage::disk('public')->delete($hotel->foto);
            }

            // Hapus hotel
            if ($hotel) {
                $hotel->delete();
            }

            // Hapus user owner
            $owner->delete();

            return redirect()->route('admin.owners.index')->with('success', 'Owner berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus owner: ' . $e->getMessage());
        }
    }

    // ==================== TOGGLE STATUS OWNER ====================
    public function toggleStatus($id)
    {
        try {
            $owner = User::where('role', 'owner')->findOrFail($id);
            $owner->update([
                'is_active' => !$owner->is_active
            ]);

            $status = $owner->is_active ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->back()->with('success', "Owner berhasil $status!");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengubah status owner');
        }
    }
}
