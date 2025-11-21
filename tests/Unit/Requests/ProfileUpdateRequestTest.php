<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ProfileUpdateRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_name_is_required(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'email' => 'test@example.com',
        ]);
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_name_must_be_string(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'name' => 12345,
            'email' => 'test@example.com',
        ]);
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_name_must_not_exceed_255_characters(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'name' => str_repeat('a', 256),
            'email' => 'test@example.com',
        ]);
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_email_is_required(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'name' => 'Test User',
        ]);
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_email_must_be_valid_email_format(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'name' => 'Test User',
            'email' => 'invalid-email',
        ]);
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_email_must_be_lowercase(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'name' => 'Test User',
            'email' => 'TEST@EXAMPLE.COM',
        ]);
        
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        // The lowercase rule requires the email to be lowercase, so it should fail
        $this->assertTrue($validator->fails());
    }

    public function test_email_must_not_exceed_255_characters(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'name' => 'Test User',
            'email' => str_repeat('a', 250) . '@example.com',
        ]);
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_valid_data_passes_validation(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $request = ProfileUpdateRequest::create('/profile', 'PATCH', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
        
        $request->setUserResolver(fn () => $user);
        
        $validator = Validator::make(
            $request->all(),
            $request->rules()
        );
        
        $this->assertFalse($validator->fails());
    }
}

