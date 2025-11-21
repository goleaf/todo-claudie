<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\NoteResource\Pages\CreateNote;
use App\Filament\Resources\NoteResource\Pages\EditNote;
use App\Filament\Resources\NoteResource\Pages\ListNotes;
use App\Filament\Resources\NoteResource\Pages\ViewNote;
use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NoteResourceTest extends TestCase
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
        $notes = Note::factory()->count(5)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListNotes::class)
            ->assertOk()
            ->assertCanSeeTableRecords($notes);
    }

    public function test_cannot_see_other_users_notes_in_list(): void
    {
        $otherUser = User::factory()->create();
        $ownNote = Note::factory()->create([
            'user_id' => $this->user->id,
        ]);
        $otherNote = Note::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        Livewire::test(ListNotes::class)
            ->assertCanSeeTableRecords([$ownNote])
            ->assertCanNotSeeTableRecords([$otherNote]);
    }

    public function test_can_render_create_page(): void
    {
        Livewire::test(CreateNote::class)
            ->assertOk();
    }

    public function test_can_create_note(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $newNote = Note::factory()->make([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
        ]);

        Livewire::test(CreateNote::class)
            ->fillForm([
                'title' => $newNote->title,
                'category_id' => $category->id,
                'is_pinned' => false,
                'is_favorite' => false,
                'is_archived' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Note::class, [
            'title' => $newNote->title,
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_create_note_with_tags(): void
    {
        $tags = Tag::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        $newNote = Note::factory()->make([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(CreateNote::class)
            ->fillForm([
                'title' => $newNote->title,
                'tags' => $tags->pluck('id')->toArray(),
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $createdNote = Note::where('title', $newNote->title)->first();

        $this->assertNotNull($createdNote);
        $this->assertCount(3, $createdNote->tags);
        $this->assertTrue($createdNote->tags->contains($tags[0]));
    }

    public function test_can_validate_note_title_is_required(): void
    {
        Livewire::test(CreateNote::class)
            ->fillForm([
                'title' => null,
                'content' => 'Test content',
            ])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required'])
            ->assertNotNotified();
    }

    public function test_can_validate_note_title_max_length(): void
    {
        Livewire::test(CreateNote::class)
            ->fillForm([
                'title' => str_repeat('a', 256),
                'content' => 'Test content',
            ])
            ->call('create')
            ->assertHasFormErrors(['title' => 'max'])
            ->assertNotNotified();
    }

    public function test_can_render_view_page(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ViewNote::class, [
            'record' => $note->id,
        ])
            ->assertOk()
            ->assertSchemaStateSet([
                'title' => $note->title,
            ]);
    }

    public function test_cannot_view_other_users_note(): void
    {
        $otherUser = User::factory()->create();
        $otherNote = Note::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        Livewire::test(ViewNote::class, [
            'record' => $otherNote->id,
        ]);
    }

    public function test_can_render_edit_page(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditNote::class, [
            'record' => $note->id,
        ])
            ->assertOk()
            ->assertSchemaStateSet([
                'title' => $note->title,
            ]);
    }

    public function test_cannot_edit_other_users_note(): void
    {
        $otherUser = User::factory()->create();
        $otherNote = Note::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        Livewire::test(EditNote::class, [
            'record' => $otherNote->id,
        ]);
    }

    public function test_can_update_note(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $note = Note::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
        ]);

        $newCategory = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $newData = Note::factory()->make([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditNote::class, [
            'record' => $note->id,
        ])
            ->fillForm([
                'title' => $newData->title,
                'category_id' => $newCategory->id,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseHas(Note::class, [
            'id' => $note->id,
            'title' => $newData->title,
            'category_id' => $newCategory->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_delete_note(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditNote::class, [
            'record' => $note->id,
        ])
            ->callAction(DeleteAction::class)
            ->assertNotified()
            ->assertRedirect();

        $this->assertSoftDeleted($note);
    }

    public function test_can_filter_notes_by_category(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $noteInCategory = Note::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
        ]);

        $noteWithoutCategory = Note::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => null,
        ]);

        Livewire::test(ListNotes::class)
            ->filterTable('category_id', $category->id)
            ->assertCanSeeTableRecords([$noteInCategory])
            ->assertCanNotSeeTableRecords([$noteWithoutCategory]);
    }

    public function test_can_filter_pinned_notes(): void
    {
        $pinnedNote = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_pinned' => true,
        ]);

        $regularNote = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_pinned' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->filterTable('is_pinned')
            ->assertCanSeeTableRecords([$pinnedNote])
            ->assertCanNotSeeTableRecords([$regularNote]);
    }

    public function test_can_filter_favorite_notes(): void
    {
        $favoriteNote = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_favorite' => true,
        ]);

        $regularNote = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_favorite' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->filterTable('is_favorite')
            ->assertCanSeeTableRecords([$favoriteNote])
            ->assertCanNotSeeTableRecords([$regularNote]);
    }

    public function test_can_filter_archived_notes(): void
    {
        $archivedNote = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_archived' => true,
            'archived_at' => now(),
        ]);

        $activeNote = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_archived' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->filterTable('is_archived')
            ->assertCanSeeTableRecords([$archivedNote])
            ->assertCanNotSeeTableRecords([$activeNote]);
    }

    public function test_can_toggle_pin_action(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_pinned' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->callTableAction('toggle_pin', $note)
            ->assertNotified();

        $this->assertDatabaseHas(Note::class, [
            'id' => $note->id,
            'is_pinned' => true,
        ]);
    }

    public function test_can_toggle_favorite_action(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_favorite' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->callTableAction('toggle_favorite', $note)
            ->assertNotified();

        $this->assertDatabaseHas(Note::class, [
            'id' => $note->id,
            'is_favorite' => true,
        ]);
    }

    public function test_can_toggle_archive_action(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
            'is_archived' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->callTableAction('toggle_archive', $note)
            ->assertNotified();

        $note->refresh();

        $this->assertTrue($note->is_archived);
        $this->assertNotNull($note->archived_at);
    }

    public function test_can_replicate_note(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
            'views_count' => 10,
        ]);

        Livewire::test(ListNotes::class)
            ->callTableAction('replicate', $note)
            ->assertNotified();

        $this->assertDatabaseHas(Note::class, [
            'title' => $note->title.' (copy)',
            'content' => $note->content,
            'user_id' => $this->user->id,
            'views_count' => 0,
        ]);
    }

    public function test_can_search_notes_by_title(): void
    {
        $note = Note::factory()->create([
            'title' => 'Unique Search Title',
            'user_id' => $this->user->id,
        ]);

        Note::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListNotes::class)
            ->searchTable('Unique Search Title')
            ->assertCanSeeTableRecords([$note])
            ->assertCountTableRecords(1);
    }

    public function test_can_bulk_change_category(): void
    {
        $category = Category::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $notes = Note::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'category_id' => null,
        ]);

        Livewire::test(ListNotes::class)
            ->callTableBulkAction('change_category', $notes, data: [
                'category_id' => $category->id,
            ])
            ->assertNotified();

        foreach ($notes as $note) {
            $this->assertDatabaseHas(Note::class, [
                'id' => $note->id,
                'category_id' => $category->id,
            ]);
        }
    }

    public function test_can_bulk_archive_notes(): void
    {
        $notes = Note::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'is_archived' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->callTableBulkAction('archive', $notes)
            ->assertNotified();

        foreach ($notes as $note) {
            $note->refresh();
            $this->assertTrue($note->is_archived);
            $this->assertNotNull($note->archived_at);
        }
    }

    public function test_can_bulk_pin_notes(): void
    {
        $notes = Note::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'is_pinned' => false,
        ]);

        Livewire::test(ListNotes::class)
            ->callTableBulkAction('pin', $notes)
            ->assertNotified();

        foreach ($notes as $note) {
            $this->assertDatabaseHas(Note::class, [
                'id' => $note->id,
                'is_pinned' => true,
            ]);
        }
    }

    public function test_viewing_note_increments_views_count(): void
    {
        $note = Note::factory()->create([
            'user_id' => $this->user->id,
            'views_count' => 5,
        ]);

        Livewire::test(ViewNote::class, [
            'record' => $note->id,
        ])
            ->assertOk();

        $note->refresh();

        $this->assertEquals(6, $note->views_count);
    }
}
