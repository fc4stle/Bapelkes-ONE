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
}
