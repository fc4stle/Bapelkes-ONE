<?php

namespace Tests\Feature;

use App\Models\AktivitasLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_melihat_ringkasan_akun_per_peran(): void
    {
        $admin = $this->admin();
        User::factory()->count(3)->create(['role' => 'peserta']);
        User::factory()->count(2)->create(['role' => 'panitia']);
        User::factory()->create(['role' => 'peserta', 'dinonaktifkan_at' => now()]);

        $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('Dasbor Admin', $html);
        $this->assertStringContainsString('data-admin-ringkasan', $html);
        $this->assertStringContainsString('data-count-to="7"', $html);  // total akun
        $this->assertStringContainsString('data-count-to="4"', $html);  // peserta (3 + 1 nonaktif)
        $this->assertStringContainsString('data-count-to="2"', $html);  // panitia
        $this->assertStringContainsString('data-count-to="1"', $html);  // admin dan nonaktif
    }

    public function test_tanpa_aktivitas_menampilkan_keterangan_jujur(): void
    {
        $admin = $this->admin();
        AktivitasLog::query()->delete();

        $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('Belum ada aktivitas tercatat.', $html);
        $this->assertStringNotContainsString('data-aktivitas-item', $html);
    }

    public function test_aktivitas_terbaru_dibatasi_lima_dan_terbaru_dulu(): void
    {
        $admin = $this->admin();
        AktivitasLog::query()->delete();
        foreach (range(1, 7) as $i) {
            AktivitasLog::factory()->create([
                'user_id' => $admin->id,
                'aksi' => 'tambah_pelatihan',
                'deskripsi' => "Aktivitas nomor $i",
                'created_at' => now()->subMinutes(10 - $i),
            ]);
        }

        $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();

        $this->assertSame(5, substr_count($html, 'data-aktivitas-item'));
        $this->assertStringContainsString('Aktivitas nomor 7', $html);
        $this->assertStringContainsString('Aktivitas nomor 3', $html);
        $this->assertStringNotContainsString('Aktivitas nomor 2', $html);
        $this->assertStringNotContainsString('Aktivitas nomor 1', $html);
    }

    public function test_panitia_dan_peserta_tidak_bisa_membuka_dasbor_admin(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'panitia']))
            ->get(route('admin.dashboard'))->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'peserta']))
            ->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_pendaratan_setelah_login_sesuai_peran(): void
    {
        $this->actingAs($this->admin())->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs(User::factory()->create(['role' => 'panitia']))->get(route('dashboard'))
            ->assertRedirect(route('panitia.dashboard'));
    }

    public function test_menu_administrasi_hanya_untuk_admin(): void
    {
        $htmlAdmin = $this->actingAs($this->admin())->get(route('panitia.dashboard'))->assertOk()->getContent();
        $this->assertStringContainsString('data-menu-admin', $htmlAdmin);
        $this->assertStringContainsString('Administrasi', $htmlAdmin);
        $this->assertStringContainsString(route('admin.users.index'), $htmlAdmin);

        $htmlPanitia = $this->actingAs(User::factory()->create(['role' => 'panitia']))
            ->get(route('panitia.dashboard'))->assertOk()->getContent();
        $this->assertStringNotContainsString('data-menu-admin', $htmlPanitia);
        $this->assertStringNotContainsString('Administrasi', $htmlPanitia);
        $this->assertStringNotContainsString(route('admin.users.index'), $htmlPanitia);
    }
}
