<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('questions')->truncate();
        
        $jsonPath = __DIR__ . '/questions_parsed.json';
        $questions = json_decode(file_get_contents($jsonPath), true);
        
        foreach ($questions as $q) {
            Question::create([
                'text'     => mb_convert_encoding($q['text'], 'UTF-8', 'auto'),
                'category' => 'General', // These are general situational questions now
                'options'  => $q['options'], // This JSON now has 'text' and 'category'
            ]);
        }
    }
}
