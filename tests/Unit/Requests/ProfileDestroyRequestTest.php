<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\ProfileDestroyRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ProfileDestroyRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorize_returns_true_when_user_is_authenticated(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $request = new ProfileDestroyRequest;

        $this->assertTrue($request->authorize());
    }

    public function test_authorize_returns_false_when_user_is_not_authenticated(): void
    {
        $request = new ProfileDestroyRequest;

        $this->assertFalse($request->authorize());
    }

    public function test_password_is_required(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $request = new ProfileDestroyRequest;
        $validator = Validator::make(
            [],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('password', $validator->errors()->toArray());
    }

    public function test_password_must_be_current_password(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('correct-password'),
        ]);
        $this->actingAs($user);

        $request = new ProfileDestroyRequest;
        $validator = Validator::make(
            ['password' => 'wrong-password'],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('password', $validator->errors()->toArray());
    }

    public function test_valid_current_password_passes_validation(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('correct-password'),
        ]);
        $this->actingAs($user);

        $request = new ProfileDestroyRequest;
        $validator = Validator::make(
            ['password' => 'correct-password'],
            $request->rules()
        );

        $this->assertFalse($validator->fails());
    }

    public function test_custom_error_message_for_required_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $request = new ProfileDestroyRequest;
        $messages = $request->messages();

        $this->assertEquals(
            'Password is required to delete your account.',
            $messages['password.required']
        );
    }

    public function test_custom_error_message_for_incorrect_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $request = new ProfileDestroyRequest;
        $messages = $request->messages();

        $this->assertEquals(
            'The provided password is incorrect.',
            $messages['password.current_password']
        );
    }

    public function test_validation_errors_are_stored_in_user_deletion_bag(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->delete('/profile', [
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrorsIn('userDeletion', 'password');
    }

    public function test_request_rules_include_required_and_current_password(): void
    {
        $request = new ProfileDestroyRequest;
        $rules = $request->rules();

        $this->assertArrayHasKey('password', $rules);
        $this->assertContains('required', $rules['password']);
        $this->assertContains('current_password', $rules['password']);
    }
}

