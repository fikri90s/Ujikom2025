<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kota;
use Illuminate\Support\Str;

class KotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama dulu
        Kota::truncate();
        
        $kotas = [
            [
                'nama_kota' => 'Jakarta',
                'deskripsi' => 'Ibu kota Indonesia dengan berbagai pilihan hotel mewah dan bisnis.',
                'slug' => 'jakarta',
                'gambar' => null,
            ],
            [
                'nama_kota' => 'Bandung',
                'deskripsi' => 'Kota kembang dengan udara sejuk dan pemandangan pegunungan yang indah.',
                'slug' => 'bandung',
                'gambar' => null,
            ],
            [
                'nama_kota' => 'Surabaya',
                'deskripsi' => 'Kota pahlawan dengan pusat bisnis dan industri yang berkembang pesat.',
                'slug' => 'surabaya',
                'gambar' => null,
            ],
            [
                'nama_kota' => 'Yogyakarta',
                'deskripsi' => 'Kota budaya dengan warisan sejarah dan tradisi yang kaya.',
                'slug' => 'yogyakarta',
                'gambar' => null,
            ],
            [
                'nama_kota' => 'Bali',
                'deskripsi' => 'Pulau dewata dengan pantai eksotis dan budaya Hindu yang unik.',
                'slug' => 'bali',
                'gambar' => null,
            ],
        ];

        foreach ($kotas as $kota) {
            Kota::updateOrCreate(
                ['nama_kota' => $kota['nama_kota']], 
                $kota
            );
        }
    }
}