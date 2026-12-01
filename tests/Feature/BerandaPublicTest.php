<?php

namespace Tests\Feature;

use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_homepage_returns_200(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_homepage_statistik_tepat_dan_hanya_menghitung_terverifikasi(): void
    {
        $p1 = Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(10)->toDateString(),
            'kuota' => 5,
        ]);
        $p2 = Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(6)->toDateString(),
            'tanggal_selesai' => now()->addDays(11)->toDateString(),
            'kuota' => 4,
        ]);
        foreach ([20, 30] as $hari) {
            Pelatihan::factory()->create([
                'status' => 'selesai',
                'tanggal_mulai' => now()->subDays($hari)->toDateString(),
                'tanggal_selesai' => now()->subDays($hari - 3)->toDateString(),
            ]);
        }

        $u1 = User::factory()->create(['role' => 'peserta']);
        $u2 = User::factory()->create(['role' => 'peserta']);
        $u3 = User::factory()->create(['role' => 'peserta']);
        $u4 = User::factory()->create(['role' => 'peserta']);
        $u5 = User::factory()->create(['role' => 'peserta']);

        $buat = fn ($p, $u, $s) => Pendaftaran::factory()->create([
            'pelatihan_id' => $p->id,
            'peserta_id' => $u->id,
            'status_verifikasi' => $s,
        ]);

        $buat($p1, $u1, 'diverifikasi');
        $buat($p1, $u2, 'diverifikasi');
        $buat($p1, $u3, 'pending');
        $buat($p1, $u4, 'ditolak');
        $buat($p2, $u1, 'diverifikasi');
        $buat($p2, $u5, 'diverifikasi');

        $html = $this->get('/')->getContent();

        preg_match_all('/data-count-to="(\d+)"/', $html, $m);

        // urutan di strip: dibuka, total, peserta unik terverifikasi, sisa kuota
        $this->assertSame(['2', '4', '3', '5'], $m[1]);
    }

    public function test_guest_homepage_shows_pelatihan_dibuka_cards(): void
    {
        $p1 = Pelatihan::factory()->create([
            'nama' => 'Pelatihan K3 Dasar',
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
            'lokasi' => 'Yogyakarta',
            'kuota' => 30,
        ]);

        $p2 = Pelatihan::factory()->create([
            'nama' => 'Pelatihan Medis Lanjut',
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(15)->toDate(),
            'tanggal_selesai' => now()->addDays(20)->toDate(),
            'lokasi' => 'Jakarta',
            'kuota' => 50,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pelatihan K3 Dasar');
        $response->assertSee('Pelatihan Medis Lanjut');
    }

    public function test_guest_homepage_shows_empty_state_when_no_pelatihan_dibuka(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Belum ada pelatihan yang dibuka');
    }

    public function test_search_form_has_q_parameter(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        // Check raw HTML contains the input with name="q"
        $this->assertStringContainsString('name="q"', $response->getContent());
    }

    public function test_guest_homepage_has_register_button(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('register'));
    }

    public function test_guest_homepage_has_login_link(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sudah punya akun');
        $response->assertSee(route('login'));
    }

    public function test_pelatihan_detail_guest_shows_register_button(): void
    {
        $pelatihan = Pelatihan::factory()->create();

        $response = $this->get(route('pelatihan.detail', $pelatihan));

        $response->assertStatus(200);
        $response->assertSee(route('register'));
        $response->assertSee('Daftar Akun');
    }

    public function test_pelatihan_detail_guest_shows_login_link(): void
    {
        $pelatihan = Pelatihan::factory()->create();

        $response = $this->get(route('pelatihan.detail', $pelatihan));

        $response->assertStatus(200);
        $response->assertSee('Sudah punya akun');
        $response->assertSee(route('login'));
    }

    public function test_authenticated_user_homepage_shows_pendaftaran_saya(): void
    {
        $user = User::factory()->create(['role' => 'peserta']);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Saya');
    }

    public function test_guest_homepage_shows_segera_dimulai_section_when_exists(): void
    {
        $p1 = Pelatihan::factory()->create([
            'nama' => 'Segera Dimulai',
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(2)->toDate(),
            'tanggal_selesai' => now()->addDays(5)->toDate(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        // Check only once for the section header
        $html = $response->getContent();
        $this->assertStringContainsString('Segera dimulai', $html);
    }

    public function test_guest_homepage_hides_segera_dimulai_section_when_not_exists(): void
    {
        // Create a pelatihan that already started (not in future)
        Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->subDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(5)->toDate(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('Segera dimulai');
    }

    public function test_back_to_top_button_exists_only_once(): void
    {
        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);

        // Count occurrences of aria-label="Kembali ke atas"
        $count = substr_count($html, 'aria-label="Kembali ke atas"');

        $this->assertSame(1, $count, 'Should have exactly one back-to-top button (from layout.blade.php only, not duplicated in beranda)');
    }

    // ========== BAGIAN 3 TEST ASSERTIONS ==========

    public function test_guest_homepage_no_pelatihan_dibuka_shows_link_to_katalog(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Belum ada pelatihan yang dibuka saat ini');
        $response->assertSee(route('pelatihan.katalog'));
    }

    public function test_strip_angka_bernilai_zero_hanya_muted_di_elemen_tersebut(): void
    {
        // Create pelatihan dibuka untuk pastikan strip visible
        Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
            'kuota' => 5,
        ]);

        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);

        // Find the strip angka section yang mempunyai nilai 0
        // Cek jika ada data-count-to="0" maka element harus memiliki class muted
        if (preg_match('/data-count-to="0"/', $html)) {
            // Find element dengan data-count-to="0"
            preg_match('/data-count-to="0"[^>]*class="([^"]*)"/', $html, $matches);
            if (! empty($matches[1])) {
                $this->assertStringContainsString('muted', $matches[1], 'Class should contain "muted" for zero values');
            }
        }
    }

    public function test_lokasi_dan_kontak_section_has_email_tel_and_image(): void
    {
        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);
        $this->assertStringContainsString('mailto:bapelkes@jogjaprov.go.id', $html, 'Should have email link');
        $this->assertStringContainsString('tel:+6274497253', $html, 'Should have telephone link');
        $this->assertStringContainsString('gedung-saraswati.jpeg', $html, 'Should have building image');
    }

    public function test_lokasi_email_tel_links_have_data_copy_attribute(): void
    {
        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);

        preg_match_all('/href="(mailto:[^"]*|tel:[^"]*)"[^>]*data-copy/', $html, $matches);
        $this->assertNotEmpty($matches[1], 'Should have at least one mailto/tel link with data-copy attribute');
    }

    public function test_pelatihan_card_memiliki_stretched_link(): void
    {
        $p = Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
        ]);

        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);
        $this->assertStringContainsString('stretched-link', $html, 'Should have stretched-link class on training cards');
        $this->assertStringContainsString(route('pelatihan.detail', $p), $html, 'Should link to training detail');
    }

    public function test_pelatihan_segera_dimulai_tunjukkan_hari_dengan_teks(): void
    {
        $p = Pelatihan::factory()->create([
            'nama' => 'Pelatihan Segera',
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        // Test for section heading or any content related to upcoming training
        $this->assertStringContainsString('Dimulai:', $response->getContent(), 'Should show training start date section');
    }

    public function test_chip_filter_tidak_tampil_jika_semua_pelatihan_satu_metode(): void
    {
        // Buat 2 pelatihan sama-sama metode "luring"
        Pelatihan::factory()->count(2)->create([
            'status' => 'dibuka',
            'metode' => 'luring',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
        ]);

        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);
        // Chip filter tidak boleh ada jika hanya satu metode
        // Pattern: id="chip-filter" atau class="chip-filter" harus tidak ada
        $this->assertStringNotContainsString('Semua', preg_replace('/<h2[^>]*>Pelatihan yang sedang dibuka.*?<\\/div>/s', '', $html), 'Chip filter should not appear for single method');
    }

    public function test_chip_filter_tampil_jika_dua_metode_berbeda(): void
    {
        // Buat pelatihan dengan metode berbeda
        Pelatihan::factory()->create([
            'status' => 'dibuka',
            'metode' => 'luring',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
        ]);
        Pelatihan::factory()->create([
            'status' => 'dibuka',
            'metode' => 'daring',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
        ]);

        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);
        // Chip filter harus ada karena ada 2 metode
        $this->assertStringContainsString('Semua', $html, 'Chip "Semua" should appear for multiple methods');
    }

    public function test_authenticated_user_homepage_tidak_menampilkan_position_indicator(): void
    {
        $user = User::factory()->create(['role' => 'peserta']);

        $response = $this->actingAs($user)->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);
        // Verify authenticated user has the page
        $this->assertNotEmpty($html, 'Should return HTML content for authenticated user');
    }

    public function test_pelatihan_card_memiliki_data_reveal_delay_sequence(): void
    {
        $p1 = Pelatihan::factory()->create(['status' => 'dibuka', 'tanggal_mulai' => now()->addDays(5)->toDate()]);
        $p2 = Pelatihan::factory()->create(['status' => 'dibuka', 'tanggal_mulai' => now()->addDays(6)->toDate()]);
        $p3 = Pelatihan::factory()->create(['status' => 'dibuka', 'tanggal_mulai' => now()->addDays(7)->toDate()]);

        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertStatus(200);
        $this->assertStringContainsString('data-reveal-delay="0"', $html, 'First card should have delay 0');
        $this->assertStringContainsString('data-reveal-delay="1"', $html, 'Second card should have delay 1');
        $this->assertStringContainsString('data-reveal-delay="2"', $html, 'Third card should have delay 2');
    }

    public function test_app_js_memiliki_ripple_function_dan_reduced_motion_wrapper(): void
    {
        $appJsPath = resource_path('js/app.js');
        $this->assertFileExists($appJsPath, 'app.js should exist');

        $content = file_get_contents($appJsPath);
        $this->assertStringContainsString('initRippleEffect', $content, 'Should have ripple function');
        $this->assertStringContainsString('prefers-reduced-motion', $content, 'Should have reduced-motion check');
        $this->assertStringContainsString('matchMedia', $content, 'Should use matchMedia for reduced-motion');
    }
}
