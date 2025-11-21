<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_note_has_fillable_attributes(): void
    {
        $note = new Note();
        
        $expected = [
            'user_id',
            'category_id',
            'title',
            'content',
            'is_pinned',
            'is_favorite',
            'is_archived',
            'archived_at',
            'views_count',
            'reminder_at',
        ];
        
        $this->assertEquals($expected, $note->getFillable());
    }

    public function test_note_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $this->assertInstanceOf(User::class, $note->user);
        $this->assertEquals($user->id, $note->user->id);
    }

    public function test_note_belongs_to_category(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $this->assertInstanceOf(Category::class, $note->category);
        $this->assertEquals($category->id, $note->category->id);
    }

    public function test_note_belongs_to_many_tags(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $tags = Tag::factory()->count(3)->create(['user_id' => $user->id]);
        $note->tags()->attach($tags->pluck('id'));
        
        $this->assertCount(3, $note->tags);
        $this->assertInstanceOf(Tag::class, $note->tags->first());
    }

    public function test_note_casts_boolean_attributes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => true,
            'is_favorite' => true,
            'is_archived' => false,
        ]);
        
        $this->assertTrue($note->is_pinned);
        $this->assertTrue($note->is_favorite);
        $this->assertFalse($note->is_archived);
        $this->assertIsBool($note->is_pinned);
    }

    public function test_note_casts_datetime_attributes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'archived_at' => now(),
            'reminder_at' => now(),
        ]);
        
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $note->archived_at);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $note->reminder_at);
    }

    public function test_note_scope_pinned(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => true,
        ]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => false,
        ]);
        
        $pinnedNotes = Note::pinned()->get();
        
        $this->assertCount(1, $pinnedNotes);
        $this->assertTrue($pinnedNotes->first()->is_pinned);
    }

    public function test_note_scope_favorite(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_favorite' => true,
        ]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_favorite' => false,
        ]);
        
        $favoriteNotes = Note::favorite()->get();
        
        $this->assertCount(1, $favoriteNotes);
        $this->assertTrue($favoriteNotes->first()->is_favorite);
    }

    public function test_note_scope_active(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => true,
        ]);
        
        $activeNotes = Note::active()->get();
        
        $this->assertCount(1, $activeNotes);
        $this->assertFalse($activeNotes->first()->is_archived);
    }

    public function test_note_scope_archived(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => true,
        ]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        
        $archivedNotes = Note::archived()->get();
        
        $this->assertCount(1, $archivedNotes);
        $this->assertTrue($archivedNotes->first()->is_archived);
    }

    public function test_note_uses_soft_deletes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $note->delete();
        
        $this->assertSoftDeleted('notes', ['id' => $note->id]);
        $this->assertNotNull($note->fresh()?->deleted_at);
    }
}

