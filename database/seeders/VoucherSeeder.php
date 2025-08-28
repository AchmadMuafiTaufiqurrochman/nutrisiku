<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $voucherData = [
            // Silver Vouchers (5% discount)
            [
                'umkm_id' => 1,
                'title' => 'Diskon Silver 5% - Warung Mak Ijah',
                'description' => 'Dapatkan diskon 5% untuk semua menu di Warung Mak Ijah',
                'rank_required' => 'Silver',
                'discount_percentage' => 5,
                'discount_amount' => null,
                'minimum_purchase' => 25000,
                'usage_limit' => 100,
                'valid_from' => now(),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
                'voucher_code' => 'SILVER5-' . Str::random(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'umkm_id' => 2,
                'title' => 'Diskon Silver 5% - Kedai Sehat Bu Tini',
                'description' => 'Diskon 5% untuk menu sehat di Kedai Bu Tini',
                'rank_required' => 'Silver',
                'discount_percentage' => 5,
                'discount_amount' => null,
                'minimum_purchase' => 30000,
                'usage_limit' => 100,
                'valid_from' => now(),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
                'voucher_code' => 'SILVER5-' . Str::random(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Gold Vouchers (10% discount)
            [
                'umkm_id' => 1,
                'title' => 'Diskon Gold 10% - Warung Mak Ijah',
                'description' => 'Hemat 10% untuk semua menu di Warung Mak Ijah',
                'rank_required' => 'Gold',
                'discount_percentage' => 10,
                'discount_amount' => null,
                'minimum_purchase' => 50000,
                'usage_limit' => 50,
                'valid_from' => now(),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
                'voucher_code' => 'GOLD10-' . Str::random(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'umkm_id' => 3,
                'title' => 'Diskon Gold 10% - Toko Jus Segar',
                'description' => 'Diskon 10% untuk semua jus dan smoothies',
                'rank_required' => 'Gold',
                'discount_percentage' => 10,
                'discount_amount' => null,
                'minimum_purchase' => 40000,
                'usage_limit' => 50,
                'valid_from' => now(),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
                'voucher_code' => 'GOLD10-' . Str::random(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Platinum Vouchers (20% discount)
            [
                'umkm_id' => 2,
                'title' => 'Diskon Platinum 20% - Kedai Sehat Bu Tini',
                'description' => 'Diskon eksklusif 20% untuk member Platinum di Kedai Bu Tini',
                'rank_required' => 'Platinum',
                'discount_percentage' => 20,
                'discount_amount' => null,
                'minimum_purchase' => 75000,
                'usage_limit' => 25,
                'valid_from' => now(),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
                'voucher_code' => 'PLAT20-' . Str::random(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'umkm_id' => 3,
                'title' => 'Diskon Platinum 20% - Toko Jus Segar',
                'description' => 'Diskon premium 20% untuk jus dan smoothies eksklusif',
                'rank_required' => 'Platinum',
                'discount_percentage' => 20,
                'discount_amount' => null,
                'minimum_purchase' => 60000,
                'usage_limit' => 25,
                'valid_from' => now(),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
                'voucher_code' => 'PLAT20-' . Str::random(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('vouchers')->insert($voucherData);
    }
}
