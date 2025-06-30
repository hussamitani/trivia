<?php

namespace Database\Seeders;

use App\Models\Deck;
use App\Models\Flashcard;
use Illuminate\Database\Seeder;

class DeckSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->importDeck(database_path('data/deck_1.json'));
        $this->importDeck(database_path('data/deck_2.json'));
        $this->importDeck(database_path('data/deck_3.json'));
    }

    private function importDeck(string $path): void
    {
        $json = file_get_contents($path);
        $data = json_decode($json, true);

        $deck = Deck::create([
            'title' => $data['title'],
            'description' => $data['description'],
        ]);

        foreach ($data['flashcards'] as $flashcard) {
            Flashcard::create([
                'deck_id' => $deck->id,
                'question' => $flashcard['question'],
                'answer' => $flashcard['answer'],
                'hint' => $flashcard['hint'],
                'explanation' => $flashcard['explanation'],
            ]);
        }
    }
}
