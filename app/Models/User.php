<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi (mass assignable).
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'photo_user',
        'role',
        'hotel_id',
        'is_active'
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi (misal ke JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kolom yang akan di-casting ke tipe data tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ✅ TAMBAHKAN METHOD-METHOD INI:

    // Scope untuk owner
    public function scopeOwners($query)
    {
        return $query->where('role', 'owner');
    }

    // Scope untuk admin
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    // Scope untuk user biasa
    public function scopeRegularUsers($query)
    {
        return $query->where('role', 'user');
    }

    // Cek jika user adalah owner
    public function isOwner()
    {
        return $this->role === 'owner';
    }

    // Cek jika user adalah admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Cek jika user adalah user biasa
    public function isRegularUser()
    {
        return $this->role === 'user';
    }

    // ✅ METHOD YANG SUDAH ADA:

    public function hotels()
    {
        return $this->hasMany(Hotel::class, 'admin_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

}
