<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\TagResource\Pages\CreateTag;
use App\Filament\Resources\TagResource\Pages\EditTag;
use App\Filament\Resources\TagResource\Pages\ListTags;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TagResourceTest extends TestCase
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
        $tags = Tag::factory()->count(5)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListTags::class)
            ->assertOk()
            ->assertCanSeeTableRecords($tags);
    }

    public function test_cannot_see_other_users_tags_in_list(): void
    {
        $otherUser = User::factory()->create();
        $ownTag = Tag::factory()->create([
            'user_id' => $this->user->id,
        ]);
        $otherTag = Tag::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        Livewire::test(ListTags::class)
            ->assertCanSeeTableRecords([$ownTag])
            ->assertCanNotSeeTableRecords([$otherTag]);
    }

    public function test_can_render_create_page(): void
    {
        Livewire::test(CreateTag::class)
            ->assertOk();
    }

    public function test_can_create_tag(): void
    {
        $newTag = Tag::factory()->make([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(CreateTag::class)
            ->fillForm([
                'name' => $newTag->name,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Tag::class, [
            'name' => $newTag->name,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_validate_tag_name_is_required(): void
    {
        Livewire::test(CreateTag::class)
            ->fillForm([
                'name' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required'])
            ->assertNotNotified();
    }

    public function test_can_validate_tag_name_max_length(): void
    {
        Livewire::test(CreateTag::class)
            ->fillForm([
                'name' => str_repeat('a', 51),
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'max'])
            ->assertNotNotified();
    }

    public function test_can_render_edit_page(): void
    {
        $tag = Tag::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditTag::class, [
            'record' => $tag->id,
        ])
            ->assertOk()
            ->assertSchemaStateSet([
                'name' => $tag->name,
                'slug' => $tag->slug,
            ]);
    }

    public function test_cannot_edit_other_users_tag(): void
    {
        $otherUser = User::factory()->create();
        $otherTag = Tag::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        Livewire::test(EditTag::class, [
            'record' => $otherTag->id,
        ]);
    }

    public function test_can_update_tag(): void
    {
        $tag = Tag::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $newData = Tag::factory()->make([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(EditTag::class, [
            'record' => $tag->id,
        ])
            ->fillForm([
                'name' => $newData->name,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseHas(Tag::class, [
            'id' => $tag->id,
            'name' => $newData->name,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_delete_tag(): void
    {
        $tag = Tag::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListTags::class)
            ->callTableAction('delete', $tag)
            ->assertNotified();

        $this->assertDatabaseMissing(Tag::class, [
            'id' => $tag->id,
        ]);
    }

    public function test_can_filter_tags_with_notes(): void
    {
        $tagWithNotes = Tag::factory()
            ->hasNotes(3, ['user_id' => $this->user->id])
            ->create([
                'user_id' => $this->user->id,
            ]);

        $tagWithoutNotes = Tag::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListTags::class)
            ->filterTable('with_notes')
            ->assertCanSeeTableRecords([$tagWithNotes])
            ->assertCanNotSeeTableRecords([$tagWithoutNotes]);
    }

    public function test_can_filter_tags_without_notes(): void
    {
        $tagWithNotes = Tag::factory()
            ->hasNotes(3, ['user_id' => $this->user->id])
            ->create([
                'user_id' => $this->user->id,
            ]);

        $tagWithoutNotes = Tag::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListTags::class)
            ->filterTable('empty')
            ->assertCanSeeTableRecords([$tagWithoutNotes])
            ->assertCanNotSeeTableRecords([$tagWithNotes]);
    }

    public function test_can_sort_tags_by_name(): void
    {
        $tags = Tag::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListTags::class)
            ->sortTable('name')
            ->assertCanSeeTableRecords($tags->sortBy('name'), inOrder: true);
    }

    public function test_can_search_tags_by_name(): void
    {
        $tag = Tag::factory()->create([
            'name' => 'Unique Search Tag',
            'user_id' => $this->user->id,
        ]);

        Tag::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListTags::class)
            ->searchTable('Unique Search Tag')
            ->assertCanSeeTableRecords([$tag])
            ->assertCountTableRecords(1);
    }

    public function test_can_bulk_delete_tags(): void
    {
        $tags = Tag::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test(ListTags::class)
            ->callTableBulkAction('delete', $tags)
            ->assertNotified();

        foreach ($tags as $tag) {
            $this->assertDatabaseMissing(Tag::class, [
                'id' => $tag->id,
            ]);
        }
    }

    public function test_slug_is_auto_generated_on_create(): void
    {
        $tagName = 'Test Tag Name';

        Livewire::test(CreateTag::class)
            ->fillForm([
                'name' => $tagName,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Tag::class, [
            'name' => $tagName,
            'slug' => 'test-tag-name',
            'user_id' => $this->user->id,
        ]);
    }
}
