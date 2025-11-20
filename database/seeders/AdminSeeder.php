<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk buat akun admin default.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fookinghotel.com'], // kalau udah ada, update aja
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin', // pastikan kolom ini ada di tabel users
            ]
        );
    }
}
