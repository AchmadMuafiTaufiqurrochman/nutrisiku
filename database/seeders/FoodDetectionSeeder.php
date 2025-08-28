<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodDetectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foodDetections = [
            [
                'user_id' => 2, // Test User
                'food_name' => 'Nasi Gudeg dengan Ayam',
                'image_path' => 'detections/gudeg_001.jpg',
                'calories' => 520.50,
                'protein' => 25.30,
                'fat' => 18.20,
                'carbs' => 68.40,
                'fiber' => 4.20,
                'sugar' => 8.10,
                'sodium' => 890.00,
                'description' => 'Nasi gudeg dengan ayam, tahu, dan telur. Makanan tradisional Jogja yang kaya rempah.',
                'full_response' => json_encode([
                    'confidence' => 0.95,
                    'detected_foods' => ['gudeg', 'nasi', 'ayam', 'tahu', 'telur'],
                    'portion_size' => 'medium'
                ]),
                'points_earned' => 10,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'user_id' => 3, // Sarah Nutrisi
                'food_name' => 'Salad Sayuran dengan Dressing',
                'image_path' => 'detections/salad_002.jpg',
                'calories' => 180.25,
                'protein' => 8.50,
                'fat' => 12.30,
                'carbs' => 15.80,
                'fiber' => 6.40,
                'sugar' => 4.20,
                'sodium' => 320.00,
                'description' => 'Salad segar dengan campuran sayuran hijau, tomat, wortel, dan dressing olive oil.',
                'full_response' => json_encode([
                    'confidence' => 0.92,
                    'detected_foods' => ['lettuce', 'tomato', 'carrot', 'cucumber', 'olive_oil'],
                    'portion_size' => 'large'
                ]),
                'points_earned' => 10,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'user_id' => 4, // Budi Sehat
                'food_name' => 'Gado-gado dengan Lontong',
                'image_path' => 'detections/gado_003.jpg',
                'calories' => 450.75,
                'protein' => 15.60,
                'fat' => 22.40,
                'carbs' => 52.30,
                'fiber' => 8.90,
                'sugar' => 6.50,
                'sodium' => 680.00,
                'description' => 'Gado-gado lengkap dengan lontong, sayuran rebus, dan bumbu kacang.',
                'full_response' => json_encode([
                    'confidence' => 0.88,
                    'detected_foods' => ['lontong', 'bean_sprouts', 'cabbage', 'peanut_sauce', 'tofu'],
                    'portion_size' => 'medium'
                ]),
                'points_earned' => 10,
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
            [
                'user_id' => 5, // Siti Wellness
                'food_name' => 'Smoothie Bowl Buah',
                'image_path' => 'detections/smoothie_004.jpg',
                'calories' => 285.30,
                'protein' => 12.20,
                'fat' => 8.70,
                'carbs' => 48.50,
                'fiber' => 9.30,
                'sugar' => 35.60,
                'sodium' => 45.00,
                'description' => 'Smoothie bowl dengan buah pisang, berry, granola, dan chia seeds.',
                'full_response' => json_encode([
                    'confidence' => 0.94,
                    'detected_foods' => ['banana', 'berries', 'granola', 'chia_seeds', 'yogurt'],
                    'portion_size' => 'medium'
                ]),
                'points_earned' => 10,
                'created_at' => now()->subHours(3),
                'updated_at' => now()->subHours(3),
            ],
            [
                'user_id' => 1, // Admin User
                'food_name' => 'Soto Ayam dengan Nasi',
                'image_path' => 'detections/soto_005.jpg',
                'calories' => 380.80,
                'protein' => 28.40,
                'fat' => 12.60,
                'carbs' => 45.20,
                'fiber' => 3.80,
                'sugar' => 4.90,
                'sodium' => 950.00,
                'description' => 'Soto ayam kuning dengan nasi putih, telur rebus, dan kerupuk.',
                'full_response' => json_encode([
                    'confidence' => 0.91,
                    'detected_foods' => ['chicken_soup', 'rice', 'boiled_egg', 'crackers'],
                    'portion_size' => 'medium'
                ]),
                'points_earned' => 10,
                'created_at' => now()->subHours(12),
                'updated_at' => now()->subHours(12),
            ],
            [
                'user_id' => 3, // Sarah Nutrisi (deteksi kedua)
                'food_name' => 'Oatmeal dengan Buah',
                'image_path' => 'detections/oatmeal_006.jpg',
                'calories' => 320.40,
                'protein' => 14.80,
                'fat' => 8.90,
                'carbs' => 52.70,
                'fiber' => 11.20,
                'sugar' => 18.30,
                'sodium' => 180.00,
                'description' => 'Oatmeal hangat dengan irisan pisang, blueberry, dan madu.',
                'full_response' => json_encode([
                    'confidence' => 0.89,
                    'detected_foods' => ['oatmeal', 'banana', 'blueberries', 'honey'],
                    'portion_size' => 'medium'
                ]),
                'points_earned' => 10,
                'created_at' => now()->subHours(18),
                'updated_at' => now()->subHours(18),
            ]
        ];

        DB::table('food_detections')->insert($foodDetections);
    }
}
