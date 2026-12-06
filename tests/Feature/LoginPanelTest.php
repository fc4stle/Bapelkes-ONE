<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_konten_panel_kiri_di_tengah_bukan_menempel_di_bawah(): void
    {
        foreach (['/login', '/register'] as $url) {
            $html = $this->get($url)->getContent();

            preg_match('/<div[^>]*data-brand="panel"[^>]*>/', $html, $panel);
            $this->assertNotEmpty($panel, "$url: panel kiri tidak ditemukan");
            $this->assertStringNotContainsString('justify-between', $panel[0], "$url: konten tidak boleh ditarik ke bawah");

            preg_match('/<div[^>]*data-panel-content[^>]*>/', $html, $isi);
            $this->assertNotEmpty($isi, "$url: blok konten panel tidak ditemukan");
            $this->assertStringContainsString('my-auto', $isi[0]);
        }
    }

    public function test_judul_panel_tetap_ada(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('Satu akun untuk semua layanan pelatihan.', $html);
        $this->assertStringContainsString('JOGJAKES Health Training Center', $html);
    }
}
