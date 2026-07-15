<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $sources = [
            'D:\PROJECT\header01.jpg' => ['title' => 'Kerajinan Kayu Handmade', 'subtitle' => 'Sentuhan seni dan ketelatenan untuk rumah Anda'],
            'D:\PROJECT\header02.jpg' => ['title' => 'Koleksi Terbaru', 'subtitle' => 'Furnitur & dekorasi dari kayu pilihan'],
        ];

        $destDir = public_path('banners');
        if (!File::exists($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        [$width, $height] = banner_dimensions();
        $sort = 1;

        foreach ($sources as $src => $meta) {
            if (!File::exists($src)) {
                continue;
            }
            $name = 'banner-' . basename($src);
            $dest = $destDir . DIRECTORY_SEPARATOR . $name;
            crop_banner_image($src, $dest, $width, $height);
            if (!File::exists($dest)) {
                File::copy($src, $dest);
            }
            Banner::updateOrCreate(
                ['image' => $name],
                [
                    'title' => $meta['title'],
                    'subtitle' => $meta['subtitle'],
                    'sort' => $sort++,
                    'is_active' => true,
                ]
            );
        }
    }
}
