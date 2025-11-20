<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index()
    {
        try {
            $user = Auth::user();
            
            // Get user booking statistics
            $totalBookings = \App\Models\Booking::where('user_id', $user->id)->count();
            $activeBookings = \App\Models\Booking::where('user_id', $user->id)
                                                ->where('status', 'confirmed')
                                                ->count();
            $completedBookings = \App\Models\Booking::where('user_id', $user->id)
                                                   ->where('status', 'completed')
                                                   ->count();
            
            return view('rooms.profile', compact('user', 'totalBookings', 'activeBookings', 'completedBookings'));

        } catch (\Exception $e) {
            // Fallback jika ada error
            return view('rooms.profile')->with('error', 'Terjadi kesalahan dalam memuat profile.');
        }
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:15',
            'photo_user' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            // Update basic fields
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->phone = $validated['phone'];

            // Handle photo upload
            if ($request->hasFile('photo_user')) {
                // Delete old photo if exists
                if ($user->photo_user) {
                    Storage::disk('public')->delete($user->photo_user);
                }
                $user->photo_user = $request->file('photo_user')->store('profile_photos', 'public');
            }

            $user->save();

            return redirect()->route('profile')->with('success', 'Profile berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
