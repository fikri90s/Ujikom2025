<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kamar;
use App\Models\Kota;
use App\Models\Hotel;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display admin dashboard with statistics
     */
    public function dashboard()
    {
        // User Statistics
        $totalUsers = User::count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalCashiers = User::where('role', 'cashier')->count();
        $activeUsers = User::where('is_active', true)->count();

        // Other Statistics
        $totalKamar = Kamar::count();
        $totalKota = Kota::count();
        $totalHotel = Hotel::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        // Recent Activities
        $recentBookings = Booking::with(['user', 'kamar.hotel'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalOwners',
            'totalAdmins',
            'totalCashiers',
            'activeUsers',
            'totalKamar',
            'totalKota',
            'totalHotel',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'recentBookings'
        ));
    }

    /**
     * Display a listing of the users.
     */
    public function users()
    {
        $users = User::latest()->paginate(10);
        
        // Statistics
        $total_users = User::count();
        $total_owners = User::where('role', 'owner')->count();
        $total_admins = User::where('role', 'admin')->count();
        $total_cashiers = User::where('role', 'cashier')->count();
        $active_users = User::where('is_active', true)->count();
        
        return view('admin.users.index', compact('users', 'total_users', 'total_owners', 'total_admins', 'total_cashiers', 'active_users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function createUser()
    {
        $kotas = Kota::all();
        $hotels = Hotel::all();
        return view('admin.users.create', compact('kotas', 'hotels'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function storeUser(Request $request)
    {
        // Check if cities exist for owner role
        if ($request->role === 'owner' && Kota::count() === 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat membuat owner karena belum ada kota. Silakan tambahkan kota terlebih dahulu.')
                ->withInput();
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|string|in:admin,user,owner,cashier',
            'nama_hotel' => 'required_if:role,owner|nullable|string|max:255',
            'kota_id' => 'required_if:role,owner|nullable|exists:kotas,id',
            'alamat_hotel' => 'required_if:role,owner|nullable|string',
            'deskripsi_hotel' => 'required_if:role,owner|nullable|string',
            'fasilitas_hotel' => 'required_if:role,owner|nullable|array',
            'gambar_hotel' => 'nullable|image|max:2048',
            'galeri_hotel.*' => 'nullable|image|max:2048',
            'hotel_id' => 'required_if:role,cashier|nullable|exists:hotels,id',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->has('is_active');
        
        // Add hotel_id for cashier
        if ($validated['role'] === 'cashier' && $request->hotel_id) {
            $validated['hotel_id'] = $request->hotel_id;
        }

        $user = User::create($validated);

        // Auto-create hotel if role is owner
        if ($validated['role'] === 'owner') {
            $hotelData = [
                'nama_hotel' => $validated['nama_hotel'],
                'kota_id' => $validated['kota_id'],
                'alamat' => $validated['alamat_hotel'],
                'deskripsi' => $validated['deskripsi_hotel'],
                'fasilitas' => is_array($validated['fasilitas_hotel']) ? implode(', ', $validated['fasilitas_hotel']) : $validated['fasilitas_hotel'],
                'harga_per_malam' => 500000, // Default price
                'user_id' => $user->id,
                'status' => 'active'
            ];

            // Handle hotel photo upload
            if ($request->hasFile('gambar_hotel')) {
                $hotelData['gambar'] = $request->file('gambar_hotel')->store('hotels', 'public');
            }

            // Handle gallery photos upload
            if ($request->hasFile('galeri_hotel')) {
                $galleryPaths = [];
                foreach ($request->file('galeri_hotel') as $file) {
                    $galleryPaths[] = $file->store('hotels/gallery', 'public');
                }
                $hotelData['galeri'] = json_encode($galleryPaths);
            }

            Hotel::create($hotelData);
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan' . ($validated['role'] === 'owner' ? ' dan hotel otomatis dibuat' : ''));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $hotels = Hotel::all();
        return view('admin.users.edit', compact('user', 'hotels'));
    }

    /**
     * Update the specified user in storage.
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Debug: Log request data
        \Log::info('Update User Request:', $request->all());

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|string|in:admin,user,owner,cashier',
            'password' => 'nullable|min:8|confirmed',
            'hotel_id' => 'required_if:role,cashier|nullable|exists:hotels,id',
            'is_active' => 'boolean',
        ]);

        // Debug: Log validated data
        \Log::info('Validated Data:', $validated);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->has('is_active');
        
        // Handle hotel_id for cashier
        if ($validated['role'] === 'cashier') {
            $validated['hotel_id'] = $request->hotel_id;
        } else {
            $validated['hotel_id'] = null;
        }

        // Debug: Log final data before update
        \Log::info('Final Update Data:', $validated);

        $user->update($validated);

        // Debug: Log user after update
        \Log::info('User After Update:', $user->fresh()->toArray());

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate');
    }

    /**
     * Update user password
     */
    public function updateUserPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        return redirect()->back()->with('success', 'Password user berhasil diupdate');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }

    /**
     * Display a listing of the hotels.
     */
    public function index()
    {
        $hotels = Hotel::with('kota')->latest()->paginate(10);
        return view('admin.hotels.index', compact('hotels'));
    }

    /**
     * Show the form for creating a new hotel.
     */
    public function create()
    {
        $kotas = Kota::all();
        return view('admin.hotels.create', compact('kotas'));
    }

    /**
     * Store a newly created hotel in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'kota_id' => 'required|exists:kotas,id',
            'alamat' => 'required|string',
            'deskripsi' => 'nullable|string',
            'fasilitas' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'nullable|numeric|min:0|max:5',
            'harga_mulai' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('hotels', 'public');
        }

        Hotel::create($validated);

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel berhasil ditambahkan');
    }

    /**
     * Display the specified hotel.
     */
    public function show($id)
    {
        $hotel = Hotel::with(['kota', 'kamars'])->findOrFail($id);
        return view('admin.hotels.show', compact('hotel'));
    }

    /**
     * Show the form for editing the specified hotel.
     */
    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        $kotas = Kota::all();
        return view('admin.hotels.edit', compact('hotel', 'kotas'));
    }

    /**
     * Update the specified hotel in storage.
     */
    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'kota_id' => 'required|exists:kotas,id',
            'alamat' => 'required|string',
            'deskripsi' => 'nullable|string',
            'fasilitas' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'nullable|numeric|min:0|max:5',
            'harga_mulai' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($hotel->gambar) {
                Storage::disk('public')->delete($hotel->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('hotels', 'public');
        }

        $hotel->update($validated);

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel berhasil diupdate');
    }

    /**
     * Remove the specified hotel from storage.
     */
    public function destroy($id)
    {
        $hotel = Hotel::findOrFail($id);

        // Delete image if exists
        if ($hotel->gambar) {
            Storage::disk('public')->delete($hotel->gambar);
        }

        $hotel->delete();

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel berhasil dihapus');
    }


}
