<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages\CreateCategory;
use App\Filament\Resources\CategoryResource\Pages\EditCategory;
use App\Filament\Resources\CategoryResource\Pages\ListCategories;
use App\Filament\Resources\CategoryResource\Pages\ViewCategory;
use App\Models\Category;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryResourceTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_render_list_page(): void
    {
        $categories = Category::factory()->count(5)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListCategories::class)
            ->assertOk()
            ->assertCanSeeTableRecords($categories);
    }

    public function test_cannot_see_other_users_categories_in_list(): void
    {
        $otherUser = User::factory()->create();
        $ownCategory = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);
        $otherCategory = Category::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        Livewire::test(ListCategories::class)
            ->assertCanSeeTableRecords([$ownCategory])
            ->assertCanNotSeeTableRecords([$otherCategory]);
    }

    public function test_can_render_create_page(): void
    {
        Livewire::test(CreateCategory::class)
            ->assertOk();
    }

    public function test_can_create_category(): void
    {
        $newCategory = Category::factory()->make([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => $newCategory->name,
                'color' => $newCategory->color,
                'icon' => 'heroicon-o-briefcase',
                'description' => $newCategory->description,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Category::class, [
            'name' => $newCategory->name,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_validate_category_name_is_required(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => null,
                'color' => '#3b82f6',
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required'])
            ->assertNotNotified();
    }

    public function test_can_validate_category_name_max_length(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => str_repeat('a', 101),
                'color' => '#3b82f6',
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'max'])
            ->assertNotNotified();
    }

    public function test_can_validate_category_color_is_required(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Test Category',
                'color' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['color' => 'required'])
            ->assertNotNotified();
    }

    public function test_can_render_view_page(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ViewCategory::class, [
            'record' => $category->id,
        ])
            ->assertOk()
            ->assertSchemaStateSet([
                'name' => $category->name,
                'color' => $category->color,
                'icon' => $category->icon,
                'description' => $category->description,
            ]);
    }

    public function test_cannot_view_other_users_category(): void
    {
        $otherUser = User::factory()->create();
        $otherCategory = Category::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        Livewire::test(ViewCategory::class, [
            'record' => $otherCategory->id,
        ]);
    }

    public function test_can_render_edit_page(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditCategory::class, [
            'record' => $category->id,
        ])
            ->assertOk()
            ->assertSchemaStateSet([
                'name' => $category->name,
                'color' => $category->color,
                'icon' => $category->icon,
                'description' => $category->description,
            ]);
    }

    public function test_cannot_edit_other_users_category(): void
    {
        $otherUser = User::factory()->create();
        $otherCategory = Category::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        Livewire::test(EditCategory::class, [
            'record' => $otherCategory->id,
        ]);
    }

    public function test_can_update_category(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $newData = Category::factory()->make([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditCategory::class, [
            'record' => $category->id,
        ])
            ->fillForm([
                'name' => $newData->name,
                'color' => $newData->color,
                'icon' => 'heroicon-o-home',
                'description' => $newData->description,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseHas(Category::class, [
            'id' => $category->id,
            'name' => $newData->name,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_delete_category(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditCategory::class, [
            'record' => $category->id,
        ])
            ->callAction(DeleteAction::class)
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseMissing(Category::class, [
            'id' => $category->id,
        ]);
    }

    public function test_can_filter_categories_with_notes(): void
    {
        $categoryWithNotes = Category::factory()
            ->hasNotes(3, ['user_id' => $this->user->id])
            ->create([
                'user_id' => $this->user->id,
            ]);

        $categoryWithoutNotes = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListCategories::class)
            ->filterTable('with_notes')
            ->assertCanSeeTableRecords([$categoryWithNotes])
            ->assertCanNotSeeTableRecords([$categoryWithoutNotes]);
    }

    public function test_can_filter_empty_categories(): void
    {
        $categoryWithNotes = Category::factory()
            ->hasNotes(3, ['user_id' => $this->user->id])
            ->create([
                'user_id' => $this->user->id,
            ]);

        $categoryWithoutNotes = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListCategories::class)
            ->filterTable('empty')
            ->assertCanSeeTableRecords([$categoryWithoutNotes])
            ->assertCanNotSeeTableRecords([$categoryWithNotes]);
    }

    public function test_can_sort_categories_by_name(): void
    {
        $categories = Category::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListCategories::class)
            ->sortTable('name')
            ->assertCanSeeTableRecords($categories->sortBy('name'), inOrder: true);
    }

    public function test_can_search_categories_by_name(): void
    {
        $category = Category::factory()->create([
            'name' => 'Unique Search Name',
            'user_id' => $this->user->id,
        ]);

        Category::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListCategories::class)
            ->searchTable('Unique Search Name')
            ->assertCanSeeTableRecords([$category])
            ->assertCountTableRecords(1);
    }
}
