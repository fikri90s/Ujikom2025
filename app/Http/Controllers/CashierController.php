<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CashierController extends Controller
{
    /**
     * Display cashier dashboard
     */
    public function dashboard()
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        if (!$cashierHotelId) {
            return redirect()->back()->with('error', 'Kasir belum ditugaskan ke hotel manapun.');
        }

        // Payment Statistics - filtered by cashier's hotel
        $pendingPayments = Payment::whereHas('booking.kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->where('status', 'pending')->count();
        
        $todayPayments = Payment::whereHas('booking.kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->where('status', 'paid')
            ->whereDate('created_at', today())
            ->count();
            
        $todayRevenue = Payment::whereHas('booking.kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->where('status', 'paid')
            ->whereDate('created_at', today())
            ->sum('amount');
            
        $totalRevenue = Payment::whereHas('booking.kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->where('status', 'paid')->sum('amount');

        // Booking Statistics - filtered by cashier's hotel
        $pendingBookings = Booking::whereHas('kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->where('status', 'pending')->count();
        
        $confirmedBookings = Booking::whereHas('kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->where('status', 'confirmed')->count();

        // Recent pending payments - filtered by cashier's hotel
        $pendingPaymentsList = Payment::with(['booking.user', 'booking.kamar.hotel'])
            ->whereHas('booking.kamar', function($query) use ($cashierHotelId) {
                $query->where('hotel_id', $cashierHotelId);
            })
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        // Recent approved payments - filtered by cashier's hotel
        $recentApprovals = Payment::with(['booking.user', 'booking.kamar.hotel'])
            ->whereHas('booking.kamar', function($query) use ($cashierHotelId) {
                $query->where('hotel_id', $cashierHotelId);
            })
            ->where('status', 'paid')
            ->latest()
            ->take(5)
            ->get();

        return view('cashier.dashboard', compact(
            'pendingPayments',
            'todayPayments',
            'todayRevenue',
            'totalRevenue',
            'pendingBookings',
            'confirmedBookings',
            'pendingPaymentsList',
            'recentApprovals'
        ));
    }

    /**
     * Display pending payments for approval
     */
    public function pendingPayments()
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        $payments = Payment::with(['booking.user', 'booking.kamar.hotel'])
            ->whereHas('booking.kamar', function($query) use ($cashierHotelId) {
                $query->where('hotel_id', $cashierHotelId);
            })
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('cashier.pending-payments', compact('payments'));
    }

    /**
     * Approve payment
     */
    public function approvePayment($paymentId)
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        $payment = Payment::whereHas('booking.kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->findOrFail($paymentId);
        
        $payment->update(['status' => 'paid']);
        $payment->booking->update(['status' => 'confirmed']);
        
        return redirect()->back()->with('success', 'Pembayaran berhasil disetujui');
    }

    /**
     * Reject payment
     */
    public function rejectPayment($paymentId)
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        $payment = Payment::whereHas('booking.kamar', function($query) use ($cashierHotelId) {
            $query->where('hotel_id', $cashierHotelId);
        })->findOrFail($paymentId);
        
        $payment->update(['status' => 'failed']);
        $payment->booking->update(['status' => 'cancelled']);
        
        return redirect()->back()->with('success', 'Pembayaran ditolak');
    }

    /**
     * Display payment history
     */
    public function paymentHistory()
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        $payments = Payment::with(['booking.user', 'booking.kamar.hotel'])
            ->whereHas('booking.kamar', function($query) use ($cashierHotelId) {
                $query->where('hotel_id', $cashierHotelId);
            })
            ->whereIn('status', ['paid', 'failed'])
            ->latest()
            ->paginate(15);

        return view('cashier.payment-history', compact('payments'));
    }

    /**
     * Display all bookings
     */
    public function bookings()
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        $bookings = Booking::with(['user', 'kamar.hotel', 'payment'])
            ->whereHas('kamar', function($query) use ($cashierHotelId) {
                $query->where('hotel_id', $cashierHotelId);
            })
            ->latest()
            ->paginate(15);

        return view('cashier.bookings', compact('bookings'));
    }

    /**
     * Display all rooms
     */
    public function rooms()
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        $rooms = Kamar::with(['hotel.kota'])
            ->where('hotel_id', $cashierHotelId)
            ->latest()
            ->paginate(15);

        return view('cashier.rooms', compact('rooms'));
    }

    /**
     * Update room status
     */
    public function updateRoomStatus(Request $request, $roomId)
    {
        $request->validate([
            'status' => 'required|in:tersedia,tidak_tersedia,maintenance'
        ]);

        $cashierHotelId = Auth::user()->hotel_id;
        
        $room = Kamar::where('hotel_id', $cashierHotelId)->findOrFail($roomId);
        $room->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status kamar berhasil diperbarui');
    }

    /**
     * Display cashier profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('cashier.profile', compact('user'));
    }

    /**
     * Update cashier profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }

    /**
     * Display transaction history
     */
    public function history()
    {
        $cashierHotelId = Auth::user()->hotel_id;
        
        $payments = Payment::with(['booking.user', 'booking.kamar.hotel'])
            ->whereHas('booking.kamar', function($query) use ($cashierHotelId) {
                $query->where('hotel_id', $cashierHotelId);
            })
            ->latest()
            ->paginate(15);

        return view('cashier.history', compact('payments'));
    }
}