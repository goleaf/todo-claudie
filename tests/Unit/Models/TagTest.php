<?php

namespace Tests\Unit\Models;

use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagTest extends TestCase
{
    use RefreshDatabase;

    public function test_tag_has_fillable_attributes(): void
    {
        $tag = new Tag();
        
        $this->assertEquals(
            ['user_id', 'name', 'slug'],
            $tag->getFillable()
        );
    }

    public function test_tag_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create(['user_id' => $user->id]);
        
        $this->assertInstanceOf(User::class, $tag->user);
        $this->assertEquals($user->id, $tag->user->id);
    }

    public function test_tag_auto_generates_slug(): void
    {
        $user = User::factory()->create();
        
        $tag = Tag::create([
            'user_id' => $user->id,
            'name' => 'Important Task',
        ]);
        
        $this->assertEquals('important-task', $tag->slug);
    }

    public function test_tag_can_have_custom_slug(): void
    {
        $user = User::factory()->create();
        
        $tag = Tag::create([
            'user_id' => $user->id,
            'name' => 'Important Task',
            'slug' => 'custom-slug',
        ]);
        
        $this->assertEquals('custom-slug', $tag->slug);
    }

    public function test_tag_belongs_to_many_notes(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create(['user_id' => $user->id]);
        $category = \App\Models\Category::factory()->create(['user_id' => $user->id]);
        
        $notes = Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $tag->notes()->attach($notes->pluck('id'));
        
        $this->assertCount(3, $tag->notes);
        $this->assertInstanceOf(Note::class, $tag->notes->first());
    }

    public function test_tag_casts_timestamps(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create(['user_id' => $user->id]);
        
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $tag->created_at);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $tag->updated_at);
    }
}

