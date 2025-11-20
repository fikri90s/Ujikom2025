<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BookingPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'payment_method_id',
        'payment_code',
        'amount',
        'admin_fee',
        'total_amount',
        'status',
        'type',
        'payment_deadline',
        'paid_at',
        'payment_proof',
        'bank_reference',
        'external_reference',
        'payment_details',
        'notes',
        'verified_by',
        'verified_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'admin_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_deadline' => 'datetime',
        'paid_at' => 'datetime',
        'verified_at' => 'datetime',
        'payment_details' => 'array'
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_PAID = 'paid';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REFUNDED = 'refunded';

    // Type constants
    const TYPE_FULL_PAYMENT = 'full_payment';
    const TYPE_DOWN_PAYMENT = 'down_payment';
    const TYPE_INSTALLMENT = 'installment';

    // Relasi ke booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Relasi ke payment method
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    // Relasi ke user yang verifikasi
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Generate payment code
    public static function generatePaymentCode()
    {
        return 'PAY-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    // Scope untuk payment yang pending
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // Scope untuk payment yang sudah dibayar
    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    // Scope untuk payment yang expired
    public function scopeExpired($query)
    {
        return $query->where('payment_deadline', '<', now())
                    ->where('status', self::STATUS_PENDING);
    }

    // Check apakah payment sudah expired
    public function isExpired()
    {
        return $this->payment_deadline < now() && $this->status === self::STATUS_PENDING;
    }

    // Check apakah payment bisa dibayar
    public function canBePaid()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_PROCESSING]) 
               && !$this->isExpired();
    }

    // Get status badge class
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_PENDING => 'bg-warning',
            self::STATUS_PROCESSING => 'bg-info',
            self::STATUS_PAID => 'bg-success',
            self::STATUS_FAILED => 'bg-danger',
            self::STATUS_CANCELLED => 'bg-secondary',
            self::STATUS_REFUNDED => 'bg-dark'
        ];

        return $classes[$this->status] ?? 'bg-secondary';
    }

    // Get status text
    public function getStatusTextAttribute()
    {
        $texts = [
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_PROCESSING => 'Sedang Diproses',
            self::STATUS_PAID => 'Sudah Dibayar',
            self::STATUS_FAILED => 'Gagal',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_REFUNDED => 'Dikembalikan'
        ];

        return $texts[$this->status] ?? 'Unknown';
    }

    // Get type text
    public function getTypeTextAttribute()
    {
        $texts = [
            self::TYPE_FULL_PAYMENT => 'Pembayaran Penuh',
            self::TYPE_DOWN_PAYMENT => 'Uang Muka',
            self::TYPE_INSTALLMENT => 'Cicilan'
        ];

        return $texts[$this->type] ?? 'Unknown';
    }

    // Format amount
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    // Format total amount
    public function getFormattedTotalAmountAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    // Get remaining time to pay
    public function getRemainingTimeAttribute()
    {
        if ($this->isExpired()) {
            return 'Expired';
        }

        $diff = now()->diff($this->payment_deadline);
        
        if ($diff->days > 0) {
            return $diff->days . ' hari ' . $diff->h . ' jam';
        } elseif ($diff->h > 0) {
            return $diff->h . ' jam ' . $diff->i . ' menit';
        } else {
            return $diff->i . ' menit';
        }
    }
}