<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_welcome_for_guests(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('welcome');
        $response->assertSee('Your Ultimate Note Taking');
    }

    public function test_home_page_shows_dashboard_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertViewIs('home');
    }

    public function test_home_page_loads_user_notes(): void
    {
        $user = User::factory()->create();
        $notes = Note::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertViewHas('notes');

        $viewNotes = $response->viewData('notes');
        $this->assertCount(3, $viewNotes);
    }

    public function test_home_page_loads_pinned_notes(): void
    {
        $user = User::factory()->create();
        $pinnedNote = Note::factory()->create([
            'user_id' => $user->id,
            'is_pinned' => true,
        ]);
        $regularNote = Note::factory()->create([
            'user_id' => $user->id,
            'is_pinned' => false,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertViewHas('pinnedNotes');

        $viewPinnedNotes = $response->viewData('pinnedNotes');
        $this->assertCount(1, $viewPinnedNotes);
        $this->assertTrue($viewPinnedNotes->first()->is_pinned);
    }

    public function test_home_page_loads_favorite_notes(): void
    {
        $user = User::factory()->create();
        $favoriteNote = Note::factory()->create([
            'user_id' => $user->id,
            'is_favorite' => true,
        ]);
        $regularNote = Note::factory()->create([
            'user_id' => $user->id,
            'is_favorite' => false,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertViewHas('favoriteNotes');

        $viewFavoriteNotes = $response->viewData('favoriteNotes');
        $this->assertCount(1, $viewFavoriteNotes);
        $this->assertTrue($viewFavoriteNotes->first()->is_favorite);
    }

    public function test_home_page_loads_categories_with_note_count(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertViewHas('categories');

        $viewCategories = $response->viewData('categories');
        $this->assertCount(1, $viewCategories);
        $this->assertEquals(3, $viewCategories->first()->notes_count);
    }

    public function test_home_page_loads_tags_with_note_count(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create(['user_id' => $user->id]);
        $note->tags()->attach($tag);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertViewHas('tags');

        $viewTags = $response->viewData('tags');
        $this->assertCount(1, $viewTags);
        $this->assertEquals(1, $viewTags->first()->notes_count);
    }

    public function test_home_page_loads_statistics(): void
    {
        $user = User::factory()->create();
        Note::factory()->count(5)->create(['user_id' => $user->id]);
        Note::factory()->count(2)->create([
            'user_id' => $user->id,
            'is_pinned' => true,
        ]);
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'is_favorite' => true,
        ]);
        Note::factory()->create([
            'user_id' => $user->id,
            'is_archived' => true,
        ]);
        Category::factory()->count(4)->create(['user_id' => $user->id]);
        Tag::factory()->count(6)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertViewHas('stats');

        $stats = $response->viewData('stats');
        $this->assertEquals(10, $stats['total_notes']); // 5 + 2 + 3 = 10 active notes (archived not counted)
        $this->assertEquals(2, $stats['pinned_notes']);
        $this->assertEquals(3, $stats['favorite_notes']);
        $this->assertEquals(1, $stats['archived_notes']);
        $this->assertEquals(4, $stats['total_categories']);
        $this->assertEquals(6, $stats['total_tags']);
    }

    public function test_home_page_only_shows_users_own_data(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $user1Note = Note::factory()->create(['user_id' => $user1->id]);
        $user2Note = Note::factory()->create(['user_id' => $user2->id]);

        $response = $this->actingAs($user1)->get('/');

        $response->assertOk();
        $viewNotes = $response->viewData('notes');

        $this->assertTrue($viewNotes->contains('id', $user1Note->id));
        $this->assertFalse($viewNotes->contains('id', $user2Note->id));
    }

    public function test_home_page_limits_notes_to_10(): void
    {
        $user = User::factory()->create();
        Note::factory()->count(15)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $viewNotes = $response->viewData('notes');
        $this->assertCount(10, $viewNotes);
    }

    public function test_home_page_eager_loads_relationships(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag = Tag::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        $note->tags()->attach($tag);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $viewNotes = $response->viewData('notes');

        $firstNote = $viewNotes->first();
        $this->assertTrue($firstNote->relationLoaded('category'));
        $this->assertTrue($firstNote->relationLoaded('tags'));
    }
}
