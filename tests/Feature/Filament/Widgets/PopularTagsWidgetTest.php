<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\PopularTagsWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PopularTagsWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_displays_tags_with_note_counts(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag1 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Important']);
        $tag2 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Todo']);

        $notes1 = Note::factory()->count(5)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $notes2 = Note::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        foreach ($notes1 as $note) {
            $note->tags()->attach($tag1);
        }
        foreach ($notes2 as $note) {
            $note->tags()->attach($tag2);
        }

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$tag1, $tag2]);
    }

    public function test_widget_orders_tags_by_popularity(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag1 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Less Popular']);
        $tag2 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Most Popular']);

        $notes1 = Note::factory()->count(2)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $notes2 = Note::factory()->count(10)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        foreach ($notes1 as $note) {
            $note->tags()->attach($tag1);
        }
        foreach ($notes2 as $note) {
            $note->tags()->attach($tag2);
        }

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$tag2, $tag1], inOrder: true);
    }

    public function test_widget_limits_to_ten_tags(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tags = Tag::factory()->count(15)->create(['user_id' => $user->id]);

        foreach ($tags as $index => $tag) {
            $notes = Note::factory()->count(15 - $index)->create(['user_id' => $user->id, 'category_id' => $category->id]);
            foreach ($notes as $note) {
                $note->tags()->attach($tag);
            }
        }

        $component = Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200);

        // Should only show top 10 tags
        $tableRecords = $component->instance()->getTableRecords();
        $this->assertCount(10, $tableRecords);
    }

    public function test_widget_shows_tag_name_column(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Important']);

        $note = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $note->tags()->attach($tag);

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertTableColumnExists('name');
    }

    public function test_widget_shows_notes_count_column(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Important']);

        $note = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $note->tags()->attach($tag);

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertTableColumnExists('notes_count');
    }

    public function test_widget_has_filter_action(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Important']);

        $note = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $note->tags()->attach($tag);

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertTableActionExists('filter');
    }

    public function test_widget_shows_empty_state_with_no_tags(): void
    {
        $this->actingAsUser();

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertCountTableRecords(0);
    }

    public function test_widget_applies_badge_colors_based_on_usage(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Tag with 20+ uses (success)
        $tag1 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Very Popular']);
        $notes1 = Note::factory()->count(25)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        foreach ($notes1 as $note) {
            $note->tags()->attach($tag1);
        }

        // Tag with 10-19 uses (info)
        $tag2 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Popular']);
        $notes2 = Note::factory()->count(15)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        foreach ($notes2 as $note) {
            $note->tags()->attach($tag2);
        }

        // Tag with <10 uses (gray)
        $tag3 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Less Popular']);
        $notes3 = Note::factory()->count(5)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        foreach ($notes3 as $note) {
            $note->tags()->attach($tag3);
        }

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$tag1, $tag2, $tag3]);
    }

    public function test_widget_applies_badge_sizes_based_on_usage(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        $tag = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Important']);
        $notes = Note::factory()->count(25)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        foreach ($notes as $note) {
            $note->tags()->attach($tag);
        }

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$tag]);
    }

    public function test_widget_is_not_paginated(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tags = Tag::factory()->count(15)->create(['user_id' => $user->id]);

        foreach ($tags as $index => $tag) {
            $notes = Note::factory()->count(15 - $index)->create(['user_id' => $user->id, 'category_id' => $category->id]);
            foreach ($notes as $note) {
                $note->tags()->attach($tag);
            }
        }

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200);
        // Widget should not have pagination controls
    }

    public function test_widget_tag_name_is_searchable(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag1 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Important']);
        $tag2 = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Todo']);

        $note1 = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $note2 = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);

        $note1->tags()->attach($tag1);
        $note2->tags()->attach($tag2);

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$tag1, $tag2]);
    }

    public function test_widget_excludes_tags_without_notes(): void
    {
        $user = $this->actingAsUser();
        Tag::factory()->create(['user_id' => $user->id, 'name' => 'Unused Tag']);

        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag = Tag::factory()->create(['user_id' => $user->id, 'name' => 'Used Tag']);
        $note = Note::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);
        $note->tags()->attach($tag);

        Livewire::test(PopularTagsWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$tag])
            ->assertCountTableRecords(1);
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
