<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;
use App\Models\Kota;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $jakarta = Kota::where('nama_kota', 'Jakarta')->first();
        $bandung = Kota::where('nama_kota', 'Bandung')->first();
        $bali = Kota::where('nama_kota', 'Bali')->first();
        
        $hotels = [
            [
                'nama_hotel' => 'Grand Jakarta Hotel',
                'deskripsi' => 'Hotel mewah di pusat Jakarta',
                'alamat' => 'Jl. Sudirman No. 1',
                'lokasi' => 'Jakarta Pusat',
                'harga_per_malam' => 1500000,
                'admin_id' => 1,
                'kota_id' => $jakarta?->id ?? 1,
            ],
            [
                'nama_hotel' => 'Bandung Hills Resort',
                'deskripsi' => 'Resort sejuk di Bandung',
                'alamat' => 'Jl. Dago No. 10',
                'lokasi' => 'Bandung Utara',
                'harga_per_malam' => 800000,
                'admin_id' => 1,
                'kota_id' => $bandung?->id ?? 2,
            ],
            [
                'nama_hotel' => 'Bali Beach Hotel',
                'deskripsi' => 'Hotel tepi pantai Bali',
                'alamat' => 'Jl. Pantai Kuta',
                'lokasi' => 'Kuta, Bali',
                'harga_per_malam' => 2000000,
                'admin_id' => 1,
                'kota_id' => $bali?->id ?? 5,
            ],
        ];

        foreach ($hotels as $hotel) {
            Hotel::firstOrCreate(['nama_hotel' => $hotel['nama_hotel']], $hotel);
        }
    }
}
