<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\Kamar;
use App\Models\PaymentMethod;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdvancedBookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Show booking form with enhanced features
     */
    public function showBookingForm($kamarId)
    {
        $kamar = Kamar::with('hotel')->findOrFail($kamarId);
        $paymentMethods = PaymentMethod::active()->get()->groupBy('type');
        
        return view('booking.advanced-form', compact('kamar', 'paymentMethods'));
    }

    /**
     * Check room availability (AJAX)
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in'
        ]);

        $available = $this->bookingService->checkAvailability(
            $request->kamar_id,
            $request->check_in,
            $request->check_out
        );

        if ($available) {
            $pricing = $this->bookingService->calculatePricing([
                'kamar_id' => $request->kamar_id,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'discount_code' => $request->discount_code
            ]);

            return response()->json([
                'available' => true,
                'pricing' => $pricing
            ]);
        }

        return response()->json([
            'available' => false,
            'message' => 'Kamar tidak tersedia untuk tanggal yang dipilih'
        ]);
    }

    /**
     * Create booking with enhanced features
     */
    public function store(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1|max:10',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'payment_type' => 'required|in:full_payment,down_payment',
            
            // Guest details
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email',
            'guest_phone' => 'required|string|max:20',
            'guest_id_number' => 'nullable|string|max:20',
            'guest_address' => 'nullable|string',
            
            // Special requests
            'special_requests' => 'nullable|string|max:1000',
            'arrival_time' => 'nullable|string',
            'smoking_preference' => 'nullable|in:smoking,non_smoking',
            'bed_preference' => 'nullable|in:single,double,twin',
            
            // Discount
            'discount_code' => 'nullable|string|max:20'
        ]);

        try {
            // Check availability again
            $available = $this->bookingService->checkAvailability(
                $request->kamar_id,
                $request->check_in,
                $request->check_out
            );

            if (!$available) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Kamar tidak tersedia untuk tanggal yang dipilih');
            }

            // Prepare guest details
            $guestDetails = [
                'name' => $request->guest_name,
                'email' => $request->guest_email,
                'phone' => $request->guest_phone,
                'id_number' => $request->guest_id_number,
                'address' => $request->guest_address,
                'arrival_time' => $request->arrival_time,
                'smoking_preference' => $request->smoking_preference,
                'bed_preference' => $request->bed_preference
            ];

            // Create booking
            $booking = $this->bookingService->createBooking([
                'user_id' => Auth::id(),
                'kamar_id' => $request->kamar_id,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'guests' => $request->guests,
                'guest_details' => $guestDetails,
                'special_requests' => $request->special_requests,
                'payment_method_id' => $request->payment_method_id,
                'payment_type' => $request->payment_type,
                'discount_code' => $request->discount_code,
                'booking_source' => 'website'
            ]);

            return redirect()->route('booking.payment', $booking->id)
                ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show payment page
     */
    public function showPayment($bookingId)
    {
        $booking = Booking::with(['kamar.hotel', 'user'])
            ->where('id', $bookingId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $payment = BookingPayment::where('booking_id', $booking->id)
            ->where('status', BookingPayment::STATUS_PENDING)
            ->with('paymentMethod')
            ->first();

        if (!$payment) {
            return redirect()->route('booking.history')
                ->with('error', 'Payment tidak ditemukan atau sudah selesai');
        }

        return view('booking.payment', compact('booking', 'payment'));
    }

    /**
     * Upload payment proof
     */
    public function uploadPaymentProof(Request $request, $paymentId)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'bank_reference' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500'
        ]);

        $payment = BookingPayment::where('id', $paymentId)
            ->whereHas('booking', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->firstOrFail();

        if (!$payment->canBePaid()) {
            return redirect()->back()
                ->with('error', 'Payment sudah tidak dapat diproses');
        }

        try {
            // Upload payment proof
            $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');

            // Update payment
            $payment->update([
                'payment_proof' => $proofPath,
                'bank_reference' => $request->bank_reference,
                'notes' => $request->notes,
                'status' => BookingPayment::STATUS_PROCESSING
            ]);

            // Update booking status
            $payment->booking->update([
                'status' => Booking::STATUS_WAITING_APPROVAL,
                'payment_status' => 'waiting_approval'
            ]);

            return redirect()->route('booking.history')
                ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupload bukti pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Show booking history with enhanced details
     */
    public function history()
    {
        $bookings = Booking::with(['kamar.hotel', 'bookingPayments.paymentMethod'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('booking.history', compact('bookings'));
    }

    /**
     * Show booking details
     */
    public function show($bookingId)
    {
        $booking = Booking::with(['kamar.hotel', 'bookingPayments.paymentMethod', 'user'])
            ->where('id', $bookingId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('booking.detail', compact('booking'));
    }

    /**
     * Cancel booking
     */
    public function cancel(Request $request, $bookingId)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500'
        ]);

        $booking = Booking::where('id', $bookingId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$booking->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'Booking tidak dapat dibatalkan');
        }

        try {
            $booking->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancellation_reason' => $request->cancellation_reason
            ]);

            // Cancel related payments
            $booking->bookingPayments()
                ->where('status', BookingPayment::STATUS_PENDING)
                ->update(['status' => BookingPayment::STATUS_CANCELLED]);

            return redirect()->route('booking.history')
                ->with('success', 'Booking berhasil dibatalkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal membatalkan booking: ' . $e->getMessage());
        }
    }

    /**
     * Apply discount code (AJAX)
     */
    public function applyDiscount(Request $request)
    {
        $request->validate([
            'discount_code' => 'required|string',
            'subtotal' => 'required|numeric'
        ]);

        $discountAmount = $this->bookingService->calculateDiscount(
            $request->discount_code,
            $request->subtotal
        );

        if ($discountAmount > 0) {
            return response()->json([
                'valid' => true,
                'discount_amount' => $discountAmount,
                'message' => 'Kode diskon berhasil diterapkan!'
            ]);
        }

        return response()->json([
            'valid' => false,
            'message' => 'Kode diskon tidak valid atau sudah expired'
        ]);
    }
}