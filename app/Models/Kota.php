<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    use HasFactory;

    protected $table = 'kotas';

    protected $fillable = [
        'nama_kota',
        'deskripsi',
        'gambar',
        'slug',
    ];

    public function hotels()
    {
        return $this->hasMany(Hotel::class, 'kota_id');
    }
}