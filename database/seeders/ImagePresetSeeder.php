<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ImagePresets;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

final class ImagePresetSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $presets = [
            ['name' => 'small',             'width' => 36,  'height' => 36],
            ['name' => 'avatar',            'width' => 30,  'height' => 30],
            ['name' => 'photo',             'width' => 100, 'height' => 100],
            ['name' => 'thumb',             'width' => 130, 'height' => 100],
            ['name' => 'profile',           'width' => 370, 'height' => 250],
            ['name' => 'testimonials',      'width' => 250, 'height' => 318],
            ['name' => 'slider',            'width' => 770, 'height' => 520],
            ['name' => 'property_listing',  'width' => 300, 'height' => 350],
            ['name' => 'agent_avatar',      'width' => 300, 'height' => 334],
            ['name' => 'portfolio_image',   'width' => 347, 'height' => 200],
            ['name' => 'blog_image_large',  'width' => 837, 'height' => 523],
            ['name' => 'blog_image_front',  'width' => 515, 'height' => 322],
            ['name' => 'logo',              'width' => 150, 'height' => 106],
            ['name' => 'full',              'width' => null,'height' => null],
        ];

        foreach ($presets as $preset) {
            ImagePresets::updateOrCreate(
                ['name' => $preset['name']], // unique constraint
                [
                    'width'      => $preset['width'],
                    'height'     => $preset['height'],
                ]
            );
        }
    }
}
