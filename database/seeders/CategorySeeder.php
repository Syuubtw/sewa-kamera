<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kamera Mirrorless',
                'slug' => 'kamera-mirrorless',
                'icon' => 'camera',
                'description' => 'Kamera hybrid mirrorless modern untuk fotografi & videografi komersial.',
            ],
            [
                'name' => 'Cinema & Video',
                'slug' => 'cinema-video',
                'icon' => 'video',
                'description' => 'Kamera bioskop dan video broadcast dengan dynamic range tinggi & ProRes/RAW.',
            ],
            [
                'name' => 'Lensa & Optik',
                'slug' => 'lensa-optik',
                'icon' => 'aperture',
                'description' => 'Lensa prime & zoom kelas profesional G-Master, L-Series, dan anamorphic.',
            ],
            [
                'name' => 'Drone & Action Cam',
                'slug' => 'drone-action-cam',
                'icon' => 'navigation',
                'description' => 'Drone aerial 4K HDR dan kamera aksi tahan air untuk sudut pengambilan ekstrem.',
            ],
            [
                'name' => 'Lighting & Audio',
                'slug' => 'lighting-audio',
                'icon' => 'mic',
                'description' => 'Lampu continuous studio, softbox, stabilizer gimbal, dan mikrofon nirkabel.',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
