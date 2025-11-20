<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
        'provider',
        'account_number',
        'account_name',
        'instructions',
        'admin_fee',
        'admin_fee_percentage',
        'is_active',
        'logo',
        'sort_order'
    ];

    protected $casts = [
        'admin_fee' => 'decimal:2',
        'admin_fee_percentage' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Scope untuk payment method yang aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // Scope berdasarkan tipe
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Hitung admin fee
    public function calculateAdminFee($amount)
    {
        $fixedFee = $this->admin_fee;
        $percentageFee = ($amount * $this->admin_fee_percentage) / 100;
        
        return $fixedFee + $percentageFee;
    }

    // Hitung total amount dengan admin fee
    public function calculateTotalAmount($amount)
    {
        return $amount + $this->calculateAdminFee($amount);
    }

    // Get icon class berdasarkan provider
    public function getIconClassAttribute()
    {
        $icons = [
            'BCA' => 'fas fa-university text-primary',
            'BNI' => 'fas fa-university text-warning',
            'Mandiri' => 'fas fa-university text-warning',
            'BRI' => 'fas fa-university text-info',
            'OVO' => 'fas fa-mobile-alt text-purple',
            'GoPay' => 'fas fa-mobile-alt text-success',
            'DANA' => 'fas fa-mobile-alt text-info',
            'Midtrans' => 'fas fa-credit-card text-danger',
            'Cash' => 'fas fa-money-bill-wave text-success'
        ];

        return $icons[$this->provider] ?? 'fas fa-payment text-secondary';
    }

    // Get badge class berdasarkan tipe
    public function getBadgeClassAttribute()
    {
        $badges = [
            'bank_transfer' => 'badge bg-primary',
            'ewallet' => 'badge bg-info',
            'credit_card' => 'badge bg-warning',
            'cash' => 'badge bg-success'
        ];

        return $badges[$this->type] ?? 'badge bg-secondary';
    }

    // Relasi ke booking payments
    public function bookingPayments()
    {
        return $this->hasMany(BookingPayment::class);
    }
}