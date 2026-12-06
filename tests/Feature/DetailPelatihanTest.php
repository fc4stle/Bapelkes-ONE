<?php

namespace Tests\Feature;

use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailPelatihanTest extends TestCase
{
    use RefreshDatabase;

    private function buka(array $override = []): Pelatihan
    {
        return Pelatihan::factory()->create(array_merge([
            'status' => 'dibuka',
            'tanggal_mulai' => now()->addDays(10)->toDateString(),
            'tanggal_selesai' => now()->addDays(14)->toDateString(),
            'kuota' => 10,
        ], $override));
    }

    public function test_panel_samping_menampilkan_status_kuota_dan_sisa(): void
    {
        $pelatihan = $this->buka(['kuota' => 10]);
        Pendaftaran::factory()->count(3)->create([
            'pelatihan_id' => $pelatihan->id,
            'status_verifikasi' => 'diverifikasi',
        ]);

        $html = $this->get(route('pelatihan.detail', $pelatihan))->assertOk()->getContent();

        $this->assertStringContainsString('Pendaftaran dibuka', $html);
        $this->assertStringContainsString('3 / 10', $html);
        $this->assertStringContainsString('Sisa 7 kursi.', $html);
        $this->assertStringContainsString('role="progressbar"', $html);
        $this->assertStringContainsString('aria-valuenow="30"', $html);
        $this->assertStringContainsString('Alur setelah mendaftar', $html);
        $this->assertStringContainsString('Daftar Akun', $html);
    }

    public function test_kuota_penuh_menampilkan_penanda_dan_tombol_nonaktif(): void
    {
        $pelatihan = $this->buka(['kuota' => 2]);
        Pendaftaran::factory()->count(2)->create([
            'pelatihan_id' => $pelatihan->id,
            'status_verifikasi' => 'diverifikasi',
        ]);

        $html = $this->get(route('pelatihan.detail', $pelatihan))->assertOk()->getContent();

        $this->assertStringContainsString('Kuota penuh', $html);
        $this->assertStringContainsString('Semua kursi sudah terisi.', $html);
        $this->assertStringContainsString('Kuota Penuh', $html);
        $this->assertStringContainsString('aria-valuenow="100"', $html);
        $this->assertStringNotContainsString('Daftar Akun', $html);
    }

    public function test_deskripsi_kosong_memakai_keterangan_jujur_dan_tanpa_persyaratan(): void
    {
        $pelatihan = $this->buka(['deskripsi' => null, 'persyaratan' => null]);

        $response = $this->get(route('pelatihan.detail', $pelatihan))->assertOk();

        $response->assertSee('Deskripsi belum ditambahkan oleh panitia.');
        $response->assertDontSee('Persyaratan');
    }

    public function test_pelatihan_terbuka_lainnya_hanya_memuat_yang_terbuka_dan_bukan_diri_sendiri(): void
    {
        $ini = $this->buka(['nama' => 'Pelatihan Ini']);
        $lain = $this->buka(['nama' => 'Pelatihan Lain Terbuka']);
        $this->buka(['nama' => 'Pelatihan Draft Tersembunyi', 'status' => 'draft']);
        $this->buka([
            'nama' => 'Pelatihan Sudah Lewat',
            'tanggal_mulai' => now()->subDays(10)->toDateString(),
            'tanggal_selesai' => now()->subDays(5)->toDateString(),
        ]);

        $html = $this->get(route('pelatihan.detail', $ini))->assertOk()->getContent();

        $this->assertStringContainsString('Pelatihan terbuka lainnya', $html);
        $this->assertSame(1, substr_count($html, 'data-lainnya-card'));
        $this->assertStringContainsString(route('pelatihan.detail', $lain), $html);
        $this->assertStringNotContainsString('Pelatihan Draft Tersembunyi', $html);
        $this->assertStringNotContainsString('Pelatihan Sudah Lewat', $html);
    }

    public function test_tanpa_pelatihan_lain_bagian_lainnya_tidak_tampil(): void
    {
        $pelatihan = $this->buka();

        $html = $this->get(route('pelatihan.detail', $pelatihan))->assertOk()->getContent();

        $this->assertStringNotContainsString('Pelatihan terbuka lainnya', $html);
        $this->assertStringNotContainsString('data-lainnya-card', $html);
    }

    public function test_pelatihan_lainnya_dibatasi_tiga(): void
    {
        $ini = $this->buka();
        foreach (range(1, 5) as $i) {
            $this->buka(['nama' => "Lain $i"]);
        }

        $html = $this->get(route('pelatihan.detail', $ini))->assertOk()->getContent();

        $this->assertSame(3, substr_count($html, 'data-lainnya-card'));
    }
}
