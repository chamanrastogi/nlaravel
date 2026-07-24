<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // JSON file path
        $jsonPath = database_path('json/questions.json');

        // Check file exists
        if (!File::exists($jsonPath)) {
            $this->command->error("questions_100.json file not found.");
            return;
        }

        // Read JSON file
        $json = File::get($jsonPath);

        // Convert JSON to array
        $questions = json_decode($json, true);

        if (empty($questions)) {
            $this->command->error("No questions found in JSON.");
            return;
        }

        foreach ($questions as $question) {

            DB::table('questions')->updateOrInsert(
                [
                    'name' => $question['name'],
                ],
                [
                    'topic_id' => $question['topic_id'],
                    'que_type_id' => $question['que_type_id'],
                    'image' => $question['image'],
                    'text' => $question['text'],
                    'marks' => $question['marks'],

                    'ans1' => $question['ans1'],
                    'ans2' => $question['ans2'],
                    'ans3' => $question['ans3'],
                    'ans4' => $question['ans4'],

                    'rt' => $question['rt'],
                    'rt1' => $question['rt1'],
                    'rt2' => $question['rt2'],

                    'solution' => $question['solution'],
                    'status' => $question['status'],

                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('100 Questions Seeded Successfully.');
    }
}
