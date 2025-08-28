<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@nutrisiku.com',
            'role' => 'admin',
            'rank' => 'Platinum',
            'points' => 1500,
        ]);

        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'user',
            'rank' => 'Bronze',
            'points' => 0,
        ]);

        // Create sample users for leaderboard
        User::factory()->create([
            'name' => 'Sarah Nutrisi',
            'email' => 'sarah@example.com',
            'role' => 'user',
            'rank' => 'Gold',
            'points' => 750,
        ]);

        User::factory()->create([
            'name' => 'Budi Sehat',
            'email' => 'budi@example.com',
            'role' => 'user',
            'rank' => 'Silver',
            'points' => 250,
        ]);

        User::factory()->create([
            'name' => 'Siti Wellness',
            'email' => 'siti@example.com',
            'role' => 'user',
            'rank' => 'Platinum',
            'points' => 1200,
        ]);

        // Seed UMKM and Vouchers
        $this->call([
            UmkmSeeder::class,
            VoucherSeeder::class,
            BlogSeeder::class,
            FoodDetectionSeeder::class,
        ]);
    }
}
