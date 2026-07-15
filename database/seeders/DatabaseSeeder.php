<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pengaturan toko (bisa diubah dari admin)
        $settings = [
            'company_name' => 'SUKA KAYU Wood Crafts',
            'company_tagline' => 'Lembaga Pendidikan dan Produksi Kerajinan Kayu',
            'address' => 'Jln. Seruni A5 Perumahan Griya Tegalsari Ledug, Kembaran, Banyumas 53182',
            'email' => 'hello@sukakayu.com',
            'whatsapp' => '628123456789',
        ];
        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@sukakayu.com'],
            [
                'name' => 'Edi Budijanto',
                'password' => Hash::make('password'),
                'phone' => '08123456789',
                'address' => 'Jl. Kayu Jati No. 1, Jepara',
                'role' => 'admin',
            ]
        );

        // User contoh
        User::updateOrCreate(
            ['email' => 'user@sukakayu.com'],
            [
                'name' => 'Budi Pecinta Kayu',
                'password' => Hash::make('password'),
                'phone' => '08234567890',
                'address' => 'Jl. Mahoni No. 10, Jakarta',
                'role' => 'user',
            ]
        );

        $categories = [
            ['name' => 'Meja Kayu', 'slug' => 'meja-kayu', 'icon' => '🪑'],
            ['name' => 'Kursi Kayu', 'slug' => 'kursi-kayu', 'icon' => '🪑'],
            ['name' => 'Rak & Lemari', 'slug' => 'rak-lemari', 'icon' => '▣'],
            ['name' => 'Dekorasi Dinding', 'slug' => 'dekorasi-dinding', 'icon' => '◉'],
            ['name' => 'Jam Kayu', 'slug' => 'jam-kayu', 'icon' => '◷'],
            ['name' => 'Souvenir', 'slug' => 'souvenir', 'icon' => '🎁'],
            ['name' => 'Aksesoris Kayu', 'slug' => 'aksesoris-kayu', 'icon' => '◎'],
            ['name' => 'Custom Order', 'slug' => 'custom-order', 'icon' => '✎'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $cat = fn ($slug) => Category::where('slug', $slug)->first()->id;

        $products = [
            ['Meja Makan Kayu Jati', 'meja-makan-kayu-jati', 'meja-kayu', 2500000, 10, 'Meja makan dari kayu jati pilihan, handmade dengan ukiran tradisional.', true, 5.0],
            ['Meja Kerja Minimalis', 'meja-kerja-minimalis', 'meja-kayu', 1200000, 15, 'Meja kerja kayu mahoni dengan desain minimalis modern.', false, 4.8],
            ['Kursi Santai Kayu', 'kursi-santai-kayu', 'kursi-kayu', 850000, 20, 'Kursi santai ergonomis dari kayu sono, cocok untuk teras.', true, 4.9],
            ['Kursi Barstool Kayu', 'kursi-barstool-kayu', 'kursi-kayu', 650000, 12, 'Barstool kayu tinggi untuk area kitchen set.', false, 4.7],
            ['Rak Buku Kayu Jati', 'rak-buku-kayu-jati', 'rak-lemari', 1750000, 8, 'Rak buku 5 susun dari kayu jati solid.', true, 5.0],
            ['Lemari Pakaian Kayu', 'lemari-pakaian-kayu', 'rak-lemari', 3200000, 5, 'Lemari pakaian kayu jati 2 pintu.', false, 4.8],
            ['Hiasan Dinding Kayu', 'hiasan-dinding-kayu', 'dekorasi-dinding', 250000, 30, 'Dekorasi dinding berupa peta dunia dari kayu.', false, 4.6],
            ['Jam Dinding Kayu', 'jam-dinding-kayu', 'jam-kayu', 320000, 25, 'Jam dinding buatan tangan dengan mekanik silent.', true, 4.9],
            ['Jam Meja Kayu', 'jam-meja-kayu', 'jam-kayu', 210000, 28, 'Jam meja artistik dari limbah kayu.', false, 4.5],
            ['Souvenir Gelas Kayu', 'souvenir-gelas-kayu', 'souvenir', 95000, 50, 'Gelas kayu unik untuk souvenir pernikahan.', false, 4.7],
            ['Kotak Permen Kayu', 'kotak-permen-kayu', 'souvenir', 75000, 60, 'Kotak kecil dari kayu untuk permennan.', true, 4.8],
            ['Tempat Kunci Kayu', 'tempat-kunci-kayu', 'aksesoris-kayu', 120000, 40, 'Gantungan & tempat kunci dari kayu jati.', false, 4.6],
            ['Nampan Kayu', 'nampan-kayu', 'aksesoris-kayu', 180000, 35, 'Nampan kayu dengan handle logam.', true, 4.9],
            ['Custom Furniture', 'custom-furniture', 'custom-order', 5000000, 3, 'Pesan furniture sesuai desain dan ukuran Anda.', true, 5.0],
        ];

        foreach ($products as [$name, $slug, $cslug, $price, $stock, $desc, $feat, $rating]) {
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $cat($cslug),
                    'name' => $name,
                    'description' => $desc,
                    'price' => $price,
                    'stock' => $stock,
                    'is_featured' => $feat,
                    'rating' => $rating,
                ]
            );
        }

        $this->call(BannerSeeder::class);
    }
}
