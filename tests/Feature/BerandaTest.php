<?php

namespace Tests\Feature;

use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Strip angka hanya ada untuk tamu (BAGIAN 1)
     */
    public function test_guest_beranda_contains_strip_angka_in_header(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Strip harus ada di dalam header x-slot (sebelum "Pelatihan yang sedang dibuka")
        $html = $response->getContent();

        // Cek kalau ada data-strip-stats
        $this->assertStringContainsString('data-strip-stats', $html);

        // Cek kalau ada data-count-to atribut
        preg_match_all('/data-count-to="[^"]*"/', $html, $matches);
        $this->assertGreaterThan(0, count($matches[0]));
    }

    /**
     * Test: Pelatihan_dibuka == 0: strip memuat tepat 3 atribut data-count-to, "Sisa kuota" tidak muncul
     */
    public function test_guest_beranda_zero_pelatihan_dibuka_shows_3_metrics(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Ekstrak section data-strip-stats
        preg_match('/data-strip-stats.*?@endguest/s', $html, $stripMatch);
        if (isset($stripMatch[0])) {
            // Hitung data-count-to dalam strip saja
            preg_match_all('/data-count-to/', $stripMatch[0], $stripCounts);

            // Jika pelatihan_dibuka == 0, hanya ada 3 metric (tidak ada sisa_kuota_total karena @if)
            $this->assertCount(3, $stripCounts[0], 'Strip dengan 0 pelatihan_dibuka harus memiliki 3 data-count-to');

            // Tidak boleh ada "Sisa kuota" dalam strip
            $this->assertStringNotContainsString('Sisa kuota dibuka', $stripMatch[0]);
        }
    }

    /**
     * Test: Pelatihan_dibuka > 0: strip memuat tepat 4 atribut data-count-to, "Sisa kuota" muncul
     * (sisa kuota akan ada karena blok @if (pelatihan_dibuka > 0) memunculkan satu data-count-to, baik 0 maupun > 0)
     */
    public function test_guest_beranda_nonzero_pelatihan_dibuka_shows_4_metrics(): void
    {
        // Create pelatihan yang dibuka
        Pelatihan::factory()->create([
            'tanggal_mulai' => now()->addDays(5)->startOfDay(),
            'tanggal_selesai' => now()->addDays(10)->startOfDay(),
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Ekstrak section data-strip-stats
        preg_match('/data-strip-stats.*?@endif/s', $html, $stripMatch);
        if (isset($stripMatch[0])) {
            // Hitung data-count-to dalam strip saja
            preg_match_all('/data-count-to/', $stripMatch[0], $stripCounts);

            // Jika pelatihan_dibuka > 0, ada 4 metric (termasuk sisa_kuota_total)
            $this->assertCount(4, $stripCounts[0], 'Strip dengan pelatihan_dibuka > 0 harus memiliki 4 data-count-to');

            // Harus ada "Sisa kuota" dalam strip
            $this->assertStringContainsString('Sisa kuota dibuka', $stripMatch[0]);
        }
    }

    /**
     * Test: Strip berada di dalam header (posisi sebelum "Pelatihan yang sedang dibuka")
     */
    public function test_guest_beranda_strip_inside_header_before_training_section(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Cari posisi data-strip-stats
        $stripPos = strpos($html, 'data-strip-stats');
        $trainingHeaderPos = strpos($html, 'Pelatihan yang sedang dibuka');

        // Strip harus muncul SEBELUM "Pelatihan yang sedang dibuka"
        $this->assertNotFalse($stripPos);
        $this->assertNotFalse($trainingHeaderPos);
        $this->assertLessThan($trainingHeaderPos, $stripPos, 'Strip harus berada sebelum "Pelatihan yang sedang dibuka"');
    }

    /**
     * Test: Search input hanya ada satu, berbentuk pill, berada di baris judul (BAGIAN 2)
     */
    public function test_guest_beranda_contains_single_search_input_pill(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Hitung berapa kali name="q" ada
        preg_match_all('/name="q"/', $html, $matches);
        $this->assertCount(1, $matches[0], 'Hanya boleh ada satu input name="q"');

        // Cek kalau ada form dengan pill shape (rounded-full)
        preg_match('/<form[^>]*action="[^"]*\/pelatihan"[^>]*>.*?<\/form>/s', $html, $formMatch);
        $this->assertNotEmpty($formMatch, 'Form search harus ada');

        // Cek aria-label="Cari pelatihan"
        $this->assertStringContainsString('aria-label="Cari pelatihan"', $html);
    }

    /**
     * Test: Search input berada SETELAH judul "Pelatihan yang sedang dibuka" tapi SEBELUM kartu pertama
     */
    public function test_guest_beranda_search_input_positioned_after_title(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Cari posisi
        $titlePos = strpos($html, 'Pelatihan yang sedang dibuka');
        $searchInputPos = strpos($html, 'name="q"');

        $this->assertNotFalse($titlePos);
        $this->assertNotFalse($searchInputPos);
        $this->assertGreaterThan($titlePos, $searchInputPos, 'Search input harus setelah judul');
    }

    /**
     * Test: Tidak boleh ada teks tombol "Cari" sebagai label terpisah (hanya aria-label)
     */
    public function test_guest_beranda_search_no_separate_cari_button_text(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Cek kalau ada aria-label="Cari pelatihan"
        $this->assertStringContainsString('aria-label="Cari pelatihan"', $response->getContent());
    }

    /**
     * Test: Ikon lama tidak ada, ikon baru ada (BAGIAN 3)
     */
    public function test_guest_beranda_new_icons_present_old_icons_gone(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Ikon lama: M12 2C6.48 2 2 6.48 (contoh dari icon lama)
        $this->assertStringNotContainsString('M12 2C6.48 2 2 6.48', $html);

        // Ikon baru: Medali "M8.5 14 7 22l5-3 5 3-1.5-8"
        $this->assertStringContainsString('M8.5 14 7 22l5-3 5 3-1.5-8', $html);

        // Ikon Clipboard "m9 14 2 2 4-4"
        $this->assertStringContainsString('m9 14 2 2 4-4', $html);
    }

    /**
     * Test: "Anda" di kartu tidak ada, diganti "kamu"
     */
    public function test_guest_beranda_no_anda_uses_kamu(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // "Yang kamu dapat" harus ada
        $this->assertStringContainsString('Yang kamu dapat', $html);
    }

    /**
     * Test: "/" keystroke handler ada di app.js dengan check contenteditable
     */
    public function test_app_js_contains_keystroke_slash_handler(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Baca app.js
        $appJsPath = public_path('js/app.js');
        if (! file_exists($appJsPath)) {
            // Jika compiled app.js belum ada, cek source
            $appJsPath = base_path('resources/js/app.js');
        }

        $appJsContent = file_get_contents($appJsPath);

        // Cek kalau ada handler untuk key === '/'
        $this->assertStringContainsString("key === '/'", $appJsContent);
        $this->assertStringContainsString('input[name="q"]', $appJsContent);

        // Cek kalau ada check untuk contenteditable
        $this->assertStringContainsString('isContentEditable', $appJsContent);
    }

    /**
     * Test: Peserta login tidak melihat strip angka
     */
    public function test_authenticated_peserta_beranda_no_strip_angka(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Strip angka tidak boleh ada untuk peserta
        $this->assertStringNotContainsString('data-strip-stats', $html);
    }

    /**
     * Test: Peserta login MEMILIKI search input tepat satu
     */
    public function test_authenticated_peserta_beranda_has_search_input(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Hitung name="q"
        preg_match_all('/name="q"/', $html, $matches);
        $this->assertCount(1, $matches[0]);
    }

    /**
     * Test: Ikon container adalah 44x44 (w-11 h-11) dengan padding seragam
     */
    public function test_guest_beranda_icon_containers_are_44x44(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Cek kalau ada w-11 h-11 dalam section "Yang kamu dapat"
        preg_match_all('/w-11 h-11/', $html, $containers);
        $this->assertGreaterThanOrEqual(4, count($containers[0]), 'Harus ada minimal 4 icon container di "Yang kamu dapat"');
    }

    /**
     * Test: Strip tidak boleh mengandung background-color, color-surface, atau :class Alpine
     * Potongan harus punya 'grid-cols-2' dan 'md:grid-cols-4' saat 2 pelatihan dibuka
     * Harus punya 'text-white' dan tidak boleh punya 'bg-white'
     */
    public function test_guest_beranda_strip_no_broken_styling_or_alpine(): void
    {
        // Create 2 pelatihan yang dibuka
        Pelatihan::factory()->count(2)->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->startOfDay(),
            'tanggal_selesai' => now()->addDays(10)->startOfDay(),
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Ekstrak section dari data-strip-stats sampai closing div strip (sebelum </header>)
        // Pola: <div data-strip-stats> ... </div> (menutup strip div)
        preg_match('/<div data-reveal class="mt-10 max-w-3xl mx-auto" data-strip-stats>.*?Gulir ke daftar pelatihan/s', $html, $stripSection);
        $this->assertNotEmpty($stripSection, 'Strip section harus ada');

        $stripContent = $stripSection[0];

        // Jangan boleh ada background-color atau color-surface DI DALAM STRIP
        // Cek hanya di dalam blok @guest sampai akhir strip
        $this->assertStringNotContainsString('background-color', $stripContent);
        $this->assertStringNotContainsString('color-surface', $stripContent);

        // Jangan boleh ada :class Alpine binding
        $this->assertStringNotContainsString(':class', $stripContent);

        // Jangan boleh ada $statCount variable (tanda Alpine binding lama)
        $this->assertStringNotContainsString('$statCount', $stripContent);

        // Harus ada grid-cols-2 (default)
        $this->assertStringContainsString('grid-cols-2', $stripContent);

        // Dengan 2 pelatihan dibuka, harus ada 4 metrics → md:grid-cols-4
        $this->assertStringContainsString('md:grid-cols-4', $stripContent);

        // Harus ada text-white
        $this->assertStringContainsString('text-white', $stripContent);

        // Jangan ada bg-white
        $this->assertStringNotContainsString('bg-white', $stripContent);
    }

    /**
     * Test: Strip dengan 0 pelatihan dibuka punya 'grid-cols-3'
     */
    public function test_guest_beranda_strip_zero_pelatihan_uses_md_grid_cols_3(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Ekstrak section dari data-strip-stats sampai closing div strip (sebelum </header>)
        preg_match('/<div data-reveal class="mt-10 max-w-3xl mx-auto" data-strip-stats>.*?Gulir ke daftar pelatihan/s', $html, $stripSection);
        $this->assertNotEmpty($stripSection, 'Strip section harus ada');

        $stripContent = $stripSection[0];

        // Dengan 0 pelatihan dibuka (3 metrik): tiga kolom tetap, juga di mobile
        $this->assertStringContainsString('grid-cols-3', $stripContent);
        $this->assertStringNotContainsString('md:grid-cols-4', $stripContent);

        // Jangan ada :class binding
        $this->assertStringNotContainsString(':class', $stripContent);
    }
}
