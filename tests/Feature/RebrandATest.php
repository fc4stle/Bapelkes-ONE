<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RebrandATest extends TestCase
{
    use RefreshDatabase;
    /**
     * Test login page menampilkan branding JOGJAKES
     */
    public function test_login_page_shows_jogjakes_branding(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('JOGJAKES');
        $response->assertSee('jogjakes-logo-putih.png');
        $response->assertSee('favicon-jogjakes.png');
        $response->assertDontSee('logo-bapelkes');
        $response->assertDontSee('gedung-saraswati');
    }

    /**
     * Test beranda menampilkan branding JOGJAKES
     */
    public function test_home_page_shows_jogjakes_branding(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('JOGJAKES');
        $response->assertSee('favicon-jogjakes.png');
        $response->assertDontSee('logo-bapelkes');
    }

    /**
     * Test CSS tokens diupdate ke warna JOGJAKES
     */
    public function test_app_css_has_jogjakes_colors(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        // Pastikan warna primer JOGJAKES ada
        $this->assertStringContainsString('--color-primary: #004858', $css);
        $this->assertStringContainsString('--color-primary-hover: #00323F', $css);
        $this->assertStringContainsString('--color-accent: #E88018', $css);
        $this->assertStringContainsString('--color-gold-soft: #F2A04A', $css);
        $this->assertStringContainsString('--color-teal: #007878', $css);

        // Pastikan warna hijau lama tidak ada
        $this->assertStringNotContainsString('#0F4C3A', $css);
        $this->assertStringNotContainsString('11, 40, 31', $css);
    }

    /**
     * Test layouts tidak menggunakan gedung-saraswati
     */
    public function test_layouts_do_not_use_old_background(): void
    {
        $appLayout = file_get_contents(resource_path('views/layouts/app.blade.php'));
        $guestLayout = file_get_contents(resource_path('views/layouts/guest.blade.php'));

        // Pastikan gedung-saraswati dihapus
        $this->assertStringNotContainsString('gedung-saraswati', $appLayout);
        $this->assertStringNotContainsString('gedung-saraswati', $guestLayout);

        // Pastikan warna hijau lama tidak ada di layouts
        $this->assertStringNotContainsString('0F4C3A', $appLayout);
        $this->assertStringNotContainsString('0F4C3A', $guestLayout);
    }

    /**
     * Test jogjakes images ada
     */
    public function test_jogjakes_images_exist(): void
    {
        $this->assertFileExists(public_path('images/jogjakes-emblem-putih.png'));
        $this->assertFileExists(public_path('images/jogjakes-logo-putih.png'));
        $this->assertFileExists(public_path('images/favicon-jogjakes.png'));
    }

    /**
     * Test old logo file dihapus
     */
    public function test_old_logo_removed(): void
    {
        $this->assertFileDoesNotExist(public_path('images/logo-bapelkes-putih.png'));
    }

    /**
     * Test config app name diupdate ke JOGJAKES (baca file langsung)
     */
    public function test_config_app_name_is_jogjakes(): void
    {
        $configPath = config_path('app.php');
        $configContent = file_get_contents($configPath);

        // Pastikan 'JOGJAKES' ada di config sebagai default
        $this->assertStringContainsString("'name' => env('APP_NAME', 'JOGJAKES')", $configContent);
    }

    /**
     * Test env.example memiliki APP_NAME JOGJAKES
     */
    public function test_env_example_has_jogjakes(): void
    {
        $envContent = file_get_contents(base_path('.env.example'));

        $this->assertStringContainsString('APP_NAME="JOGJAKES"', $envContent);
    }
}
