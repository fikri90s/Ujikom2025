<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_hotel',
        'deskripsi',
        'alamat',
        'lokasi',
        'harga_per_malam',
        'gambar',
        'galeri',
        'fasilitas',
        'admin_id',
        'kota_id',
        'user_id',
        'status',
    ];

    protected $casts = [
        'harga_per_malam' => 'decimal:2',
        'galeri' => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota_id');
    }
}
