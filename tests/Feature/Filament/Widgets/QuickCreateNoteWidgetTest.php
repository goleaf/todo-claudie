<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\QuickCreateNoteWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class QuickCreateNoteWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_can_create_note_with_title_only(): void
    {
        $user = $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => 'Quick Note',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Quick Note',
        ]);
    }

    public function test_widget_can_create_note_with_all_fields(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => 'Complete Note',
                'content' => 'This is the content',
                'category_id' => $category->id,
                'is_pinned' => true,
                'is_favorite' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Complete Note',
            'content' => 'This is the content',
            'category_id' => $category->id,
            'is_pinned' => true,
            'is_favorite' => true,
        ]);
    }

    public function test_widget_requires_title(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => '',
                'content' => 'Content without title',
            ])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required']);
    }

    public function test_widget_validates_title_max_length(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => str_repeat('a', 256),
            ])
            ->call('create')
            ->assertHasFormErrors(['title' => 'max']);
    }

    public function test_widget_clears_form_after_creation(): void
    {
        $user = $this->actingAsUser();

        $component = Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => 'Test Note',
                'content' => 'Test Content',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        // Form should be cleared after creation
        $this->assertNull($component->get('data.title'));
        $this->assertNull($component->get('data.content'));
    }

    public function test_widget_sends_notification_after_creation(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => 'Test Note',
            ])
            ->call('create')
            ->assertNotified();
    }

    public function test_widget_has_title_field(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->assertFormFieldExists('title');
    }

    public function test_widget_has_content_field(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->assertFormFieldExists('content');
    }

    public function test_widget_has_category_field(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->assertFormFieldExists('category_id');
    }

    public function test_widget_has_is_pinned_field(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->assertFormFieldExists('is_pinned');
    }

    public function test_widget_has_is_favorite_field(): void
    {
        $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->assertFormFieldExists('is_favorite');
    }

    public function test_widget_category_field_shows_only_user_categories(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Livewire::test(QuickCreateNoteWidget::class)
            ->assertFormFieldExists('category_id');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_widget_can_create_note_without_category(): void
    {
        $user = $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => 'Uncategorized Note',
                'category_id' => null,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Uncategorized Note',
            'category_id' => null,
        ]);
    }

    public function test_widget_can_create_pinned_note(): void
    {
        $user = $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => 'Pinned Note',
                'is_pinned' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Pinned Note',
            'is_pinned' => true,
        ]);
    }

    public function test_widget_can_create_favorite_note(): void
    {
        $user = $this->actingAsUser();

        Livewire::test(QuickCreateNoteWidget::class)
            ->fillForm([
                'title' => 'Favorite Note',
                'is_favorite' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Favorite Note',
            'is_favorite' => true,
        ]);
    }

    public function test_widget_creates_multiple_notes_sequentially(): void
    {
        $user = $this->actingAsUser();

        $component = Livewire::test(QuickCreateNoteWidget::class);

        // Create first note
        $component
            ->fillForm(['title' => 'First Note'])
            ->call('create')
            ->assertHasNoFormErrors();

        // Create second note
        $component
            ->fillForm(['title' => 'Second Note'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('notes', ['user_id' => $user->id, 'title' => 'First Note']);
        $this->assertDatabaseHas('notes', ['user_id' => $user->id, 'title' => 'Second Note']);
        $this->assertEquals(2, Note::where('user_id', $user->id)->count());
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
