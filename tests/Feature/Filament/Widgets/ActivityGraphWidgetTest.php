<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\ActivityGraphWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ActivityGraphWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(ActivityGraphWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_returns_chart_data(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        Note::factory()->count(5)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        $component = Livewire::test(ActivityGraphWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertArrayHasKey('datasets', $data);
        $this->assertArrayHasKey('labels', $data);
        $this->assertIsArray($data['datasets']);
        $this->assertIsArray($data['labels']);
    }

    public function test_widget_filters_by_week(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create notes within the week
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(3),
        ]);

        // Create notes outside the week
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(10),
        ]);

        $component = Livewire::test(ActivityGraphWidget::class)
            ->set('filter', 'week')
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();
        $this->assertNotEmpty($data['datasets']);
    }

    public function test_widget_filters_by_month(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(15),
        ]);

        $component = Livewire::test(ActivityGraphWidget::class)
            ->set('filter', 'month')
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();
        $this->assertNotEmpty($data['datasets']);
    }

    public function test_widget_filters_by_year(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subMonths(6),
        ]);

        $component = Livewire::test(ActivityGraphWidget::class)
            ->set('filter', 'year')
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();
        $this->assertNotEmpty($data['datasets']);
    }

    public function test_widget_groups_notes_by_date(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create multiple notes on the same day
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now(),
        ]);

        $component = Livewire::test(ActivityGraphWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();
        $this->assertIsArray($data['datasets'][0]['data']);
    }

    public function test_widget_shows_empty_data_with_no_notes(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(ActivityGraphWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();
        $this->assertArrayHasKey('datasets', $data);
        $this->assertArrayHasKey('labels', $data);
    }

    public function test_widget_has_correct_chart_type(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(ActivityGraphWidget::class)
            ->assertStatus(200);

        $type = $component->instance()->getType();
        $this->assertEquals('line', $type);
    }

    public function test_widget_has_filter_options(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(ActivityGraphWidget::class)
            ->assertStatus(200);

        $filters = $component->instance()->getFilters();
        $this->assertIsArray($filters);
        $this->assertArrayHasKey('week', $filters);
        $this->assertArrayHasKey('month', $filters);
        $this->assertArrayHasKey('year', $filters);
    }

    public function test_widget_highlights_peak_activity_days(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create different amounts of notes on different days
        Note::factory()->count(5)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(2),
        ]);
        Note::factory()->count(2)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDay(),
        ]);

        $component = Livewire::test(ActivityGraphWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();
        $this->assertArrayHasKey('pointBackgroundColor', $data['datasets'][0]);
    }

    public function test_widget_includes_all_dates_in_range(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        // Create a note only on one day
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'created_at' => now()->subDays(5),
        ]);

        $component = Livewire::test(ActivityGraphWidget::class)
            ->set('filter', 'week')
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();
        // Should have labels for all days in the week, not just days with notes
        $this->assertGreaterThan(1, count($data['labels']));
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
