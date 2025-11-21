<?php

namespace Tests\Unit\View;

use App\View\Components\GuestLayout;
use Illuminate\View\View;
use Tests\TestCase;

class GuestLayoutTest extends TestCase
{
    public function test_guest_layout_component_can_be_instantiated(): void
    {
        $component = new GuestLayout();
        
        $this->assertInstanceOf(GuestLayout::class, $component);
    }

    public function test_guest_layout_renders_correct_view(): void
    {
        $component = new GuestLayout();
        $view = $component->render();
        
        $this->assertInstanceOf(View::class, $view);
        $this->assertEquals('layouts.guest', $view->name());
    }

    public function test_guest_layout_view_exists(): void
    {
        $component = new GuestLayout();
        $view = $component->render();
        
        // Check that the view exists
        $this->assertTrue(view()->exists('layouts.guest'));
    }
}

