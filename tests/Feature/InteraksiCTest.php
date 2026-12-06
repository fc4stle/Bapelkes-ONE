<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tahap C2. Perilaku JS (parallax, sorotan langkah, ripple, progress) sudah diuji
 * di browser sungguhan lewat Playwright saat dikembangkan; tes ini menjaga agar
 * kontrak antara markup, CSS, dan JS tidak putus.
 */
class InteraksiCTest extends TestCase
{
    use RefreshDatabase;

    private function css(): string
    {
        return file_get_contents(resource_path('css/app.css'));
    }

    private function js(): string
    {
        return file_get_contents(resource_path('js/interaksi.js'));
    }

    public function test_reveal_lebih_halus(): void
    {
        $this->assertMatchesRegularExpression(
            '/\.reveal-ready \[data-reveal\]\s*\{[^}]*translateY\(28px\)[^}]*700ms/s',
            $this->css()
        );
    }

    public function test_gulir_halus_hanya_untuk_pengguna_tanpa_reduced_motion(): void
    {
        $this->assertMatchesRegularExpression(
            '/@media \(prefers-reduced-motion: no-preference\)\s*\{\s*html\s*\{\s*scroll-behavior:\s*smooth/s',
            $this->css()
        );
    }

    public function test_css_parallax_memakai_variabel_dari_js(): void
    {
        $css = $this->css();

        $this->assertMatchesRegularExpression(
            '/\[data-brand="band"\]\.brand-bg::before\s*\{[^}]*translate3d\(0,\s*var\(--parallax,\s*0px\),\s*0\)/s',
            $css
        );
        $this->assertMatchesRegularExpression(
            '/\[data-brand="band"\]\s*\{[^}]*overflow:\s*clip/s',
            $css
        );
        $this->assertStringContainsString('var(--hero-shift, 0px)', $css);
        // JS memang mengisi kedua variabel itu
        $this->assertStringContainsString("'--parallax'", $this->js());
        $this->assertStringContainsString("'--hero-shift'", $this->js());
    }

    public function test_js_parallax_langkah_dan_ripple_dijaga_reduced_motion(): void
    {
        $js = $this->js();

        $this->assertStringContainsString("matchMedia('(prefers-reduced-motion: reduce)')", $js);
        $this->assertMatchesRegularExpression('/parallaxOn\s*=\s*!reduceMotion\s*&&/', $js);
        $this->assertMatchesRegularExpression("/steps\.length\s*&&[^;]*!reduceMotion/", $js);
        $this->assertMatchesRegularExpression('/if \(!reduceMotion\)\s*\{\s*document\.addEventListener\(\'pointerdown\'/', $js);
        // parallax hanya di layar >= 768px
        $this->assertStringContainsString('(min-width: 768px)', $js);
    }

    public function test_css_sorotan_langkah_hanya_aktif_jika_js_menandai(): void
    {
        $css = $this->css();

        $this->assertStringContainsString('.steps-live [data-step].is-active', $css);
        $this->assertMatchesRegularExpression('/\.steps-live \[data-step\]\s*\{[^}]*opacity:\s*0\.55/s', $css);
        $this->assertStringContainsString("classList.add('steps-live')", $this->js());
    }

    public function test_css_ripple_dan_progress_ada_dan_cocok_dengan_js(): void
    {
        $css = $this->css();
        $js = $this->js();

        $this->assertStringContainsString('.ripple-effect', $css);
        $this->assertStringContainsString('@keyframes ripple-grow', $css);
        $this->assertStringContainsString("dot.className = 'ripple-effect'", $js);
        $this->assertStringContainsString('#scroll-progress', $css);
        $this->assertStringContainsString("bar.id = 'scroll-progress'", $js);
        $this->assertMatchesRegularExpression('/#scroll-progress\s*\{[^}]*pointer-events:\s*none/s', $css);
    }

    public function test_app_js_memuat_interaksi_dan_membersihkan_jeda_reveal(): void
    {
        $app = file_get_contents(resource_path('js/app.js'));

        $this->assertStringContainsString("import './interaksi';", $app);
        $this->assertStringContainsString("classList.add('reveal-done')", $app);
        $this->assertStringContainsString("style.transitionDelay = ''", $app);
        $this->assertStringContainsString('.reveal-ready [data-reveal].reveal-done', $this->css());
    }

    public function test_beranda_tamu_memuat_langkah_dan_tombol_ripple(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertSame(3, preg_match_all('/data-step="\d"/', $html), 'harus ada 3 langkah mendaftar');
        $this->assertGreaterThanOrEqual(1, substr_count($html, 'data-ripple'));
    }

    public function test_kartu_segera_dimulai_ikut_reveal_bertahap(): void
    {
        $blade = file_get_contents(resource_path('views/beranda.blade.php'));

        $this->assertMatchesRegularExpression(
            '/foreach \(\$segaraDimulai as \$pelatihan\)\s*<div data-reveal data-reveal-delay="\{\{ \$loop->index \}\}"/',
            $blade
        );
    }
}
