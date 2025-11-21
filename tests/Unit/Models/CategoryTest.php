<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_has_fillable_attributes(): void
    {
        $category = new Category();
        
        $this->assertEquals(
            ['user_id', 'name', 'color', 'icon', 'description'],
            $category->getFillable()
        );
    }

    public function test_category_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        $this->assertInstanceOf(User::class, $category->user);
        $this->assertEquals($user->id, $category->user->id);
    }

    public function test_category_has_many_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $this->assertCount(3, $category->notes);
        $this->assertInstanceOf(Note::class, $category->notes->first());
    }

    public function test_category_can_count_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->count(5)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $this->assertEquals(5, $category->notesCount());
    }

    public function test_category_can_be_created(): void
    {
        $user = User::factory()->create();
        
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Work',
            'color' => '#FF0000',
            'icon' => 'briefcase',
            'description' => 'Work related notes',
        ]);
        
        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Work',
            'color' => '#FF0000',
            'icon' => 'briefcase',
        ]);
    }

    public function test_category_casts_timestamps(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $category->created_at);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $category->updated_at);
    }
}

