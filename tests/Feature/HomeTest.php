<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_welcome_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Laravel');
    }

    public function test_authenticated_user_can_view_home_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_home_page_displays_user_statistics(): void
    {
        $user = User::factory()->create();
        
        // Create test data
        Note::factory()->count(5)->create(['user_id' => $user->id]);
        Category::factory()->count(3)->create(['user_id' => $user->id]);
        Tag::factory()->count(4)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Total Notes');
        $response->assertSee('5');
        $response->assertSee('Categories');
        $response->assertSee('3');
        $response->assertSee('Tags');
        $response->assertSee('4');
    }

    public function test_home_page_displays_recent_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Test Note Title',
            'content' => 'Test note content here',
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Test Note Title');
        $response->assertSee('Recent Notes');
    }

    public function test_home_page_displays_pinned_notes(): void
    {
        $user = User::factory()->create();
        
        $pinnedNote = Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Pinned Note',
            'is_pinned' => true,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pinned Notes');
        $response->assertSee('Pinned Note');
    }

    public function test_home_page_displays_categories_with_count(): void
    {
        $user = User::factory()->create();
        
        $category = Category::factory()->create([
            'user_id' => $user->id,
            'name' => 'Work',
            'icon' => '💼',
        ]);
        
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Work');
        $response->assertSee('💼');
    }

    public function test_home_page_displays_tags_with_count(): void
    {
        $user = User::factory()->create();
        
        $tag = Tag::factory()->create([
            'user_id' => $user->id,
            'name' => 'important',
        ]);
        
        $note = Note::factory()->create(['user_id' => $user->id]);
        $note->tags()->attach($tag);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('#important');
    }

    public function test_home_page_displays_favorite_notes(): void
    {
        $user = User::factory()->create();
        
        $favoriteNote = Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Favorite Note',
            'is_favorite' => true,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Favorites');
        $response->assertSee('Favorite Note');
    }

    public function test_home_page_shows_empty_state_when_no_notes(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('No notes');
    }

    public function test_user_only_sees_their_own_data(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        // Create data for user 2
        $note2 = Note::factory()->create([
            'user_id' => $user2->id,
            'title' => 'User 2 Note',
        ]);
        
        // Create data for user 1
        $note1 = Note::factory()->create([
            'user_id' => $user1->id,
            'title' => 'User 1 Note',
        ]);

        $response = $this->actingAs($user1)->get('/');

        $response->assertStatus(200);
        $response->assertSee('User 1 Note');
        $response->assertDontSee('User 2 Note');
    }
}
