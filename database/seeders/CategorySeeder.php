<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            ['name' => 'General Knowledge'],
            ['name' => 'Science'],
            ['name' => 'Mathematics'],
            ['name' => 'Computer & Technology'],
            ['name' => 'Sports'],
            ['name' => 'History'],
            ['name' => 'Geography'],
            ['name' => 'English'],
            ['name' => 'Reasoning'],
            ['name' => 'Current Affairs'],
            ['name' => 'Movies & Entertainment'],
            ['name' => 'Mythology'],
            ['name' => 'Politics'],
            ['name' => 'Business & Economy'],
            ['name' => 'Health & Fitness'],
            ['name' => 'Artificial Intelligence'],
            ['name' => 'Cyber Security'],
            ['name' => 'Programming'],
            ['name' => 'Laravel'],
            ['name' => 'React JS'],
            ['name' => 'PHP'],
            ['name' => 'JavaScript'],

            // Custom slug
            [
                'name' => 'HTML & CSS',
                'slug' => 'html-and-css'
            ],

            ['name' => 'Database'],
            ['name' => 'Linux'],
            ['name' => 'DevOps'],
            ['name' => 'Cloud Computing'],
            ['name' => 'Mobile Development'],
            ['name' => 'Node JS'],
            ['name' => 'Python'],
            ['name' => 'Java'],

            // Custom slug
            [
                'name' => 'C++',
                'slug' => 'cpp'
            ],

            ['name' => 'Data Structures'],
            ['name' => 'Machine Learning'],
            ['name' => 'UI/UX Design'],
            ['name' => 'Web Development'],
            ['name' => 'API Development'],
            ['name' => 'Networking'],
            ['name' => 'Ethical Hacking'],
            ['name' => 'Indian Constitution'],
        ];

        foreach ($categories as $category) {

            $name = is_array($category)
                ? $category['name']
                : $category;

            $slug = is_array($category) && isset($category['slug'])
                ? $category['slug']
                : Str::slug($name);

            DB::table('categories')->updateOrInsert(
                [
                    'slug' => $slug,
                ],
                [
                    'name'       => $name,
                    'slug'       => $slug,
                    'image'      => null,
                    'status'     => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
