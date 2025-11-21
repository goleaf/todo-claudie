<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\NotesStatsWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotesStatsWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_shows_total_notes_count(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        Note::factory()->count(15)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertCount(4, $stats);
        $this->assertEquals(15, $stats[0]->value);
    }

    public function test_widget_shows_active_notes_count(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->count(10)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        Note::factory()->count(5)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => true,
        ]);

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertEquals(10, $stats[1]->value);
    }

    public function test_widget_shows_favorite_notes_count(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->count(7)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_favorite' => true,
        ]);
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_favorite' => false,
        ]);

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertEquals(7, $stats[2]->value);
    }

    public function test_widget_shows_archived_notes_count(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->count(8)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => true,
        ]);
        Note::factory()->count(12)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertEquals(8, $stats[3]->value);
    }

    public function test_widget_calculates_weekly_percentage(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create 10 notes total, 3 in the last week
        Note::factory()->count(7)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subWeeks(2),
        ]);
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(3),
        ]);

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        // 3/10 = 30%
        $this->assertStringContainsString('30', $stats[0]->description);
    }

    public function test_widget_calculates_active_percentage(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->count(8)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        Note::factory()->count(2)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => true,
        ]);

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        // 8/10 = 80%
        $this->assertStringContainsString('80', $stats[1]->description);
    }

    public function test_widget_shows_zero_counts_with_no_notes(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertEquals(0, $stats[0]->value); // Total
        $this->assertEquals(0, $stats[1]->value); // Active
        $this->assertEquals(0, $stats[2]->value); // Favorite
        $this->assertEquals(0, $stats[3]->value); // Archived
    }

    public function test_widget_stats_have_correct_icons(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertEquals('heroicon-o-document-text', $stats[0]->icon);
        $this->assertEquals('heroicon-o-document-check', $stats[1]->icon);
        $this->assertEquals('heroicon-o-star', $stats[2]->icon);
        $this->assertEquals('heroicon-o-archive-box', $stats[3]->icon);
    }

    public function test_widget_stats_have_correct_colors(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertEquals('info', $stats[0]->color);
        $this->assertEquals('success', $stats[1]->color);
        $this->assertEquals('warning', $stats[2]->color);
        $this->assertEquals('gray', $stats[3]->color);
    }

    public function test_widget_stats_have_urls(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertNotNull($stats[0]->url);
        $this->assertNotNull($stats[1]->url);
        $this->assertNotNull($stats[2]->url);
        $this->assertNotNull($stats[3]->url);
    }

    public function test_widget_handles_zero_division_for_percentages(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        // With 0 notes, percentages should be 0
        $this->assertStringContainsString('0', $stats[0]->description);
        $this->assertStringContainsString('0', $stats[1]->description);
    }

    public function test_widget_includes_chart_data_for_total_notes(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->count(5)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(3),
        ]);

        $component = Livewire::test(NotesStatsWidget::class)
            ->assertStatus(200);

        $stats = $component->instance()->getCachedStats();

        $this->assertNotNull($stats[0]->chart);
        $this->assertIsArray($stats[0]->chart);
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
