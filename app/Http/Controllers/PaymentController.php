<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * Show payment page for user booking
     * USER PAGE - Display payment details with tax/admin fee breakdown
     */
    public function show($bookingId)
    {
        $booking = Booking::with(['kamar.hotel', 'user'])->findOrFail($bookingId);
        $payment = Payment::where('booking_id', $bookingId)->first();

        if (!$payment) {
            // Create payment record if doesn't exist
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'method' => 'offline',
                'status' => 'pending'
            ]);
        }

        return view('payment.show', compact('booking', 'payment'));
    }

    /**
     * Upload payment proof by user
     * USER ACTION - Upload bank transfer proof for cashier verification
     */
    public function uploadProof(Request $request, $paymentId)
    {
        // HAPUS validasi payment_proof
        $request->validate([
            // HAPUS: 'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $payment = Payment::findOrFail($paymentId);

        // HAPUS seluruh block upload file
        // if ($request->hasFile('payment_proof')) {
        //     $file = $request->file('payment_proof');
        //     $filename = time() . '_payment_proof.' . $file->getClientOriginalExtension();
        //     $path = $file->storeAs('payment_proofs', $filename, 'public');

        //     // Update payment with proof path
        //     $payment->update([
        //         'payment_proof' => $path,
        //         'status' => 'pending' // Keep pending until cashier approval
        //     ]);
        // }

        // Update payment status saja TANPA payment_proof
        $payment->update([
            'status' => 'pending' // Keep pending until cashier approval
        ]);

        return redirect()->back()->with('success', 'Informasi pembayaran berhasil disimpan!');
    }

    /**
     * Generate and download PDF invoice
     * USER/CASHIER ACTION - Download receipt-style invoice with tax breakdown
     */
    public function invoice($paymentId)
    {
        $payment = Payment::with(['booking.kamar.hotel', 'booking.user'])->findOrFail($paymentId);

        $pdf = Pdf::loadView('payment.invoice', compact('payment'))
            ->setPaper([0, 0, 164, 400], 'portrait') // 58mm receipt width
            ->setOptions([
                'dpi' => 96,
                'defaultFont' => 'monospace',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'margin-top' => 3,
                'margin-right' => 3,
                'margin-bottom' => 3,
                'margin-left' => 3
            ]);

        return $pdf->download('invoice-' . $payment->id . '.pdf');
    }

    /**
     * View invoice in browser
     * USER/CASHIER PAGE - Display invoice with tax breakdown in browser
     */
    public function viewInvoice($paymentId)
    {
        $payment = Payment::with(['booking.kamar.hotel', 'booking.user'])->findOrFail($paymentId);

        return view('payment.invoice', compact('payment'));
    }

    /**
     * Show bank transfer simulation page
     * USER PAGE - Display bank transfer instructions and simulation
     */
    public function showSimulasiTransfer($id)
    {
        $payment = Payment::with(['booking.kamar.hotel', 'booking.user'])
                         ->findOrFail($id);

        return view('simulasi-transfer', [
            'payment' => $payment,
            'booking' => $payment->booking
        ]);
    }

    /**
     * Process simulated bank transfer
     * USER ACTION - Process the simulated payment and update status
     */
    public function processSimulasiTransfer(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        // Update payment status to paid
        $payment->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);

        // Update booking status
        $payment->booking->update([
            'status' => 'confirmed'
        ]);

        return redirect()->route('payment.show', $payment->booking_id)
                        ->with('success', 'Pembayaran berhasil! Status booking telah dikonfirmasi.');
    }
}
