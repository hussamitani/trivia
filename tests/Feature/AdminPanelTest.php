<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Filament\Resources\Quizzes\Pages\ViewQuiz;
use App\Filament\Resources\Quizzes\RelationManagers\AttemptsRelationManager;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

/**
 * Smoke test for the Filament admin panel after the Filament 3 → 5 upgrade:
 * every page of the quiz resource renders, including the nested repeaters and the attempts relation manager.
 */
class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_quiz_resource_pages_render(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['title' => 'Capitals']);
        $question = $quiz->questions()->create(['text' => 'Capital of France?', 'type' => QuestionType::SINGLE_CHOICE]);
        $question->options()->create(['text' => 'Paris', 'is_correct' => true, 'points' => 1]);
        Attempt::create(['quiz_id' => $quiz->id, 'user_id' => $user->id, 'started_at' => now()->subMinute(), 'ended_at' => now()]);

        $this->actingAs($user);

        $this->get('/trivia/quizzes')->assertOk()->assertSee('Capitals');
        $this->get('/trivia/quizzes/create')->assertOk();
        $this->get("/trivia/quizzes/{$quiz->id}")->assertOk()->assertSee('Capital of France?');
        $this->get("/trivia/quizzes/{$quiz->id}/edit")->assertOk()->assertSee('Paris');
    }

    public function test_admin_labels_come_from_the_german_translations(): void
    {
        app()->setLocale('de');
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['title' => 'Hauptstädte']);
        $quiz->questions()->create(['text' => 'Hauptstadt von Frankreich?', 'type' => QuestionType::SINGLE_CHOICE]);

        $this->actingAs($user);

        $this->get('/trivia/quizzes')->assertOk()->assertSee(['Quizze', 'Titel', 'Fragen', 'Versuche']);
        $this->get("/trivia/quizzes/{$quiz->id}/edit")->assertOk()
            ->assertSee(['Beschreibung', 'Frage hinzufügen', 'Antwort hinzufügen', 'Eine richtige Antwort']);
        $this->get("/trivia/quizzes/{$quiz->id}")->assertOk()->assertSee('Los geht’s');
        // The relation manager renders lazily, so its title isn't in the first response.
        $this->assertSame('Versuche', AttemptsRelationManager::getTitle($quiz, ViewQuiz::class));
    }

    public function test_every_translation_key_exists_in_every_language(): void
    {
        $locales = array_map('basename', glob(lang_path('*'), GLOB_ONLYDIR));
        $files = array_unique(array_map('basename', glob(lang_path('*/*.php'))));

        foreach ($files as $file) {
            $keys = [];
            foreach ($locales as $locale) {
                $path = lang_path("{$locale}/{$file}");
                $this->assertFileExists($path);
                $keys[$locale] = array_keys(Arr::dot(require $path));
            }
            foreach ($keys as $locale => $localeKeys) {
                $this->assertEqualsCanonicalizing($keys['en'], $localeKeys, "lang/{$locale}/{$file} differs from lang/en/{$file}");
            }
        }
    }
}
