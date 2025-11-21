<?php

namespace Tests\Unit\View;

use App\View\Components\AppLayout;
use Illuminate\View\View;
use Tests\TestCase;

class AppLayoutTest extends TestCase
{
    public function test_app_layout_component_can_be_instantiated(): void
    {
        $component = new AppLayout();
        
        $this->assertInstanceOf(AppLayout::class, $component);
    }

    public function test_app_layout_renders_correct_view(): void
    {
        $component = new AppLayout();
        $view = $component->render();
        
        $this->assertInstanceOf(View::class, $view);
        $this->assertEquals('layouts.app', $view->name());
    }

    public function test_app_layout_view_exists(): void
    {
        $component = new AppLayout();
        $view = $component->render();
        
        // Check that the view exists
        $this->assertTrue(view()->exists('layouts.app'));
    }
}

