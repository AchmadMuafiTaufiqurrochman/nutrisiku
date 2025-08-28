<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UmkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $umkmData = [
            [
                'name' => 'Warung Mak Ijah',
                'owner' => 'Ijah Sari',
                'location' => 'Jl. Raya No. 123, Jakarta Selatan',
                'contact' => '081234567890',
                'email' => 'warungmakijah@gmail.com',
                'description' => 'Warung nasi tradisional dengan cita rasa autentik',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kedai Sehat Bu Tini',
                'owner' => 'Tini Rahayu',
                'location' => 'Jl. Kesehatan No. 45, Bandung',
                'contact' => '081987654321',
                'email' => 'kedaisehatbutini@gmail.com',
                'description' => 'Kedai makanan sehat dan bergizi',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Toko Jus Segar Pak Budi',
                'owner' => 'Budi Santoso',
                'location' => 'Jl. Buah No. 67, Surabaya',
                'contact' => '081122334455',
                'email' => 'tokojuspakbudi@gmail.com',
                'description' => 'Toko jus buah segar dan smoothies sehat',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('umkm')->insert($umkmData);
    }
}
