<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        $paymentMethods = [
            // Bank Transfer
            [
                'name' => 'Transfer Bank BCA',
                'code' => 'bca_transfer',
                'type' => 'bank_transfer',
                'provider' => 'BCA',
                'account_number' => '1234567890',
                'account_name' => 'Crystal Hotel',
                'instructions' => 'Transfer ke rekening BCA 1234567890 a.n Crystal Hotel. Konfirmasi pembayaran dengan mengirim bukti transfer.',
                'admin_fee' => 0,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Transfer Bank BNI',
                'code' => 'bni_transfer',
                'type' => 'bank_transfer',
                'provider' => 'BNI',
                'account_number' => '0987654321',
                'account_name' => 'Crystal Hotel',
                'instructions' => 'Transfer ke rekening BNI 0987654321 a.n Crystal Hotel. Konfirmasi pembayaran dengan mengirim bukti transfer.',
                'admin_fee' => 0,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Transfer Bank Mandiri',
                'code' => 'mandiri_transfer',
                'type' => 'bank_transfer',
                'provider' => 'Mandiri',
                'account_number' => '1122334455',
                'account_name' => 'Crystal Hotel',
                'instructions' => 'Transfer ke rekening Mandiri 1122334455 a.n Crystal Hotel. Konfirmasi pembayaran dengan mengirim bukti transfer.',
                'admin_fee' => 0,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Transfer Bank BRI',
                'code' => 'bri_transfer',
                'type' => 'bank_transfer',
                'provider' => 'BRI',
                'account_number' => '5566778899',
                'account_name' => 'Crystal Hotel',
                'instructions' => 'Transfer ke rekening BRI 5566778899 a.n Crystal Hotel. Konfirmasi pembayaran dengan mengirim bukti transfer.',
                'admin_fee' => 0,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 4
            ],
            
            // E-Wallet
            [
                'name' => 'OVO',
                'code' => 'ovo',
                'type' => 'ewallet',
                'provider' => 'OVO',
                'account_number' => '081234567890',
                'account_name' => 'Crystal Hotel',
                'instructions' => 'Transfer ke OVO 081234567890 a.n Crystal Hotel. Screenshot bukti pembayaran untuk konfirmasi.',
                'admin_fee' => 2500,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'GoPay',
                'code' => 'gopay',
                'type' => 'ewallet',
                'provider' => 'GoPay',
                'account_number' => '081234567890',
                'account_name' => 'Crystal Hotel',
                'instructions' => 'Transfer ke GoPay 081234567890 a.n Crystal Hotel. Screenshot bukti pembayaran untuk konfirmasi.',
                'admin_fee' => 2500,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'DANA',
                'code' => 'dana',
                'type' => 'ewallet',
                'provider' => 'DANA',
                'account_number' => '081234567890',
                'account_name' => 'Crystal Hotel',
                'instructions' => 'Transfer ke DANA 081234567890 a.n Crystal Hotel. Screenshot bukti pembayaran untuk konfirmasi.',
                'admin_fee' => 2500,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 7
            ],
            
            // Credit Card
            [
                'name' => 'Kartu Kredit/Debit',
                'code' => 'credit_card',
                'type' => 'credit_card',
                'provider' => 'Midtrans',
                'instructions' => 'Pembayaran menggunakan kartu kredit atau debit melalui gateway pembayaran yang aman.',
                'admin_fee' => 0,
                'admin_fee_percentage' => 2.9,
                'is_active' => true,
                'sort_order' => 8
            ],
            
            // Cash
            [
                'name' => 'Bayar di Tempat',
                'code' => 'cash',
                'type' => 'cash',
                'provider' => 'Cash',
                'instructions' => 'Pembayaran tunai saat check-in di hotel. Harap konfirmasi ketersediaan kamar terlebih dahulu.',
                'admin_fee' => 0,
                'admin_fee_percentage' => 0,
                'is_active' => true,
                'sort_order' => 9
            ]
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::create($method);
        }
    }
}