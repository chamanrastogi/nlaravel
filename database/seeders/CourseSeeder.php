<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('json/courses.json');

        if (!File::exists($jsonPath)) {
            $this->command->error('courses.json file not found.');
            return;
        }

        $json = File::get($jsonPath);

        $coursesData = json_decode($json, true);

        if (empty($coursesData)) {
            $this->command->error('No course data found.');
            return;
        }

        foreach ($coursesData as $categoryName => $courses) {

            $category = Category::where('name', $categoryName)->first();

            if (!$category) {
                $this->command->warn("Category not found: {$categoryName}");
                continue;
            }

            foreach ($courses as $courseName) {

                DB::table('courses')->updateOrInsert(
                    [
                        'slug' => Str::slug($courseName),
                    ],
                    [
                        'name'        => $courseName,
                        'category_id' => $category->id,
                        'slug'        => Str::slug($courseName),
                        'image'       => null,
                        'status'      => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        $this->command->info('Courses seeded successfully.');
    }
}
