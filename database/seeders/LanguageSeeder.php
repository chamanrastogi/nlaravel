<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['name' => 'English', 'code' => 'en', 'is_default' => true, 'is_rtl' => false, 'status' => true],
            ['name' => 'Hindi', 'code' => 'hi', 'is_default' => false, 'is_rtl' => false, 'status' => true],
            ['name' => 'Urdu', 'code' => 'ur', 'is_default' => false, 'is_rtl' => true, 'status' => true],
            ['name' => 'Arabic', 'code' => 'ar', 'is_default' => false, 'is_rtl' => true, 'status' => true],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(
                ['code' => $language['code']],
                $language
            );
        }
    }
}
