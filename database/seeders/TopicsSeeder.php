<?php

namespace Database\Seeders;

use App\Models\Series;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopicsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $topicsData = [

            // Laravel
            'Laravel Introduction' => [
                'What is Laravel?',
                'Laravel Installation',
                'Laravel Folder Structure',
                'Laravel MVC Architecture',
            ],

            'Laravel Routing' => [
                'Basic Routing',
                'Route Parameters',
                'Named Routes',
                'Route Middleware',
            ],

            'Laravel Controllers' => [
                'Introduction to Controllers',
                'Resource Controllers',
                'Single Action Controllers',
                'Controller Validation',
            ],

            // React
            'Introduction to React' => [
                'What is React?',
                'React Environment Setup',
                'Virtual DOM',
                'React Project Structure',
            ],

            'React Components' => [
                'Functional Components',
                'Class Components',
                'Reusable Components',
                'Component Lifecycle',
            ],

            // PHP
            'Introduction to PHP' => [
                'PHP Syntax',
                'PHP Variables',
                'PHP Constants',
                'PHP Comments',
            ],

            // JavaScript
            'JavaScript Basics' => [
                'Variables and Data Types',
                'Operators in JavaScript',
                'Conditions & Loops',
                'Functions in JavaScript',
            ],

            // Python
            'Python Introduction' => [
                'Python Syntax',
                'Variables in Python',
                'Python Input Output',
                'Python Operators',
            ],

            // AI
            'What is Artificial Intelligence' => [
                'Introduction to AI',
                'Types of AI',
                'AI in Real Life',
                'Advantages & Disadvantages of AI',
            ],

            // Cyber Security
            'Cyber Security Introduction' => [
                'Introduction to Cyber Security',
                'Types of Cyber Threats',
                'Cyber Attack Examples',
                'Cyber Security Best Practices',
            ],

            // Docker
            'Introduction to Docker' => [
                'What is Docker?',
                'Docker vs Virtual Machine',
                'Docker Installation',
                'Docker Architecture',
            ],
        ];

        foreach ($topicsData as $seriesName => $topicList) {

            $series = Series::where('name', $seriesName)->first();

            if (!$series) {
                continue;
            }

            foreach ($topicList as $index => $topicName) {

                DB::table('topics')->updateOrInsert(
                    [
                        'slug' => Str::slug($topicName),
                    ],
                    [
                        'series_id'         => $series->id,
                        'name'              => $topicName,
                        'slug'              => Str::slug($topicName),
                        'duration_minutes'  => rand(10, 60),
                        'starts_at'         => now(),
                        'ends_at'           => now()->addDays(30),
                        'passing_marks'     => 40,
                        'total_questions'   => rand(10, 50),
                        'calculator'        => false,
                        'show_result'       => true,
                        'show_solution'     => true,
                        'shuffle_questions' => true,
                        'status'            => true,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ]
                );
            }
        }
    }
}
