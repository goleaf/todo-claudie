<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_fillable_attributes(): void
    {
        $user = new User();
        
        $this->assertEquals(
            ['name', 'email', 'password'],
            $user->getFillable()
        );
    }

    public function test_user_hides_sensitive_attributes(): void
    {
        $user = User::factory()->create();
        
        $array = $user->toArray();
        
        $this->assertArrayNotHasKey('password', $array);
        $this->assertArrayNotHasKey('remember_token', $array);
    }

    public function test_user_casts_email_verified_at_to_datetime(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $user->email_verified_at);
    }

    public function test_user_hashes_password(): void
    {
        $user = User::factory()->create([
            'password' => 'plain-password',
        ]);
        
        $this->assertNotEquals('plain-password', $user->password);
        $this->assertTrue(\Hash::check('plain-password', $user->password));
    }

    public function test_user_has_many_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        
        Note::factory()->count(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
        
        $this->assertCount(3, $user->notes);
        $this->assertInstanceOf(Note::class, $user->notes->first());
    }

    public function test_user_has_many_categories(): void
    {
        $user = User::factory()->create();
        
        Category::factory()->count(3)->create([
            'user_id' => $user->id,
        ]);
        
        $this->assertCount(3, $user->categories);
        $this->assertInstanceOf(Category::class, $user->categories->first());
    }

    public function test_user_has_many_tags(): void
    {
        $user = User::factory()->create();
        
        Tag::factory()->count(3)->create([
            'user_id' => $user->id,
        ]);
        
        $this->assertCount(3, $user->tags);
        $this->assertInstanceOf(Tag::class, $user->tags->first());
    }

    public function test_user_can_be_created_with_factory(): void
    {
        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
        
        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
    }
}

