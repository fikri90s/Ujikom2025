<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Kota;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function welcome()
    {
        $hotels = Hotel::with(['kamars', 'kota'])
                      ->where('status', 'active')
                      ->latest()
                      ->take(6)
                      ->get();

        $kotas = Kota::all();
        
        // Ambil kamar terbaru juga
        $kamars = \App\Models\Kamar::with(['hotel', 'hotel.kota'])
                                   ->latest()
                                   ->take(6)
                                   ->get();

        return view('welcome', compact('hotels', 'kotas', 'kamars'));
    }
}
