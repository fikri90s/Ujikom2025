<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hotel_id',
        'kamar_id',
        'room_id',
        'booking_code', // Pastikan ini ada
        'check_in',
        'check_out',
        'guests',
        'guest_details',
        'special_requests',
        'booking_source',
        'status',
        'payment_status',
        'total_price',
        'subtotal',
        'room_rate',
        'weekend_surcharge',
        'holiday_surcharge',
        'service_charge',
        'discount_amount',
        'discount_code',
        'tax_amount',
        'admin_fee',
        'tax_rate',
        'snap_token',
        'order_id'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'guest_details' => 'array',
        'payment_date' => 'datetime',
        'approved_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_WAITING_PAYMENT = 'waiting_payment';
    const STATUS_WAITING_APPROVAL = 'waiting_approval';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXPIRED = 'expired';

    // Payment methods
    const PAYMENT_TRANSFER = 'transfer';
    const PAYMENT_CASH = 'cash';

    // Bank options
    const BANK_BCA = 'bca';
    const BANK_BNI = 'bni';
    const BANK_BRI = 'bri';
    const BANK_MANDIRI = 'mandiri';

    /**
     * Boot method untuk auto-generate booking code dan order_id
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            // Generate booking code jika kosong
            if (empty($booking->booking_code)) {
                $booking->booking_code = $booking->generateBookingCode();
            }

            // Generate order_id jika kosong
            if (empty($booking->order_id)) {
                $booking->order_id = 'CRYSTAL-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            }

            // Set default status jika kosong
            if (empty($booking->status)) {
                $booking->status = self::STATUS_PENDING;
            }

            // Set default payment_status jika kosong
            if (empty($booking->payment_status)) {
                $booking->payment_status = 'pending';
            }
        });
    }

    public static function getBankOptions()
    {
        return [
            self::BANK_BCA => 'BCA - 1234567890 (Crystal Hotel)',
            self::BANK_BNI => 'BNI - 0987654321 (Crystal Hotel)',
            self::BANK_BRI => 'BRI - 1122334455 (Crystal Hotel)',
            self::BANK_MANDIRI => 'Mandiri - 5566778899 (Crystal Hotel)',
        ];
    }

    // Relasi ke hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // Relasi ke kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke admin yang approve
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scope untuk booking aktif
    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    // Scope untuk booking yang menunggu pembayaran
    public function scopeWaitingPayment($query)
    {
        return $query->where('status', self::STATUS_WAITING_PAYMENT);
    }

    // Scope untuk booking yang menunggu approval
    public function scopeWaitingApproval($query)
    {
        return $query->where('status', self::STATUS_WAITING_APPROVAL);
    }

    // Scope untuk booking yang sudah dikonfirmasi
    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    // Scope untuk booking yang sudah selesai
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    // Scope untuk booking yang dibatalkan
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    // Cek apakah booking bisa di-approve
    public function canBeApproved()
    {
        return in_array($this->status, [self::STATUS_WAITING_APPROVAL]);
    }

    // Cek apakah booking bisa dibatalkan
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_WAITING_PAYMENT, self::STATUS_WAITING_APPROVAL]);
    }

    // Generate kode booking - IMPROVED VERSION
    public function generateBookingCode()
    {
        return 'BOOK-' . strtoupper(Str::random(8)) . '-' . time();
    }

    // Format total harga
    public function getFormattedTotalPriceAttribute()
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    // Format subtotal
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    // Format tax amount
    public function getFormattedTaxAmountAttribute()
    {
        return 'Rp ' . number_format($this->tax_amount, 0, ',', '.');
    }

    // Format admin fee
    public function getFormattedAdminFeeAttribute()
    {
        return 'Rp ' . number_format($this->admin_fee, 0, ',', '.');
    }

    // Format durasi menginap - FIXED VERSION
    public function getDurationAttribute()
    {
        // Ensure dates are Carbon instances
        $checkIn = $this->check_in instanceof Carbon ? $this->check_in : Carbon::parse($this->check_in);
        $checkOut = $this->check_out instanceof Carbon ? $this->check_out : Carbon::parse($this->check_out);

        return $checkIn->diffInDays($checkOut);
    }

    // Alternative method with null safety
    public function getDurationSafeAttribute()
    {
        if (!$this->check_in || !$this->check_out) {
            return 0;
        }

        try {
            $checkIn = Carbon::parse($this->check_in);
            $checkOut = Carbon::parse($this->check_out);

            return $checkIn->diffInDays($checkOut);
        } catch (\Exception $e) {
            return 0;
        }
    }

    // Get status badge class
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_PENDING => 'bg-warning',
            self::STATUS_WAITING_PAYMENT => 'bg-info',
            self::STATUS_WAITING_APPROVAL => 'bg-primary',
            self::STATUS_CONFIRMED => 'bg-success',
            self::STATUS_COMPLETED => 'bg-secondary',
            self::STATUS_CANCELLED => 'bg-danger',
            self::STATUS_EXPIRED => 'bg-dark',
        ];

        return $classes[$this->status] ?? 'bg-secondary';
    }

    // Get status text
    public function getStatusTextAttribute()
    {
        $texts = [
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_WAITING_PAYMENT => 'Menunggu Pembayaran',
            self::STATUS_WAITING_APPROVAL => 'Menunggu Approval',
            self::STATUS_CONFIRMED => 'Terkonfirmasi',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_EXPIRED => 'Kadaluarsa',
        ];

        return $texts[$this->status] ?? 'Unknown';
    }

    // Get payment status text
    public function getPaymentStatusTextAttribute()
    {
        $texts = [
            'pending' => 'Menunggu',
            'paid' => 'Lunas',
            'failed' => 'Gagal',
            'expired' => 'Kadaluarsa',
            'refunded' => 'Dikembalikan',
        ];

        return $texts[$this->payment_status] ?? 'Unknown';
    }

    // Accessor for check_in to ensure Carbon instance
    public function getCheckInAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }

    // Accessor for check_out to ensure Carbon instance
    public function getCheckOutAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }



    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function bookingPayments()
    {
        return $this->hasMany(BookingPayment::class);
    }

    // Alias for compatibility
    public function getTanggalCheckinAttribute()
    {
        return $this->check_in;
    }

    public function getTanggalCheckoutAttribute()
    {
        return $this->check_out;
    }

    public function getJumlahMalamAttribute()
    {
        return $this->duration;
    }

    // Helper method untuk cek apakah booking masih aktif
    public function isActive()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED, self::STATUS_WAITING_PAYMENT]);
    }

    // Helper method untuk cek apakah booking sudah selesai
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    // Helper method untuk cek apakah booking dibatalkan
    public function isCancelled()
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    // Helper method untuk cek apakah payment sudah lunas
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }
}
