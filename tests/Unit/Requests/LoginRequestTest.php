<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class LoginRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('test-key');
    }

    public function test_authorize_returns_true(): void
    {
        $request = new LoginRequest();
        
        $this->assertTrue($request->authorize());
    }

    public function test_email_is_required(): void
    {
        $request = new LoginRequest();
        $validator = Validator::make(
            ['password' => 'password'],
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_email_must_be_string(): void
    {
        $request = new LoginRequest();
        $validator = Validator::make(
            ['email' => 12345, 'password' => 'password'],
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_email_must_be_valid_email_format(): void
    {
        $request = new LoginRequest();
        $validator = Validator::make(
            ['email' => 'invalid-email', 'password' => 'password'],
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_password_is_required(): void
    {
        $request = new LoginRequest();
        $validator = Validator::make(
            ['email' => 'test@example.com'],
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('password', $validator->errors()->toArray());
    }

    public function test_password_must_be_string(): void
    {
        $request = new LoginRequest();
        $validator = Validator::make(
            ['email' => 'test@example.com', 'password' => 12345],
            $request->rules()
        );
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('password', $validator->errors()->toArray());
    }

    public function test_valid_data_passes_validation(): void
    {
        $request = new LoginRequest();
        $validator = Validator::make(
            ['email' => 'test@example.com', 'password' => 'password'],
            $request->rules()
        );
        
        $this->assertFalse($validator->fails());
    }

    public function test_authenticate_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
        
        $request = LoginRequest::create('/login', 'POST', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        
        $request->authenticate();
        
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticate_with_invalid_credentials_throws_exception(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
        
        $request = LoginRequest::create('/login', 'POST', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);
        
        $this->expectException(ValidationException::class);
        
        $request->authenticate();
    }

    public function test_throttle_key_includes_email_and_ip(): void
    {
        $request = LoginRequest::create('/login', 'POST', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        
        $throttleKey = $request->throttleKey();
        
        $this->assertStringContainsString('test@example.com', $throttleKey);
        $this->assertStringContainsString($request->ip(), $throttleKey);
    }

    public function test_rate_limiting_after_multiple_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
        
        $request = LoginRequest::create('/login', 'POST', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);
        
        // Make 5 failed attempts
        for ($i = 0; $i < 5; $i++) {
            try {
                $request->authenticate();
            } catch (ValidationException $e) {
                // Expected to fail
            }
        }
        
        // 6th attempt should be rate limited
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Too many login attempts');
        
        $request->authenticate();
    }
}

