<?php

namespace Tests\Feature\Controllers;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_welcome_page(): void
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertViewIs('welcome');
    }

    public function test_authenticated_user_sees_home_page(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $response->assertViewIs('home');
    }

    public function test_home_page_displays_user_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $response->assertViewHas('notes');
        $this->assertCount(3, $response->viewData('notes'));
    }

    public function test_home_page_displays_pinned_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => true,
            'is_archived' => false,
        ]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => false,
            'is_archived' => false,
        ]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $response->assertViewHas('pinnedNotes');
        $this->assertCount(1, $response->viewData('pinnedNotes'));
    }

    public function test_home_page_displays_favorite_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_favorite' => true,
            'is_archived' => false,
        ]);
        
        Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_favorite' => false,
            'is_archived' => false,
        ]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $response->assertViewHas('favoriteNotes');
        $this->assertCount(1, $response->viewData('favoriteNotes'));
    }

    public function test_home_page_displays_categories(): void
    {
        $user = User::factory()->create();
        
        Category::factory()->count(3)->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $response->assertViewHas('categories');
        $this->assertCount(3, $response->viewData('categories'));
    }

    public function test_home_page_displays_tags(): void
    {
        $user = User::factory()->create();
        
        Tag::factory()->count(3)->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $response->assertViewHas('tags');
        $this->assertCount(3, $response->viewData('tags'));
    }

    public function test_home_page_displays_statistics(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->count(5)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        
        Note::factory()->count(2)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_pinned' => true,
            'is_archived' => false,
        ]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $response->assertViewHas('stats');
        
        $stats = $response->viewData('stats');
        $this->assertEquals(7, $stats['total_notes']);
        $this->assertEquals(2, $stats['pinned_notes']);
    }

    public function test_home_page_only_shows_active_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        
        Note::factory()->count(2)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => true,
        ]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $this->assertCount(3, $response->viewData('notes'));
    }

    public function test_home_page_limits_notes_to_ten(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->count(15)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $this->assertCount(10, $response->viewData('notes'));
    }

    public function test_home_page_eager_loads_relationships(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $tag = Tag::factory()->create(['user_id' => $user->id]);
        
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'is_archived' => false,
        ]);
        
        $note->tags()->attach($tag);
        
        $response = $this->actingAs($user)->get('/');
        
        $response->assertStatus(200);
        $notes = $response->viewData('notes');
        
        $this->assertTrue($notes->first()->relationLoaded('category'));
        $this->assertTrue($notes->first()->relationLoaded('tags'));
    }
}

