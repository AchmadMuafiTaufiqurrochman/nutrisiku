<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'title' => '10 Makanan Super untuk Meningkatkan Imunitas Tubuh',
                'slug' => Str::slug('10 Makanan Super untuk Meningkatkan Imunitas Tubuh'),
                'content' => '<p>Sistem imun yang kuat adalah kunci untuk menjaga kesehatan tubuh. Berikut adalah 10 makanan super yang dapat membantu meningkatkan imunitas tubuh Anda:</p>

<h3>1. Jeruk dan Buah Sitrus</h3>
<p>Buah jeruk kaya akan vitamin C yang sangat penting untuk sistem imun. Vitamin C membantu meningkatkan produksi sel darah putih yang melawan infeksi.</p>

<h3>2. Brokoli</h3>
<p>Brokoli mengandung vitamin A, C, dan E, serta serat dan antioksidan. Cara terbaik untuk mendapatkan nutrisi maksimal adalah dengan mengukusnya sebentar.</p>

<h3>3. Bawang Putih</h3>
<p>Bawang putih mengandung allicin yang memiliki sifat antimikroba dan dapat membantu melawan infeksi.</p>

<h3>4. Yogurt</h3>
<p>Yogurt mengandung probiotik yang baik untuk kesehatan usus dan sistem imun. Pilih yogurt tanpa pemanis tambahan.</p>

<h3>5. Bayam</h3>
<p>Bayam kaya akan vitamin C, antioksidan, dan beta karoten yang dapat meningkatkan kemampuan sistem imun melawan infeksi.</p>',
                'excerpt' => 'Pelajari 10 makanan super yang dapat membantu meningkatkan sistem imunitas tubuh Anda secara alami.',
                'featured_image' => 'https://via.placeholder.com/800x400/28a745/ffffff?text=Makanan+Imunitas',
                'author_id' => 1, // Admin user
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'views_count' => 150,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Panduan Lengkap Menghitung Kalori Harian untuk Diet Sehat',
                'slug' => Str::slug('Panduan Lengkap Menghitung Kalori Harian untuk Diet Sehat'),
                'content' => '<p>Menghitung kalori harian adalah langkah penting dalam menjaga berat badan ideal dan hidup sehat. Berikut panduan lengkapnya:</p>

<h3>Mengapa Menghitung Kalori Penting?</h3>
<p>Kalori adalah satuan energi yang dibutuhkan tubuh untuk berfungsi. Dengan mengetahui kebutuhan kalori harian, Anda dapat:</p>
<ul>
<li>Mengontrol berat badan</li>
<li>Memastikan asupan nutrisi yang cukup</li>
<li>Meningkatkan performa fisik</li>
</ul>

<h3>Cara Menghitung Kebutuhan Kalori</h3>
<p>Kebutuhan kalori setiap orang berbeda tergantung pada:</p>
<ul>
<li>Usia dan jenis kelamin</li>
<li>Tinggi dan berat badan</li>
<li>Tingkat aktivitas fisik</li>
<li>Tujuan (menurunkan, mempertahankan, atau menambah berat badan)</li>
</ul>

<h3>Formula BMR (Basal Metabolic Rate)</h3>
<p>Untuk pria: BMR = 88.362 + (13.397 x berat dalam kg) + (4.799 x tinggi dalam cm) - (5.677 x usia)</p>
<p>Untuk wanita: BMR = 447.593 + (9.247 x berat dalam kg) + (3.098 x tinggi dalam cm) - (4.330 x usia)</p>',
                'excerpt' => 'Pelajari cara menghitung kebutuhan kalori harian Anda untuk mencapai tujuan diet yang sehat dan berkelanjutan.',
                'featured_image' => 'https://via.placeholder.com/800x400/007bff/ffffff?text=Kalori+Diet',
                'author_id' => 1,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'views_count' => 89,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Protein Nabati vs Hewani: Mana yang Lebih Baik?',
                'slug' => Str::slug('Protein Nabati vs Hewani: Mana yang Lebih Baik?'),
                'content' => '<p>Protein adalah makronutrient penting yang dibutuhkan tubuh. Namun, apakah ada perbedaan antara protein nabati dan hewani?</p>

<h3>Protein Hewani</h3>
<p>Protein hewani dianggap sebagai "protein lengkap" karena mengandung semua asam amino esensial yang dibutuhkan tubuh.</p>
<h4>Sumber protein hewani:</h4>
<ul>
<li>Daging sapi, ayam, ikan</li>
<li>Telur</li>
<li>Produk susu</li>
</ul>

<h3>Protein Nabati</h3>
<p>Protein nabati umumnya rendah lemak jenuh dan tinggi serat, vitamin, dan mineral.</p>
<h4>Sumber protein nabati:</h4>
<ul>
<li>Kacang-kacangan (kedelai, kacang merah, lentil)</li>
<li>Biji-bijian (quinoa, chia seed)</li>
<li>Sayuran hijau</li>
</ul>

<h3>Kesimpulan</h3>
<p>Keduanya memiliki manfaat masing-masing. Kombinasi protein nabati dan hewani dalam diet seimbang akan memberikan manfaat optimal untuk kesehatan.</p>',
                'excerpt' => 'Bandingkan manfaat protein nabati dan hewani untuk membantu Anda membuat pilihan diet yang tepat.',
                'featured_image' => 'https://via.placeholder.com/800x400/17a2b8/ffffff?text=Protein+Nabati+Hewani',
                'author_id' => 1,
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views_count' => 123,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('blogs')->insert($blogs);
    }
}
