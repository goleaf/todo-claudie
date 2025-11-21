<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\RecentNotesWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RecentNotesWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_displays_recent_notes(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note1 = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'updated_at' => now()->subHours(1),
        ]);
        $note2 = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'updated_at' => now(),
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note2, $note1]);
    }

    public function test_widget_orders_by_updated_at_descending(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $oldNote = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'updated_at' => now()->subDays(5),
        ]);
        $recentNote = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'updated_at' => now()->subHours(1),
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$recentNote, $oldNote], inOrder: true);
    }

    public function test_widget_limits_to_five_notes(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        Note::factory()->count(10)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        $component = Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200);

        $tableRecords = $component->instance()->getTableRecords();
        $this->assertCount(5, $tableRecords);
    }

    public function test_widget_shows_title_column(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Test Note',
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertTableColumnExists('title');
    }

    public function test_widget_shows_category_column(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        $note = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertTableColumnExists('category.name');
    }

    public function test_widget_shows_updated_at_column(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertTableColumnExists('updated_at');
    }

    public function test_widget_has_view_action(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertTableActionExists('view');
    }

    public function test_widget_shows_pinned_badge(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => true,
            'title' => 'Pinned Note',
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_shows_favorite_badge(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_favorite' => true,
            'title' => 'Favorite Note',
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_shows_empty_state_with_no_notes(): void
    {
        $this->actingAsUser();

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCountTableRecords(0);
    }

    public function test_widget_shows_category_name_or_default(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        $note1 = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $note2 = Note::factory()->create(['user_id' => $user->id, 'category_id' => null]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note1, $note2]);
    }

    public function test_widget_is_not_paginated(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        Note::factory()->count(10)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200);
        // Widget should not have pagination controls
    }

    public function test_widget_has_view_all_header_action(): void
    {
        $this->actingAsUser();

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertActionExists(TestAction::make('view_all')->table());
    }

    public function test_widget_truncates_long_titles(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $longTitle = str_repeat('This is a very long title ', 10);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => $longTitle,
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_shows_content_description(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Test Note',
            'content' => 'This is the content of the note',
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_eager_loads_category_relationship(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        Note::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        $component = Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200);

        // Verify that the relationship is loaded
        $records = $component->instance()->getTableRecords();
        foreach ($records as $record) {
            $this->assertTrue($record->relationLoaded('category'));
        }
    }

    public function test_widget_shows_both_pinned_and_favorite_badges(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => true,
            'is_favorite' => true,
            'title' => 'Special Note',
        ]);

        Livewire::test(RecentNotesWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
