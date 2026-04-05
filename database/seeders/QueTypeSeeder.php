<?php

namespace Database\Seeders;

use App\Models\QueType;
use Illuminate\Database\Seeder;

class QueTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Multiple Choice', 'status' => true],
            ['name' => 'True/False', 'status' => true],
            ['name' => 'Short Answer', 'status' => true],
        ];

        foreach ($types as $type) {
            QueType::updateOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}
