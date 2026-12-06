<?php

namespace Tests\Feature;

use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroTengahTest extends TestCase
{
    use RefreshDatabase;

    private function blokStrip(string $html): string
    {
        $mulai = strpos($html, 'data-strip-stats');
        $this->assertNotFalse($mulai, 'strip tidak ditemukan');
        $akhir = strpos($html, 'Gulir ke daftar pelatihan', $mulai);
        $this->assertNotFalse($akhir, 'penanda gulir tidak ditemukan');

        return substr($html, $mulai, $akhir - $mulai);
    }

    public function test_hero_rata_tengah_dan_badge_baru(): void
    {
        $html = $this->get('/')->getContent();

        preg_match('/<div[^>]*data-hero-section[^>]*>/', $html, $m);
        $this->assertNotEmpty($m, 'hero tidak ditemukan');
        $this->assertStringContainsString('text-center', $m[0]);
        $this->assertStringNotContainsString('text-left', $m[0]);

        $this->assertStringContainsString('Health Training Center • Yogyakarta', $html);
        $this->assertStringNotContainsString('Balai Pelatihan', $html);
        $this->assertStringNotContainsString('Kesehatan DIY', $html);
    }

    public function test_strip_tiga_metrik_memakai_tiga_kolom_dan_sel_seragam(): void
    {
        $html = $this->get('/')->getContent();
        $blok = $this->blokStrip($html);

        $this->assertStringContainsString('grid-cols-3', $blok);
        $this->assertStringContainsString('divide-x', $blok);
        $this->assertSame(3, preg_match_all('/data-count-to="(\d+)"/', $blok));
        $this->assertSame(3, substr_count($blok, 'text-center flex flex-col items-center'));
        $this->assertSame(3, substr_count($blok, 'text-xs text-white/70 h-4'));
        $this->assertSame(3, substr_count($blok, 'min-h-[2rem]'));
        // semua nol -> tiga keterangan "belum ada" dengan tinggi tetap
        $this->assertSame(3, substr_count($blok, 'belum ada'));
    }

    public function test_strip_empat_metrik_memakai_empat_kolom(): void
    {
        Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(10)->toDateString(),
            'kuota' => 5,
        ]);

        $html = $this->get('/')->getContent();
        $blok = $this->blokStrip($html);

        $this->assertStringContainsString('md:grid-cols-4', $blok);
        $this->assertStringNotContainsString('divide-x', $blok);
        $this->assertSame(4, preg_match_all('/data-count-to="(\d+)"/', $blok));
        $this->assertSame(4, substr_count($blok, 'text-xs text-white/70 h-4'));
    }

    public function test_penanda_gulir_menuju_section_yang_ada(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('href="#training-open"', $html);
        $this->assertStringContainsString('id="training-open"', $html);
        $this->assertSame(1, substr_count($html, 'aria-label="Gulir ke daftar pelatihan"'));
    }

    public function test_tombol_hero_penuh_di_mobile_dan_terpusat(): void
    {
        $html = $this->get('/')->getContent();

        preg_match('/<div class="flex flex-col sm:flex-row[^"]*"[^>]*data-reveal-delay="3">/', $html, $m);
        $this->assertNotEmpty($m, 'baris CTA tidak ditemukan');
        $this->assertStringContainsString('items-center justify-center', $m[0]);
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'w-full sm:w-auto text-center px-6 py-3'));
    }

    public function test_pengguna_login_tidak_melihat_strip_dan_penanda_gulir(): void
    {
        $user = User::factory()->create(['role' => 'peserta']);

        $html = $this->actingAs($user)->get('/')->getContent();

        $this->assertStringNotContainsString('data-strip-stats', $html);
        $this->assertStringNotContainsString('Gulir ke daftar pelatihan', $html);
    }
}
