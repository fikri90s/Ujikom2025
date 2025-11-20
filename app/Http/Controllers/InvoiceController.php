<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function show($id)
    {
        $booking = Booking::with(['user', 'hotel', 'room'])->findOrFail($id);
        return view('invoice.show', compact('booking'));
    }

    public function download($id)
    {
        $booking = Booking::with(['user', 'hotel', 'room'])->findOrFail($id);
        return view('invoice.pdf', compact('booking'));
    }
}