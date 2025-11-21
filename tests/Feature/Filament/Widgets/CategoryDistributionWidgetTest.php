<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\CategoryDistributionWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryDistributionWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_returns_chart_data(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        Note::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertArrayHasKey('datasets', $data);
        $this->assertArrayHasKey('labels', $data);
        $this->assertIsArray($data['datasets']);
        $this->assertIsArray($data['labels']);
    }

    public function test_widget_shows_category_distribution(): void
    {
        $user = $this->actingAsUser();
        $category1 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        $category2 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Personal']);

        Note::factory()->count(5)->create(['user_id' => $user->id, 'category_id' => $category1->id]);
        Note::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => $category2->id]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertCount(1, $data['datasets']);
        $this->assertEquals([5, 3], $data['datasets'][0]['data']);
    }

    public function test_widget_includes_notes_without_category(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);

        Note::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        Note::factory()->count(2)->create(['user_id' => $user->id, 'category_id' => null]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertCount(1, $data['datasets']);
        $this->assertEquals([3, 2], $data['datasets'][0]['data']);
        $this->assertStringContainsString(__('filament.no_category'), $data['labels'][1]);
    }

    public function test_widget_shows_percentages_in_labels(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);

        Note::factory()->count(7)->create(['user_id' => $user->id, 'category_id' => $category->id]);
        Note::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => null]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        // Labels should contain count and percentage
        $this->assertStringContainsString('7', $data['labels'][0]);
        $this->assertStringContainsString('70', $data['labels'][0]); // 70%
        $this->assertStringContainsString('3', $data['labels'][1]);
        $this->assertStringContainsString('30', $data['labels'][1]); // 30%
    }

    public function test_widget_uses_category_colors(): void
    {
        $user = $this->actingAsUser();
        $category1 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work', 'color' => '#ff0000']);
        $category2 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Personal', 'color' => '#00ff00']);

        Note::factory()->create(['user_id' => $user->id, 'category_id' => $category1->id]);
        Note::factory()->create(['user_id' => $user->id, 'category_id' => $category2->id]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertContains('#ff0000', $data['datasets'][0]['backgroundColor']);
        $this->assertContains('#00ff00', $data['datasets'][0]['backgroundColor']);
    }

    public function test_widget_excludes_categories_without_notes(): void
    {
        $user = $this->actingAsUser();
        $category1 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        $category2 = Category::factory()->create(['user_id' => $user->id, 'name' => 'Personal']);

        // Only create notes for category1
        Note::factory()->count(5)->create(['user_id' => $user->id, 'category_id' => $category1->id]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        // Should only show one category
        $this->assertCount(1, $data['labels']);
        $this->assertStringContainsString('Work', $data['labels'][0]);
    }

    public function test_widget_has_correct_chart_type(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $type = $component->instance()->getType();
        $this->assertEquals('pie', $type);
    }

    public function test_widget_shows_empty_data_with_no_notes(): void
    {
        $this->actingAsUser();

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertArrayHasKey('datasets', $data);
        $this->assertArrayHasKey('labels', $data);
        $this->assertEmpty($data['labels']);
    }

    public function test_widget_handles_single_category(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id, 'name' => 'Work']);
        Note::factory()->count(10)->create(['user_id' => $user->id, 'category_id' => $category->id]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertCount(1, $data['labels']);
        $this->assertStringContainsString('100', $data['labels'][0]); // 100%
    }

    public function test_widget_uses_gray_color_for_uncategorized(): void
    {
        $user = $this->actingAsUser();
        Note::factory()->count(5)->create(['user_id' => $user->id, 'category_id' => null]);

        $component = Livewire::test(CategoryDistributionWidget::class)
            ->assertStatus(200);

        $data = $component->instance()->getCachedData();

        $this->assertContains('#9ca3af', $data['datasets'][0]['backgroundColor']);
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
