<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\Kamar;
use App\Models\PaymentMethod;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    /**
     * Create new booking with enhanced features
     */
    public function createBooking(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Generate booking code
            $bookingCode = $this->generateBookingCode();
            
            // Calculate pricing
            $pricing = $this->calculatePricing($data);
            
            // Create booking
            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $data['user_id'],
                'kamar_id' => $data['kamar_id'],
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'guests' => $data['guests'],
                'guest_details' => $data['guest_details'] ?? null,
                'special_requests' => $data['special_requests'] ?? null,
                'booking_source' => $data['booking_source'] ?? 'website',
                
                // Pricing
                'room_rate' => $pricing['room_rate'],
                'weekend_surcharge' => $pricing['weekend_surcharge'],
                'holiday_surcharge' => $pricing['holiday_surcharge'],
                'service_charge' => $pricing['service_charge'],
                'tax_amount' => $pricing['tax_amount'],
                'admin_fee' => $pricing['admin_fee'],
                'discount_amount' => $pricing['discount_amount'],
                'discount_code' => $data['discount_code'] ?? null,
                'subtotal' => $pricing['subtotal'],
                'total_price' => $pricing['total_price'],
                
                'status' => Booking::STATUS_PENDING,
                'payment_status' => 'pending'
            ]);
            
            // Create payment if payment method specified
            if (isset($data['payment_method_id'])) {
                $this->createPayment($booking, $data['payment_method_id'], $data['payment_type'] ?? 'full_payment');
            }
            
            return $booking;
        });
    }

    /**
     * Calculate comprehensive pricing
     */
    public function calculatePricing(array $data)
    {
        $kamar = Kamar::findOrFail($data['kamar_id']);
        $checkIn = Carbon::parse($data['check_in']);
        $checkOut = Carbon::parse($data['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        
        // Base room rate
        $roomRate = $kamar->harga_per_malam * $nights;
        
        // Weekend surcharge (Friday-Sunday)
        $weekendSurcharge = $this->calculateWeekendSurcharge($checkIn, $checkOut, $kamar->harga_per_malam);
        
        // Holiday surcharge
        $holidaySurcharge = $this->calculateHolidaySurcharge($checkIn, $checkOut, $kamar->harga_per_malam);
        
        // Service charge (10%)
        $serviceCharge = ($roomRate + $weekendSurcharge + $holidaySurcharge) * 0.10;
        
        // Subtotal before tax
        $subtotal = $roomRate + $weekendSurcharge + $holidaySurcharge + $serviceCharge;
        
        // Tax (11% PPN)
        $taxRate = 0.11;
        $taxAmount = $subtotal * $taxRate;
        
        // Admin fee
        $adminFee = 5000; // Fixed admin fee
        
        // Discount
        $discountAmount = $this->calculateDiscount($data['discount_code'] ?? null, $subtotal);
        
        // Total
        $totalPrice = $subtotal + $taxAmount + $adminFee - $discountAmount;
        
        return [
            'room_rate' => $roomRate,
            'weekend_surcharge' => $weekendSurcharge,
            'holiday_surcharge' => $holidaySurcharge,
            'service_charge' => $serviceCharge,
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'admin_fee' => $adminFee,
            'discount_amount' => $discountAmount,
            'total_price' => $totalPrice,
            'nights' => $nights
        ];
    }

    /**
     * Calculate weekend surcharge
     */
    private function calculateWeekendSurcharge($checkIn, $checkOut, $baseRate)
    {
        $surcharge = 0;
        $current = $checkIn->copy();
        
        while ($current->lt($checkOut)) {
            // Friday, Saturday, Sunday = weekend
            if (in_array($current->dayOfWeek, [5, 6, 0])) {
                $surcharge += $baseRate * 0.20; // 20% surcharge
            }
            $current->addDay();
        }
        
        return $surcharge;
    }

    /**
     * Calculate holiday surcharge
     */
    private function calculateHolidaySurcharge($checkIn, $checkOut, $baseRate)
    {
        // Indonesian holidays (simplified)
        $holidays = [
            '2025-01-01', // New Year
            '2025-02-12', // Chinese New Year
            '2025-03-29', // Nyepi
            '2025-04-18', // Good Friday
            '2025-05-01', // Labor Day
            '2025-05-29', // Ascension Day
            '2025-06-01', // Pancasila Day
            '2025-08-17', // Independence Day
            '2025-12-25', // Christmas
        ];
        
        $surcharge = 0;
        $current = $checkIn->copy();
        
        while ($current->lt($checkOut)) {
            if (in_array($current->format('Y-m-d'), $holidays)) {
                $surcharge += $baseRate * 0.30; // 30% surcharge
            }
            $current->addDay();
        }
        
        return $surcharge;
    }

    /**
     * Calculate discount
     */
    private function calculateDiscount($discountCode, $subtotal)
    {
        if (!$discountCode) {
            return 0;
        }
        
        // Simple discount codes (you can expand this)
        $discounts = [
            'WELCOME10' => 0.10, // 10% discount
            'WEEKEND15' => 0.15, // 15% discount
            'HOLIDAY20' => 0.20, // 20% discount
        ];
        
        if (isset($discounts[$discountCode])) {
            return $subtotal * $discounts[$discountCode];
        }
        
        return 0;
    }

    /**
     * Create payment for booking
     */
    public function createPayment(Booking $booking, $paymentMethodId, $type = 'full_payment')
    {
        $paymentMethod = PaymentMethod::findOrFail($paymentMethodId);
        
        // Calculate amount based on type
        $amount = $this->calculatePaymentAmount($booking, $type);
        
        // Calculate admin fee
        $adminFee = $paymentMethod->calculateAdminFee($amount);
        $totalAmount = $amount + $adminFee;
        
        // Set payment deadline (24 hours for transfer, 1 hour for ewallet)
        $deadline = $this->calculatePaymentDeadline($paymentMethod->type);
        
        return BookingPayment::create([
            'booking_id' => $booking->id,
            'payment_method_id' => $paymentMethodId,
            'payment_code' => BookingPayment::generatePaymentCode(),
            'amount' => $amount,
            'admin_fee' => $adminFee,
            'total_amount' => $totalAmount,
            'type' => $type,
            'payment_deadline' => $deadline,
            'status' => BookingPayment::STATUS_PENDING
        ]);
    }

    /**
     * Calculate payment amount based on type
     */
    private function calculatePaymentAmount(Booking $booking, $type)
    {
        switch ($type) {
            case 'down_payment':
                return $booking->total_price * 0.30; // 30% down payment
            case 'installment':
                return $booking->total_price * 0.50; // 50% installment
            default:
                return $booking->total_price; // Full payment
        }
    }

    /**
     * Calculate payment deadline
     */
    private function calculatePaymentDeadline($paymentType)
    {
        switch ($paymentType) {
            case 'ewallet':
                return now()->addHour(); // 1 hour for ewallet
            case 'credit_card':
                return now()->addMinutes(30); // 30 minutes for credit card
            case 'cash':
                return now()->addDays(1); // 1 day for cash
            default:
                return now()->addDay(); // 24 hours for bank transfer
        }
    }

    /**
     * Generate unique booking code
     */
    private function generateBookingCode()
    {
        do {
            $code = 'CRYSTAL-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Booking::where('booking_code', $code)->exists());
        
        return $code;
    }

    /**
     * Check room availability
     */
    public function checkAvailability($kamarId, $checkIn, $checkOut)
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);
        
        // Check for overlapping bookings
        $overlappingBookings = Booking::where('kamar_id', $kamarId)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->whereBetween('check_in', [$checkIn, $checkOut])
                      ->orWhereBetween('check_out', [$checkIn, $checkOut])
                      ->orWhere(function ($q) use ($checkIn, $checkOut) {
                          $q->where('check_in', '<=', $checkIn)
                            ->where('check_out', '>=', $checkOut);
                      });
            })
            ->count();
        
        return $overlappingBookings === 0;
    }

    /**
     * Confirm payment
     */
    public function confirmPayment(BookingPayment $payment, array $data = [])
    {
        return DB::transaction(function () use ($payment, $data) {
            // Update payment
            $payment->update([
                'status' => BookingPayment::STATUS_PAID,
                'paid_at' => now(),
                'payment_proof' => $data['payment_proof'] ?? null,
                'bank_reference' => $data['bank_reference'] ?? null,
                'notes' => $data['notes'] ?? null
            ]);
            
            // Update booking status
            $booking = $payment->booking;
            $booking->update([
                'payment_status' => 'paid',
                'status' => Booking::STATUS_CONFIRMED,
                'payment_confirmed_at' => now(),
                'payment_reference' => $payment->payment_code
            ]);
            
            return $payment;
        });
    }

    /**
     * Cancel expired bookings
     */
    public function cancelExpiredBookings()
    {
        $expiredPayments = BookingPayment::expired()->get();
        
        foreach ($expiredPayments as $payment) {
            DB::transaction(function () use ($payment) {
                $payment->update(['status' => BookingPayment::STATUS_CANCELLED]);
                
                $payment->booking->update([
                    'status' => Booking::STATUS_EXPIRED,
                    'cancelled_at' => now(),
                    'cancellation_reason' => 'Payment deadline exceeded'
                ]);
            });
        }
        
        return $expiredPayments->count();
    }
}