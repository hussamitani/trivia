<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use App\Enums\ScoringStrategy;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The quizzes that ship with the repo: database/data/quiz_1.json … quiz_10.json
        foreach (range(1, 10) as $number) {
            $this->importQuiz(database_path("data/quiz_{$number}.json"));
        }
    }

    public function importQuiz(string $path): void
    {
        $json = file_get_contents($path);
        $data = json_decode($json, true);

        $quiz = Quiz::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'scoring_strategy' => ScoringStrategy::tryFrom($data['scoring_strategy'] ?? '') ?? ScoringStrategy::NO_PENALTY,
        ]);

        $questionSortOrder = 0;
        foreach ($data['quiz'] as $questions) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'text' => $questions['question'],
                'type' => QuestionType::tryFrom($questions['type']),
                'sort_order' => $question['sort_order'] ?? $questionSortOrder,
            ]);

            $questionSortOrder++;

            $optionSortOrder = 0;
            foreach ($questions['options'] as $option) {
                Option::create([
                    'question_id' => $question->id,
                    'text' => $option['text'],
                    'is_correct' => $option['is_correct'] ?? false,
                    'sort_order' => $option['sort_order'] ?? $optionSortOrder,
                ]);

                $optionSortOrder++;
            }
        }
    }
}
