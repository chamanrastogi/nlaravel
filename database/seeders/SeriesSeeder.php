<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SeriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seriesData = [

            // Laravel
            'Laravel Basics' => [
                'Laravel Introduction',
                'Laravel Routing',
                'Laravel Controllers',
                'Laravel Blade Templates',
                'Laravel Database & Migration',
            ],

            'Laravel REST API Development' => [
                'API Introduction',
                'Laravel API Routes',
                'Resource Controllers',
                'API Authentication',
                'API Response Formatting',
            ],

            // React
            'React JS Beginner Guide' => [
                'Introduction to React',
                'JSX Basics',
                'React Components',
                'Props and State',
                'React Event Handling',
            ],

            'Advanced React Hooks' => [
                'useEffect Deep Dive',
                'Custom Hooks',
                'useMemo & useCallback',
                'Context API',
                'Performance Optimization',
            ],

            // PHP
            'PHP Basics' => [
                'Introduction to PHP',
                'Variables & Data Types',
                'Conditions & Loops',
                'Functions in PHP',
                'Forms & Validation',
            ],

            // JavaScript
            'JavaScript Mastery' => [
                'JavaScript Basics',
                'DOM Manipulation',
                'ES6 Features',
                'Async Await',
                'Fetch API',
            ],

            // Python
            'Python for Beginners' => [
                'Python Introduction',
                'Variables & Operators',
                'Functions & Modules',
                'File Handling',
                'OOP in Python',
            ],

            // AI
            'Introduction to AI' => [
                'What is Artificial Intelligence',
                'AI Applications',
                'Machine Learning Basics',
                'Neural Networks',
                'Future of AI',
            ],

            // Cyber Security
            'Cyber Security Basics' => [
                'Cyber Security Introduction',
                'Common Cyber Attacks',
                'Password Security',
                'Network Protection',
                'Security Best Practices',
            ],

            // DevOps
            'Docker Essentials' => [
                'Introduction to Docker',
                'Docker Installation',
                'Docker Containers',
                'Docker Compose',
                'Docker Deployment',
            ],
        ];

        foreach ($seriesData as $courseName => $seriesList) {

            $course = Course::where('name', $courseName)->first();

            if (!$course) {
                continue;
            }

            foreach ($seriesList as $index => $seriesName) {

                $price = rand(499, 4999);

                $isFree = rand(0, 1);

                $salePrice = $isFree
                    ? 0
                    : ($price - rand(100, 500));

                DB::table('series')->updateOrInsert(
                    [
                        'slug' => Str::slug($seriesName),
                    ],
                    [
                        'course_id' => $course->id,
                        'name' => $seriesName,
                        'slug' => Str::slug($seriesName),

                        'price' => $isFree ? 0 : $price,
                        'is_free' => $isFree,
                        'sale_price' => $isFree ? 0 : $salePrice,

                        'starts_at' => now(),
                        'ends_at' => now()->addMonths(6),

                        'status' => true,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
