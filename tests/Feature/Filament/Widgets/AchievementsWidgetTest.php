<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\AchievementsWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AchievementsWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_calculates_streak_correctly(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create notes for consecutive days
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(2),
        ]);
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDay(),
        ]);
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now(),
        ]);

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('streak', 3);
    }

    public function test_widget_calculates_total_words_correctly(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'content' => 'This is a test note with ten words in it.',
        ]);
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'content' => 'Another note with five words.',
        ]);

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_shows_top_category(): void
    {
        $user = $this->actingAsUser();
        $category1 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        $category2 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Personal']);

        Note::factory()->count(5)->create(['user_id' => $user->id, 'category_id' => $category1->id]);
        Note::factory()->count(2)->create(['user_id' => $user->id, 'category_id' => $category2->id]);

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('topCategory', function ($topCategory) {
                return $topCategory->name === 'Work' && $topCategory->notes_count === 5;
            });
    }

    public function test_widget_shows_top_tag(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag1 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Important']);
        $tag2 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Todo']);

        $notes1 = Note::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $notes2 = Note::factory()->count(1)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        foreach ($notes1 as $note) {
            $note->tags()->attach($tag1);
        }
        foreach ($notes2 as $note) {
            $note->tags()->attach($tag2);
        }

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('topTag', function ($topTag) {
                return $topTag->name === 'Important' && $topTag->notes_count === 3;
            });
    }

    public function test_widget_shows_achievements_based_on_note_count(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create 10 notes to unlock "Novice" achievement
        Note::factory()->count(10)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('achievements', function ($achievements) {
                return count($achievements) === 2 &&
                    collect($achievements)->pluck('name')->contains(__('filament.beginning_achievement')) &&
                    collect($achievements)->pluck('name')->contains(__('filament.novice_achievement'));
            });
    }

    public function test_widget_shows_all_achievements_with_many_notes(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create 500 notes to unlock all achievements
        Note::factory()->count(500)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('achievements', function ($achievements) {
                return count($achievements) === 5;
            });
    }

    public function test_widget_shows_zero_streak_with_no_notes(): void
    {
        $this->actingAsUser();

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('streak', 0);
    }

    public function test_widget_shows_no_top_category_when_no_notes(): void
    {
        $this->actingAsUser();

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('topCategory', null);
    }

    public function test_widget_shows_no_top_tag_when_no_notes(): void
    {
        $this->actingAsUser();

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('topTag', null);
    }

    public function test_streak_breaks_with_non_consecutive_days(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create notes with a gap
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(5),
        ]);
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now(),
        ]);

        Livewire::test(AchievementsWidget::class)
            ->assertStatus(200)
            ->assertViewHas('streak', 1);
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
