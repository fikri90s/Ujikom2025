<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamars';

    protected $fillable = [
        'hotel_id',
        'nama_kamar',
        'tipe_kamar',
        'harga_per_malam',
        'kapasitas',
        'deskripsi',
        'fasilitas',
        'jumlah_kamar_tersedia',
        'gambar',
        'slug',
        'status'
    ];

    protected $casts = [
        'harga_per_malam' => 'decimal:2',
        'kapasitas' => 'integer',
        'jumlah_kamar_tersedia' => 'integer'
    ];

    /**
     * Relationship with Hotel
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_malam, 0, ',', '.');
    }

    /**
     * Check if room is available
     */
    public function getIsAvailableAttribute()
    {
        return $this->jumlah_kamar_tersedia > 0;
    }

    /**
     * Get short description
     */
    public function getShortDescriptionAttribute()
    {
        return Str::limit($this->deskripsi, 100);
    }
}
