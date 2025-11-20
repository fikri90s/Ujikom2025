<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResepsionisController extends Controller
{
    public function dashboard()
    {
        // dashboard resepsionis
    }

    public function roomAvailability()
    {
        // cek ketersediaan kamar di hotel dia bekerja
    }

    public function rentRoom(Request $request, $roomId)
    {
        // sewa langsung kamar
    }

    public function checkIn($bookingId)
    {
        // proses check-in (mulai jam 14:00)
    }

    public function checkOut($bookingId)
    {
        // proses check-out (maks jam 12:00)
    }

    public function printReceipt($bookingId)
    {
        // cetak struk sewa kamar
    }
}
