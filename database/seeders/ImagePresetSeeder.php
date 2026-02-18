<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImagePresetSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $presets = [
            ['name' => 'small', 'width' => 36, 'height' => 36, 'status' => 0],
            ['name' => 'avatar', 'width' => 30, 'height' => 30, 'status' => 0],
            ['name' => 'photo', 'width' => 100, 'height' => 100, 'status' => 0],
            ['name' => 'thumb', 'width' => 130, 'height' => 100, 'status' => 0],
            ['name' => 'Profile', 'width' => 370, 'height' => 250, 'status' => 0],
            ['name' => 'Testimonials', 'width' => 250, 'height' => 318, 'status' => 0],
            ['name' => 'slider', 'width' => 770, 'height' => 520, 'status' => 0],
            ['name' => 'property_listing', 'width' => 300, 'height' => 350, 'status' => 0],
            ['name' => 'Agent_avatar', 'width' => 300, 'height' => 334, 'status' => 0],
            ['name' => 'portfolio_image', 'width' => 347, 'height' => 200, 'status' => 0],
            ['name' => 'blog_image_large', 'width' => 837, 'height' => 523, 'status' => 0],
            ['name' => 'blog_image_front', 'width' => 515, 'height' => 322, 'status' => 0],
            ['name' => 'logo', 'width' => 150, 'height' => 106, 'status' => 0],
            ['name' => 'Full', 'width' => 0, 'height' => 0, 'status' => 0],
        ];

        foreach ($presets as $preset) {
            DB::connection('mongodb')
                ->table('image_presets')
                ->updateOrInsert(
                    ['name' => $preset['name']], // unique key
                    array_merge($preset, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
        }
    }
}
