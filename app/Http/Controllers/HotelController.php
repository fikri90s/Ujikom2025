<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Kamar;
use App\Models\Kota;
use Illuminate\Http\Request;

class HotelController extends Controller
{public function index(Request $request)
{
    $query = Hotel::with(['kota', 'kamars'])->where('status', 'active');

    // Filter by city
    if ($request->filled('kota')) {
        $query->where('kota_id', $request->kota);
    }

    // Filter by price range (based on minimum room price)
    if ($request->filled('min_price') || $request->filled('max_price')) {
        $query->whereHas('kamars', function($q) use ($request) {
            if ($request->filled('min_price')) {
                $q->where('harga_per_malam', '>=', $request->min_price);
            }
            if ($request->filled('max_price')) {
                $q->where('harga_per_malam', '<=', $request->max_price);
            }
        });
    }

    $hotels = $query->latest()->get();
    $kotas = Kota::all();

    return view('hotels.index', compact('hotels', 'kotas'));
}
    // 🏨 Detail hotel & daftar kamar
    public function show($id)
    {
        $hotel = Hotel::with(['kamars', 'kota'])->findOrFail($id);
        return view('hotels.detail', compact('hotel'));
    }

    public function search(Request $request)
    {
        $query = Kamar::with('hotel');

        if ($request->filled('location')) {
            $query->whereHas('hotel', function($q) use ($request) {
                $q->where('alamat', 'like', '%' . $request->location . '%');
            });
        }

        if ($request->filled('min_price')) {
            $query->where('harga_per_malam', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('harga_per_malam', '<=', $request->max_price);
        }

        $rooms = $query->latest()->get();
        $locations = Hotel::select('alamat')->distinct()->pluck('alamat');

        return view('rooms.kamar', compact('rooms', 'locations'));
    }
}
