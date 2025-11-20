<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Kota;
use App\Models\Hotel;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
    // ==================== DASHBOARD ====================
    public function dashboard()
    {
        try {
            // Ambil hotel milik owner
            $hotel = $this->getOrCreateHotel();

            // Statistik dashboard
            $totalRooms = Kamar::where('hotel_id', $hotel->id)->count();
            $availableRooms = Kamar::where('hotel_id', $hotel->id)
                                ->where('status', 'tersedia')
                                ->count();
            $occupiedRooms = Kamar::where('hotel_id', $hotel->id)
                               ->where('status', 'tidak_tersedia')
                               ->count();

            // Pendapatan bulan ini
            $monthlyRevenue = Booking::whereHas('kamar', function($query) use ($hotel) {
                $query->where('hotel_id', $hotel->id);
            })->whereMonth('created_at', now()->month)
            ->sum('total_price');

            // Booking terbaru
            $recentBookings = Booking::whereHas('kamar', function($query) use ($hotel) {
                $query->where('hotel_id', $hotel->id);
            })->with(['kamar', 'user'])
            ->latest()
            ->take(5)
            ->get();

            return view('owner.dashboard', compact(
                'totalRooms',
                'availableRooms',
                'occupiedRooms',
                'monthlyRevenue',
                'recentBookings'
            ));

        } catch (\Exception $e) {
            return view('owner.dashboard')->with('error', 'Error loading dashboard: ' . $e->getMessage());
        }
    }

    // ==================== KELOLA KAMAR ====================
    public function kamar()
    {
        try {
            $hotel = $this->getOrCreateHotel();
            $rooms = Kamar::where('hotel_id', $hotel->id)->get();
            $cities = Kota::all();

            return view('owner.kamar', compact('hotel', 'rooms', 'cities'));

        } catch (\Exception $e) {
            $rooms = collect();
            $cities = [];
            $hotel = null;
            return view('owner.kamar', compact('hotel', 'rooms', 'cities'))->with('error', 'Error loading rooms');
        }
    }

    public function storeKamar(Request $request)
    {
        try {
            // Validasi
            $request->validate([
                'nama_kamar' => 'required|string|max:255',
                'tipe_kamar' => 'required|string|max:100',
                'harga_per_malam' => 'required|numeric|min:0',
                'kapasitas' => 'required|integer|min:1',
                'deskripsi' => 'nullable|string',
                'fasilitas' => 'nullable|string',
                'gambar' => 'nullable|image|max:2048',
                'status' => 'required|in:tersedia,tidak_tersedia,maintenance'
            ]);

            $hotel = $this->getOrCreateHotel();

            // Handle upload gambar
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $gambarPath = $request->file('gambar')->store('kamars', 'public');
            }

            // Buat kamar baru
            Kamar::create([
                'hotel_id' => $hotel->id,
                'nama_kamar' => $request->nama_kamar,
                'tipe_kamar' => $request->tipe_kamar,
                'harga_per_malam' => $request->harga_per_malam,
                'kapasitas' => $request->kapasitas,
                'deskripsi' => $request->deskripsi,
                'fasilitas' => $request->fasilitas ?: 'Tidak ada fasilitas',
                'gambar' => $gambarPath,
                'jumlah_kamar_tersedia' => 1,
                'status' => $request->status,
                'slug' => \Illuminate\Support\Str::slug($request->nama_kamar . '-' . time())
            ]);

            return redirect()->route('owner.kamar')->with('success', 'Kamar berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambah kamar: ' . $e->getMessage());
        }
    }

    public function editKamar($id)
    {
        try {
            $hotel = $this->getOrCreateHotel();
            $room = Kamar::where('id', $id)->where('hotel_id', $hotel->id)->first();
            
            if (!$room) {
                return redirect()->route('owner.kamar')->with('error', 'Kamar tidak ditemukan');
            }
            
            $cities = Kota::all();
            
            return response()->json([
                'success' => true,
                'room' => $room,
                'cities' => $cities
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function updateKamar(Request $request, $id)
    {
        try {
            $hotel = $this->getOrCreateHotel();
            $room = Kamar::where('id', $id)->where('hotel_id', $hotel->id)->first();
            
            if (!$room) {
                return redirect()->route('owner.kamar')->with('error', 'Kamar tidak ditemukan');
            }

            // Validasi
            $request->validate([
                'nama_kamar' => 'required|string|max:255',
                'tipe_kamar' => 'required|string|max:100',
                'harga_per_malam' => 'required|numeric|min:0',
                'kapasitas' => 'required|integer|min:1',
                'deskripsi' => 'nullable|string',
                'fasilitas' => 'nullable|string',
                'gambar' => 'nullable|image|max:2048',
                'status' => 'required|in:tersedia,tidak_tersedia,maintenance'
            ]);

            // Handle upload gambar
            $gambarPath = $room->gambar;
            if ($request->hasFile('gambar')) {
                // Hapus gambar lama jika ada
                if ($room->gambar) {
                    Storage::disk('public')->delete($room->gambar);
                }
                $gambarPath = $request->file('gambar')->store('kamars', 'public');
            }

            // Update kamar
            $room->update([
                'nama_kamar' => $request->nama_kamar,
                'tipe_kamar' => $request->tipe_kamar,
                'harga_per_malam' => $request->harga_per_malam,
                'kapasitas' => $request->kapasitas,
                'deskripsi' => $request->deskripsi,
                'fasilitas' => $request->fasilitas ?: 'Tidak ada fasilitas',
                'gambar' => $gambarPath,
                'status' => $request->status,
                'slug' => \Illuminate\Support\Str::slug($request->nama_kamar . '-' . time())
            ]);

            return redirect()->route('owner.kamar')->with('success', 'Kamar berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate kamar: ' . $e->getMessage());
        }
    }

    public function deleteKamar($id)
    {
        try {
            $room = Kamar::find($id);

            if (!$room) {
                return redirect()->back()->with('error', 'Kamar tidak ditemukan');
            }

            // Hapus gambar jika ada
            if ($room->gambar) {
                Storage::disk('public')->delete($room->gambar);
            }

            $room->delete();

            return redirect()->route('owner.kamar')->with('success', 'Kamar berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus kamar: ' . $e->getMessage());
        }
    }

    // ==================== BOOKING MANAGEMENT ====================
    public function bookings()
    {
        try {
            $hotel = $this->getOrCreateHotel();
            $bookings = Booking::whereHas('kamar', function($query) use ($hotel) {
                $query->where('hotel_id', $hotel->id);
            })->with(['kamar', 'user', 'payment'])
            ->latest()
            ->paginate(15);

            return view('owner.bookings', compact('bookings'));
        } catch (\Exception $e) {
            $bookings = collect();
            return view('owner.bookings', compact('bookings'))->with('error', 'Error loading bookings');
        }
    }

    public function confirmBooking($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $booking->update(['status' => 'confirmed']);
            return redirect()->back()->with('success', 'Booking berhasil dikonfirmasi');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengkonfirmasi booking');
        }
    }

    public function cancelBooking($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $booking->update(['status' => 'cancelled']);
            return redirect()->back()->with('success', 'Booking berhasil dibatalkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan booking');
        }
    }

    // ==================== RIWAYAT ====================
    public function riwayat()
    {
        try {
            $hotel = $this->getOrCreateHotel();

            // Ambil booking untuk hotel ini
            $bookings = Booking::whereHas('kamar', function($query) use ($hotel) {
                $query->where('hotel_id', $hotel->id);
            })->with(['kamar', 'user'])
            ->latest()
            ->get();

            return view('owner.riwayat', compact('bookings'));

        } catch (\Exception $e) {
            $bookings = collect();
            return view('owner.riwayat', compact('bookings'))->with('error', 'Error loading history');
        }
    }

    // ==================== KELOLA KASIR ====================
    public function kelolaKasir()
    {
        try {
            // Ambil user dengan role kasir
            $cashiers = User::where('role', 'cashier')->get();

            return view('owner.kelola-kasir', compact('cashiers'));

        } catch (\Exception $e) {
            $cashiers = collect();
            return view('owner.kelola-kasir', compact('cashiers'))->with('error', 'Error loading cashiers');
        }
    }

    // ==================== PROFILE HOTEL ====================
    public function profileHotel()
    {
        try {
            $hotel = $this->getOrCreateHotel();
            $cities = Kota::all();

            return view('owner.profile-hotel', compact('hotel', 'cities'));

        } catch (\Exception $e) {
            $hotel = $this->getOrCreateHotel();
            $cities = collect();
            return view('owner.profile-hotel', compact('hotel', 'cities'))->with('error', 'Error loading hotel profile');
        }
    }

    public function updateProfileHotel(Request $request)
    {
        try {
            $hotel = $this->getOrCreateHotel();

            // Validasi
            $request->validate([
                'nama_hotel' => 'required|string|max:255',
                'alamat' => 'required|string',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|image|max:2048'
            ]);

            // Handle upload gambar
            if ($request->hasFile('gambar')) {
                // Hapus gambar lama jika ada
                if ($hotel->gambar) {
                    Storage::disk('public')->delete($hotel->gambar);
                }
                $gambarPath = $request->file('gambar')->store('hotels', 'public');
                $hotel->gambar = $gambarPath;
            }

            // Update data hotel
            $hotel->update([
                'nama_hotel' => $request->nama_hotel,
                'alamat' => $request->alamat,
                'deskripsi' => $request->deskripsi,
            ]);

            return redirect()->route('owner.profile-hotel')->with('success', 'Profile hotel berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate profile hotel: ' . $e->getMessage());
        }
    }

    // ==================== HELPER METHODS ====================
    private function getOrCreateHotel()
    {
        // Cari hotel berdasarkan user_id owner yang login
        $hotel = Hotel::where('user_id', Auth::id())->first();

        if (!$hotel) {
            // Jika tidak ada hotel, redirect ke dashboard dengan error
            abort(404, 'Hotel tidak ditemukan untuk owner ini. Silakan hubungi admin.');
        }

        return $hotel;
    }
}
