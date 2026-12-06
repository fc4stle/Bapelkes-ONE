<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilIndonesiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profil_berbahasa_indonesia(): void
    {
        $user = User::factory()->create();

        $html = $this->actingAs($user)->get('/profile')->assertOk()->getContent();

        foreach (['Informasi Profil', 'Ubah Kata Sandi', 'Hapus Akun', 'Kata Sandi Saat Ini', 'Konfirmasi Kata Sandi', 'Simpan'] as $teks) {
            $this->assertStringContainsString($teks, $html);
        }

        foreach (['Profile Information', 'Update Password', 'Delete Account', 'Current Password', 'Confirm Password'] as $inggris) {
            $this->assertStringNotContainsString($inggris, $html);
        }
    }
}
