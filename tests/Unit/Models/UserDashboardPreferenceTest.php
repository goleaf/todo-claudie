<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\UserDashboardPreference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDashboardPreferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_dashboard_preference_has_fillable_attributes(): void
    {
        $preference = new UserDashboardPreference();
        
        $this->assertEquals(
            ['user_id', 'widget_order', 'hidden_widgets', 'widget_settings'],
            $preference->getFillable()
        );
    }

    public function test_user_dashboard_preference_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $preference = UserDashboardPreference::create([
            'user_id' => $user->id,
            'widget_order' => ['widget1', 'widget2'],
            'hidden_widgets' => [],
            'widget_settings' => [],
        ]);
        
        $this->assertInstanceOf(User::class, $preference->user);
        $this->assertEquals($user->id, $preference->user->id);
    }

    public function test_user_dashboard_preference_casts_arrays(): void
    {
        $user = User::factory()->create();
        $preference = UserDashboardPreference::create([
            'user_id' => $user->id,
            'widget_order' => ['widget1', 'widget2', 'widget3'],
            'hidden_widgets' => ['widget4'],
            'widget_settings' => ['widget1' => ['color' => 'blue']],
        ]);
        
        $this->assertIsArray($preference->widget_order);
        $this->assertIsArray($preference->hidden_widgets);
        $this->assertIsArray($preference->widget_settings);
        
        $this->assertCount(3, $preference->widget_order);
        $this->assertCount(1, $preference->hidden_widgets);
        $this->assertEquals('blue', $preference->widget_settings['widget1']['color']);
    }

    public function test_user_dashboard_preference_can_be_created(): void
    {
        $user = User::factory()->create();
        
        $preference = UserDashboardPreference::create([
            'user_id' => $user->id,
            'widget_order' => ['stats', 'chart', 'recent'],
            'hidden_widgets' => ['archived'],
            'widget_settings' => ['stats' => ['count' => 10]],
        ]);
        
        $this->assertDatabaseHas('user_dashboard_preferences', [
            'user_id' => $user->id,
        ]);
        
        $this->assertEquals(['stats', 'chart', 'recent'], $preference->widget_order);
        $this->assertEquals(['archived'], $preference->hidden_widgets);
    }

    public function test_user_dashboard_preference_updates_correctly(): void
    {
        $user = User::factory()->create();
        $preference = UserDashboardPreference::create([
            'user_id' => $user->id,
            'widget_order' => ['widget1'],
            'hidden_widgets' => [],
            'widget_settings' => [],
        ]);
        
        $preference->update([
            'widget_order' => ['widget2', 'widget3'],
            'hidden_widgets' => ['widget1'],
        ]);
        
        $this->assertEquals(['widget2', 'widget3'], $preference->fresh()->widget_order);
        $this->assertEquals(['widget1'], $preference->fresh()->hidden_widgets);
    }
}

