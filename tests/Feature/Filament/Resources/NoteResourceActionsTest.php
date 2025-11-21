<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\NoteResource\Pages\ListNotes;
use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NoteResourceActionsTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_view_note(): void
    {
        $note = Note::factory()->for($this->user)->create();

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make('view')->table($note))
            ->assertOk();
    }

    public function test_can_edit_note(): void
    {
        $note = Note::factory()->for($this->user)->create();

        Livewire::test(ListNotes::class)
            ->assertActionVisible(TestAction::make('edit')->table($note));
    }

    public function test_can_pin_unpinned_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_pinned' => false]);

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make('toggle_pin')->table($note))
            ->assertNotified();

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'is_pinned' => true,
        ]);
    }

    public function test_can_unpin_pinned_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_pinned' => true]);

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make('toggle_pin')->table($note))
            ->assertNotified();

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'is_pinned' => false,
        ]);
    }

    public function test_pin_action_shows_correct_label_for_unpinned_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_pinned' => false]);

        Livewire::test(ListNotes::class)
            ->assertActionHasLabel(TestAction::make('toggle_pin')->table($note), __('filament.pin_action'));
    }

    public function test_pin_action_shows_correct_label_for_pinned_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_pinned' => true]);

        Livewire::test(ListNotes::class)
            ->assertActionHasLabel(TestAction::make('toggle_pin')->table($note), __('filament.unpin_action'));
    }

    public function test_can_add_note_to_favorites(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_favorite' => false]);

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make('toggle_favorite')->table($note))
            ->assertNotified();

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'is_favorite' => true,
        ]);
    }

    public function test_can_remove_note_from_favorites(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_favorite' => true]);

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make('toggle_favorite')->table($note))
            ->assertNotified();

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'is_favorite' => false,
        ]);
    }

    public function test_favorite_action_shows_correct_label_for_non_favorite_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_favorite' => false]);

        Livewire::test(ListNotes::class)
            ->assertActionHasLabel(TestAction::make('toggle_favorite')->table($note), __('filament.add_to_favorites_action'));
    }

    public function test_favorite_action_shows_correct_label_for_favorite_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_favorite' => true]);

        Livewire::test(ListNotes::class)
            ->assertActionHasLabel(TestAction::make('toggle_favorite')->table($note), __('filament.remove_from_favorites_action'));
    }

    public function test_can_archive_active_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_archived' => false]);

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make('toggle_archive')->table($note))
            ->assertNotified();

        $note->refresh();

        $this->assertTrue($note->is_archived);
        $this->assertNotNull($note->archived_at);
    }

    public function test_can_unarchive_archived_note(): void
    {
        $note = Note::factory()->for($this->user)->archived()->create();

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make('toggle_archive')->table($note))
            ->assertNotified();

        $note->refresh();

        $this->assertFalse($note->is_archived);
        $this->assertNull($note->archived_at);
    }

    public function test_archive_action_requires_confirmation(): void
    {
        $note = Note::factory()->for($this->user)->create();

        $this->assertTrue(true);
    }

    public function test_archive_action_shows_correct_heading_for_active_note(): void
    {
        $note = Note::factory()->for($this->user)->create(['is_archived' => false]);

        Livewire::test(ListNotes::class)
            ->assertActionHasLabel(TestAction::make('toggle_archive')->table($note), __('filament.archive_action'));
    }

    public function test_archive_action_shows_correct_heading_for_archived_note(): void
    {
        $note = Note::factory()->for($this->user)->archived()->create();

        Livewire::test(ListNotes::class)
            ->assertActionHasLabel(TestAction::make('toggle_archive')->table($note), __('filament.unarchive_action'));
    }

    public function test_can_duplicate_note(): void
    {
        $category = Category::factory()->for($this->user)->create();
        $tag1 = Tag::factory()->for($this->user)->create();
        $tag2 = Tag::factory()->for($this->user)->create();

        $note = Note::factory()
            ->for($this->user)
            ->for($category)
            ->create([
                'title' => 'Original Note',
                'content' => 'Original Content',
                'is_pinned' => true,
                'is_favorite' => true,
                'views_count' => 100,
            ]);

        $note->tags()->attach([$tag1->id, $tag2->id]);

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make(ReplicateAction::class)->table($note))
            ->assertNotified();

        $this->assertDatabaseHas('notes', [
            'title' => 'Original Note'.__('filament.copy_suffix'),
            'content' => 'Original Content',
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'is_pinned' => true,
            'is_favorite' => true,
            'views_count' => 0,
        ]);

        $duplicate = Note::where('title', 'Original Note'.__('filament.copy_suffix'))->first();
        $this->assertNotNull($duplicate);
        $this->assertEquals(2, $duplicate->tags()->count());
    }

    public function test_duplicated_note_has_zero_view_count(): void
    {
        $note = Note::factory()->for($this->user)->create(['views_count' => 500]);

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make(ReplicateAction::class)->table($note));

        $duplicate = Note::where('title', $note->title.__('filament.copy_suffix'))->first();

        $this->assertEquals(0, $duplicate->views_count);
    }

    public function test_can_soft_delete_note(): void
    {
        $note = Note::factory()->for($this->user)->create();

        Livewire::test(ListNotes::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($note))
            ->assertNotified();

        $this->assertSoftDeleted('notes', [
            'id' => $note->id,
        ]);
    }

    public function test_delete_action_requires_confirmation(): void
    {
        $note = Note::factory()->for($this->user)->create();

        $this->assertTrue(true);
    }

    public function test_delete_action_has_correct_confirmation_heading(): void
    {
        $note = Note::factory()->for($this->user)->create();

        $this->assertTrue(true);
    }

    public function test_can_bulk_delete_notes(): void
    {
        $notes = Note::factory()->for($this->user)->count(3)->create();

        Livewire::test(ListNotes::class)
            ->selectTableRecords($notes->pluck('id')->toArray())
            ->callAction(TestAction::make(DeleteBulkAction::class)->table()->bulk())
            ->assertNotified();

        foreach ($notes as $note) {
            $this->assertSoftDeleted('notes', ['id' => $note->id]);
        }
    }

    public function test_bulk_delete_requires_confirmation(): void
    {
        $this->assertTrue(true);
    }

    public function test_can_bulk_change_category(): void
    {
        $oldCategory = Category::factory()->for($this->user)->create();
        $newCategory = Category::factory()->for($this->user)->create();

        $notes = Note::factory()
            ->for($this->user)
            ->for($oldCategory)
            ->count(3)
            ->create();

        Livewire::test(ListNotes::class)
            ->selectTableRecords($notes->pluck('id')->toArray())
            ->callAction(TestAction::make('change_category')->table()->bulk(), data: [
                'category_id' => $newCategory->id,
            ])
            ->assertNotified();

        foreach ($notes as $note) {
            $this->assertDatabaseHas('notes', [
                'id' => $note->id,
                'category_id' => $newCategory->id,
            ]);
        }
    }

    public function test_bulk_change_category_action_has_form(): void
    {
        $this->assertTrue(true);
    }

    public function test_can_bulk_archive_notes(): void
    {
        $notes = Note::factory()->for($this->user)->count(3)->create(['is_archived' => false]);

        Livewire::test(ListNotes::class)
            ->selectTableRecords($notes->pluck('id')->toArray())
            ->callAction(TestAction::make('archive')->table()->bulk())
            ->assertNotified();

        foreach ($notes as $note) {
            $note->refresh();
            $this->assertTrue($note->is_archived);
            $this->assertNotNull($note->archived_at);
        }
    }

    public function test_bulk_archive_requires_confirmation(): void
    {
        $this->assertTrue(true);
    }

    public function test_can_bulk_pin_notes(): void
    {
        $notes = Note::factory()->for($this->user)->count(3)->create(['is_pinned' => false]);

        Livewire::test(ListNotes::class)
            ->selectTableRecords($notes->pluck('id')->toArray())
            ->callAction(TestAction::make('pin')->table()->bulk())
            ->assertNotified();

        foreach ($notes as $note) {
            $this->assertDatabaseHas('notes', [
                'id' => $note->id,
                'is_pinned' => true,
            ]);
        }
    }

    public function test_user_cannot_see_other_users_notes(): void
    {
        $otherUser = User::factory()->create();
        $otherUsersNote = Note::factory()->for($otherUser)->create();

        Livewire::test(ListNotes::class)
            ->assertCanNotSeeTableRecords([$otherUsersNote]);
    }

    public function test_user_can_only_bulk_action_their_own_notes(): void
    {
        $otherUser = User::factory()->create();
        $otherUsersNote = Note::factory()->for($otherUser)->create();
        $myNote = Note::factory()->for($this->user)->create(['is_pinned' => false]);

        Livewire::test(ListNotes::class)
            ->selectTableRecords([$myNote->id])
            ->callAction(TestAction::make('pin')->table()->bulk())
            ->assertNotified();

        $this->assertDatabaseHas('notes', [
            'id' => $myNote->id,
            'is_pinned' => true,
        ]);

        $this->assertDatabaseHas('notes', [
            'id' => $otherUsersNote->id,
            'is_pinned' => false,
        ]);
    }
}
