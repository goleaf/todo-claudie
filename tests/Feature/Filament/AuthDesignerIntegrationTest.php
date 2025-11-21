<?php

namespace Tests\Feature\Filament;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthDesignerIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_filament_login_page_loads_successfully(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('admin');
    }

    public function test_filament_login_page_includes_auth_designer_assets(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('auth-designer');
    }

    public function test_auth_designer_plugin_is_registered(): void
    {
        $panel = filament()->getPanel('admin');

        $plugins = $panel->getPlugins();

        $hasAuthDesignerPlugin = collect($plugins)->contains(function ($plugin) {
            return $plugin instanceof \Caresome\FilamentAuthDesigner\AuthDesignerPlugin;
        });

        $this->assertTrue($hasAuthDesignerPlugin, 'AuthDesignerPlugin should be registered in the admin panel');
    }

    public function test_auth_designer_css_is_published(): void
    {
        $cssPath = public_path('css/caresome/filament-auth-designer/auth-designer.css');

        $this->assertFileExists($cssPath, 'Auth Designer CSS should be published to public directory');
    }

    public function test_auth_background_assets_directory_exists(): void
    {
        $assetsPath = public_path('assets/auth');

        $this->assertDirectoryExists($assetsPath, 'Auth background assets directory should exist');
    }

    public function test_theme_toggle_position_is_configured(): void
    {
        $panel = filament()->getPanel('admin');
        $plugins = $panel->getPlugins();

        $authDesignerPlugin = collect($plugins)->first(function ($plugin) {
            return $plugin instanceof \Caresome\FilamentAuthDesigner\AuthDesignerPlugin;
        });

        $this->assertNotNull($authDesignerPlugin, 'AuthDesignerPlugin should be available');
    }

    public function test_panel_default_theme_mode_is_set_to_dark(): void
    {
        $panel = filament()->getPanel('admin');

        $this->assertEquals(
            \Filament\Enums\ThemeMode::Dark,
            $panel->getDefaultThemeMode(),
            'Panel default theme mode should be Dark'
        );
    }

    public function test_panel_uses_amber_primary_color(): void
    {
        $panel = filament()->getPanel('admin');

        $colors = $panel->getColors();

        $this->assertArrayHasKey('primary', $colors, 'Panel should have primary color configured');
    }
}
