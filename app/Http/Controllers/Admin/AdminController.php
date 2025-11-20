<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\Kota;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display admin dashboard - HANYA VIEW STATS & DATA
     */
    public function dashboard()
    {
        $hotels = Hotel::with('kota')->latest()->take(6)->get();
        $total_hotels = Hotel::count();
        $total_kamar = Room::count();
        $total_kota = Kota::count();
        $total_users = User::where('role', 'user')->count();
        $total_owners = User::where('role', 'owner')->count(); // ✅ TAMBAH INI

        return view('admin.dashboard', compact(
            'hotels',
            'total_hotels',
            'total_kamar',
            'total_kota',
            'total_users',
            'total_owners' // ✅ TAMBAH INI
        ));
    }

    /**
     * OWNER MANAGEMENT - METHOD BARU
     */
    public function owners()
    {
        $owners = User::where('role', 'owner')->get();
        return view('admin.owners.index', compact('owners'));
    }

    public function createOwner()
    {
        $cities = Kota::all();
        return view('admin.owners.create', compact('cities'));
    }

    public function storeOwner(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'phone' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'owner',
        ]);

        return redirect()->route('admin.owners.index')
            ->with('success', 'Owner berhasil ditambahkan!');
    }

    /**
     * KAMAR MANAGEMENT - METHOD BARU
     */
    public function kamar()
    {
        $rooms = Room::with(['hotel', 'hotel.kota'])->get();
        return view('admin.kamar.index', compact('rooms'));
    }

    /**
     * KOTA MANAGEMENT - METHOD BARU
     */
    public function kota()
    {
        $cities = Kota::all();
        return view('admin.kota.index', compact('cities'));
    }

    /**
     * Display a listing of hotels - KELOLA HOTEL
     */
    public function index()
    {
        $hotels = Hotel::with(['kota', 'rooms'])->latest()->get();
        $kota = Kota::all();
        return view('admin.hotel.index', compact('hotels', 'kota'));
    }

    /**
     * Show the form for creating a new hotel - FORM TAMBAH HOTEL
     */
    public function create()
    {
        $kota = Kota::all();
        return view('admin.hotel.create', compact('kota'));
    }

    /**
     * Store a newly created hotel - SIMPAN HOTEL BARU
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'kota_id' => 'required|exists:kota,id',
            'alamat' => 'required|string|max:500',
            'harga_per_malam' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'rating' => 'nullable|numeric|min:1|max:5',
            'fasilitas' => 'nullable|array',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('hotels', 'public');
        }

        // Convert fasilitas array to string
        if ($request->has('fasilitas')) {
            $validated['fasilitas'] = implode(',', $request->fasilitas);
        } else {
            $validated['fasilitas'] = null;
        }

        Hotel::create($validated);

        return redirect()->route('admin.hotel.index')
            ->with('success', 'Hotel berhasil ditambahkan!');
    }

    /**
     * Display the specified hotel - DETAIL HOTEL
     */
    public function show($id)
    {
        $hotel = Hotel::with(['kota', 'rooms'])->findOrFail($id);
        return view('admin.hotel.show', compact('hotel'));
    }

    /**
     * Show the form for editing the specified hotel - FORM EDIT HOTEL
     */
    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        $kota = Kota::all();
        return view('admin.hotel.edit', compact('hotel', 'kota'));
    }

    /**
     * Update the specified hotel - UPDATE HOTEL
     */
    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'kota_id' => 'required|exists:kota,id',
            'alamat' => 'required|string|max:500',
            'harga_per_malam' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'rating' => 'nullable|numeric|min:1|max:5',
            'fasilitas' => 'nullable|array',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($hotel->gambar && Storage::disk('public')->exists($hotel->gambar)) {
                Storage::disk('public')->delete($hotel->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('hotels', 'public');
        } else {
            // Keep the old image if no new image uploaded
            $validated['gambar'] = $hotel->gambar;
        }

        // Convert fasilitas array to string
        if ($request->has('fasilitas')) {
            $validated['fasilitas'] = implode(',', $request->fasilitas);
        } else {
            $validated['fasilitas'] = $hotel->fasilitas;
        }

        $hotel->update($validated);

        return redirect()->route('admin.hotel.index')
            ->with('success', 'Hotel berhasil diperbarui!');
    }

    /**
     * Remove the specified hotel - HAPUS HOTEL
     */
    public function destroy($id)
    {
        $hotel = Hotel::findOrFail($id);

        // Check if hotel has rooms
        if ($hotel->rooms()->exists()) {
            return redirect()->route('admin.hotel.index')
                ->with('error', 'Tidak dapat menghapus hotel yang memiliki kamar');
        }

        // Delete image if exists
        if ($hotel->gambar && Storage::disk('public')->exists($hotel->gambar)) {
            Storage::disk('public')->delete($hotel->gambar);
        }

        $hotel->delete();

        return redirect()->route('admin.hotel.index')
            ->with('success', 'Hotel berhasil dihapus!');
    }

    /**
     * USER MANAGEMENT
     */
    public function users()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'phone' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'user',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->all());

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus!');
    }

    /**
     * BOOKING MANAGEMENT
     */
    public function bookings()
    {
        $bookings = Booking::with(['user', 'room', 'room.hotel'])->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function confirmBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'confirmed']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dikonfirmasi!');
    }

    public function cancelBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dibatalkan!');
    }

    /**
     * REPORTS
     */
    public function reports()
    {
        return view('admin.reports.index');
    }

    public function bookingReport()
    {
        $bookings = Booking::with(['user', 'room'])->get();
        return view('admin.reports.booking', compact('bookings'));
    }

    public function revenueReport()
    {
        $revenue = Booking::where('status', 'confirmed')
            ->selectRaw('SUM(total_harga) as total_revenue, COUNT(*) as total_bookings')
            ->first();

        $monthlyRevenue = Booking::where('status', 'confirmed')
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(total_harga) as revenue')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.reports.revenue', compact('revenue', 'monthlyRevenue'));
    }
}
