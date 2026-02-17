<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('site_settings')->insert([
            'logo' => '',
            'favicon' => '',
            'site_title' => 'India Health Care',
            'app_name' => 'India Health Care',
            'phone' => '',
            'email' => '',
        ]);
    }
}
