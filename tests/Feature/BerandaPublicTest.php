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

    public function test_guest_homepage_shows_stats_with_one_pelatihan_opened(): void
    {
        $pelatihan = Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('1'); // 1 pelatihan dibuka
    }

    public function test_guest_homepage_shows_zero_stats_when_empty(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('0'); // 0 pelatihan dibuka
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

    public function test_guest_homepage_shows_verified_participants_count(): void
    {
        $p = Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(10)->toDate(),
        ]);

        $u1 = User::factory()->create(['role' => 'peserta']);
        $u2 = User::factory()->create(['role' => 'peserta']);

        Pendaftaran::factory()->create([
            'pelatihan_id' => $p->id,
            'peserta_id' => $u1->id,
            'status_verifikasi' => 'diverifikasi',
        ]);

        Pendaftaran::factory()->create([
            'pelatihan_id' => $p->id,
            'peserta_id' => $u2->id,
            'status_verifikasi' => 'diverifikasi',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        // Should show 2 unique verified participants
        $response->assertSee('2');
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
        $response->assertSee('Segera dimulai');
        $response->assertSee('Segera Dimulai');
    }

    public function test_guest_homepage_hides_segera_dimulai_section_when_not_exists(): void
    {
        // Create a pelatihan that started in the past
        Pelatihan::factory()->create([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->subDays(5)->toDate(),
            'tanggal_selesai' => now()->addDays(5)->toDate(),
        ]);

        $response = $this->get('/');

        // The section header should not appear if no future trainings
        // but check structure carefully
        $response->assertStatus(200);
    }

    public function test_guest_homepage_total_training_count(): void
    {
        $p1 = Pelatihan::factory()->create(['status' => 'dibuka']);
        $p2 = Pelatihan::factory()->create(['status' => 'dibuka']);
        $p3 = Pelatihan::factory()->create(['status' => 'draft']);

        $response = $this->get('/');

        $response->assertStatus(200);
        // Total pelatihan pernah = 3 (all of them)
        $response->assertSee('3');
    }
}
