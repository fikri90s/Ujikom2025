<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function dashboard()
    {
        // tampilkan dashboard pelanggan
    }

    public function listHotels()
    {
        // tampilkan list hotel
    }

    public function hotelDetail($hotelId)
    {
        // detail hotel dan list kamar
    }

    public function roomDetail($roomId)
    {
        // detail kamar
    }

    public function bookRoom(Request $request, $roomId)
    {
        // proses booking kamar
    }

    public function cancelBooking($bookingId)
    {
        // batalkan booking (H-3)
    }

    public function invoices()
    {
        // tampilkan invoice pembayaran
    }

    public function bookingHistory()
    {
        // tampilkan riwayat pemesanan
    }

    public function editProfile()
    {
        // tampilkan form edit profile
    }

    public function updateProfile(Request $request)
    {
        // update profile pelanggan
    }
}
