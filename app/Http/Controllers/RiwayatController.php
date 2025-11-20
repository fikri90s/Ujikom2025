<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class RiwayatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // Jika model Booking ada, ambil data riwayat
            if (class_exists(Booking::class)) {
                $bookings = Booking::where('user_id', auth()->id())
                                 ->with(['kamar.hotel', 'user'])
                                 ->orderBy('created_at', 'desc')
                                 ->get();
            } else {
                $bookings = collect(); // empty collection
            }

            return view('rooms.riwayat', compact('bookings'));

        } catch (\Exception $e) {
            return view('rooms.riwayat', ['bookings' => collect()])
                   ->with('error', 'Terjadi kesalahan dalam memuat riwayat.');
        }
    }
}
