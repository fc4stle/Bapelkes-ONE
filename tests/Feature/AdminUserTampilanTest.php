<?php

namespace Tests\Feature;

use App\Models\AktivitasLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserTampilanTest extends TestCase
{
    use RefreshDatabase;

    public function test_lencana_peran_menampilkan_peran_yang_benar(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Tuan Admin']);
        User::factory()->create(['role' => 'peserta', 'name' => 'Nona Peserta']);
        User::factory()->create(['role' => 'panitia', 'name' => 'Pak Panitia']);

        $html = $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->getContent();

        $baris = explode('<tr', $html);
        foreach (['Tuan Admin' => 'Admin', 'Nona Peserta' => 'Peserta', 'Pak Panitia' => 'Panitia'] as $nama => $peran) {
            $cocok = array_values(array_filter($baris, fn ($b) => str_contains($b, $nama) && str_contains($b, 'data-label="Peran"')));
            $this->assertCount(1, $cocok, "Baris tabel $nama tidak ditemukan");
            $this->assertMatchesRegularExpression('/rounded-full text-xs font-semibold"[^>]*>' . $peran . '<\/span>/', $cocok[0], "Lencana $nama harus $peran");
        }
    }

    public function test_tabel_dan_form_tidak_memakai_sudut_pil(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'peserta']);

        $index = $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->getContent();
        $this->assertStringNotContainsString('rounded-[var(--radius-btn)] border overflow-x-auto', $index);

        $create = $this->actingAs($admin)->get(route('admin.users.create'))->assertOk()->getContent();
        $this->assertStringNotContainsString('rounded-[var(--radius-btn)] p-6', $create);
    }

    public function test_form_tambah_pengguna_berbahasa_indonesia_dan_tombol_tidak_hilang(): void
    {
        $html = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.users.create'))->assertOk()->getContent();

        $this->assertStringContainsString('Kata sandi (minimal 8 karakter)', $html);
        $this->assertStringContainsString('Konfirmasi kata sandi', $html);
        $this->assertStringContainsString('-- Pilih peran --', $html);
        // Pengikat :style Alpine pernah menghapus warna latar tombol; kini memakai :class.
        $this->assertStringNotContainsString(':style="submitting', $html);
    }

    public function test_waktu_relatif_berbahasa_indonesia(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        AktivitasLog::factory()->create([
            'user_id' => $admin->id,
            'aksi' => 'tambah_pelatihan',
            'deskripsi' => 'Contoh aktivitas',
            'created_at' => now()->subMinutes(5),
        ]);

        $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('yang lalu', $html);
        $this->assertStringNotContainsString(' ago', $html);
    }
}
