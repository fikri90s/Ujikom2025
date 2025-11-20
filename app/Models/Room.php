<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'nama_kamar',
        'nomor_kamar',
        'tipe_kamar',
        'kota_id',
        'harga',
        'status',
        'fasilitas',
        'foto'
    ];

    /**
     * Relasi ke model Hotel
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Relasi ke model City
     */
    public function kota()
    {
        return $this->belongsTo(City::class, 'kota_id');
    }

    /**
     * Accessor untuk foto
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    /**
     * Scope untuk kamar tersedia
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope untuk kamar berdasarkan hotel
     */
    public function scopeByHotel($query, $hotelId)
    {
        return $query->where('hotel_id', $hotelId);
    }
}
