<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class HistoryController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['hotel', 'room'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

       return view('rooms.riwayat', compact('bookings'));

    }
}
