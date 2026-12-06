<?php

namespace Tests\Feature;

use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class RebrandBTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Halaman publik (tamu) tidak memuat nama/kontak lama Bapelkes
     */
    public function test_home_does_not_contain_bapelkes_branding(): void
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertDontSee('Bapelkes');
        $response->assertDontSee('jogjaprov');
        $response->assertDontSee('497253');
        $response->assertDontSee('Solo km');
        $response->assertDontSee('gedung-saraswati');
    }

    /**
     * Test: Halaman login tidak memuat nama/kontak lama
     */
    public function test_login_does_not_contain_bapelkes_branding(): void
    {
        $response = $this->get('/login');
        
        $response->assertStatus(200);
        $response->assertDontSee('Bapelkes');
        $response->assertDontSee('jogjaprov');
        $response->assertDontSee('497253');
        $response->assertDontSee('Solo km');
        $response->assertDontSee('gedung-saraswati');
    }

    /**
     * Test: Halaman register tidak memuat nama/kontak lama
     */
    public function test_register_does_not_contain_bapelkes_branding(): void
    {
        $response = $this->get('/register');
        
        $response->assertStatus(200);
        $response->assertDontSee('Bapelkes');
        $response->assertDontSee('jogjaprov');
        $response->assertDontSee('497253');
        $response->assertDontSee('Solo km');
        $response->assertDontSee('gedung-saraswati');
    }

    /**
     * Test: Halaman forgot-password tidak memuat nama/kontak lama
     */
    public function test_forgot_password_does_not_contain_bapelkes_branding(): void
    {
        $response = $this->get('/forgot-password');
        
        $response->assertStatus(200);
        $response->assertDontSee('Bapelkes');
        $response->assertDontSee('jogjaprov');
        $response->assertDontSee('497253');
        $response->assertDontSee('Solo km');
        $response->assertDontSee('gedung-saraswati');
    }

    /**
     * Test: Ketika config portal kosong, section lokasi tidak muncul di beranda
     */
    public function test_home_location_section_hidden_when_config_empty(): void
    {
        config([
            'portal.kontak_email' => null,
            'portal.kontak_telepon' => null,
            'portal.kontak_alamat' => null,
        ]);
        
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertDontSee('data-section="lokasi"', false);
    }

    /**
     * Test: Ketika config portal terisi, section lokasi muncul dengan kontak yang sesuai
     */
    public function test_home_location_section_shown_with_config(): void
    {
        config([
            'portal.kontak_email' => 'halo@contoh.test',
            'portal.kontak_telepon' => '0812 0000 0000',
            'portal.kontak_alamat' => 'Jl. Contoh No. 1, Yogyakarta',
        ]);
        
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee('data-section="lokasi"', false);
        $response->assertSee('mailto:halo@contoh.test');
        $response->assertSee('tel:081200000000');
        $response->assertSee('Jl. Contoh No. 1, Yogyakarta');
        $response->assertDontSee('gedung-saraswati');
    }

    /**
     * Test: Tidak ada file "gedung-saraswati.jpeg" di public/images
     */
    public function test_gedung_saraswati_image_removed(): void
    {
        $this->assertFileDoesNotExist(public_path('images/gedung-saraswati.jpeg'));
    }

    /**
     * Test: Semua file blade di resources/views tidak memuat "Bapelkes"
     */
    public function test_no_bapelkes_in_blade_files(): void
    {
        $viewPath = resource_path('views');
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($viewPath, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        $offendingFiles = [];
        
        foreach ($iterator as $file) {
            if ($file->getExtension() === 'php') {
                $content = file_get_contents($file->getRealPath());
                if (stripos($content, 'bapelkes') !== false) {
                    $offendingFiles[] = $file->getRelativePathname();
                }
            }
        }
        
        $this->assertSame([], $offendingFiles, 
            'Found "Bapelkes" in blade files: ' . implode(', ', $offendingFiles));
    }

    /**
     * Test: Semua file seeder di database/seeders tidak memuat "Bapelkes"
     */
    public function test_no_bapelkes_in_seeder_files(): void
    {
        $seederPath = database_path('seeders');
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($seederPath, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        $offendingFiles = [];
        
        foreach ($iterator as $file) {
            if ($file->getExtension() === 'php') {
                $content = file_get_contents($file->getRealPath());
                if (stripos($content, 'bapelkes') !== false) {
                    $offendingFiles[] = $file->getRelativePathname();
                }
            }
        }
        
        $this->assertSame([], $offendingFiles, 
            'Found "Bapelkes" in seeder files: ' . implode(', ', $offendingFiles));
    }

    /**
     * Test: Sertifikat PDF menampilkan "JOGJAKES" dan tidak memuat nama lama
     */
    public function test_sertifikat_pdf_has_jogjakes_branding(): void
    {
        $sertifikatPath = resource_path('views/pendaftarans/sertifikat_pdf.blade.php');
        $content = file_get_contents($sertifikatPath);
        
        $this->assertStringContainsString('JOGJAKES', $content);
        $this->assertStringNotContainsString('BADAN PELATIHAN KESEHATAN', $content);
        $this->assertStringNotContainsString('Dinas Kesehatan Daerah Istimewa', $content);
    }

    /**
     * Test: Kartu peserta menampilkan "JOGJAKES Health Training Center"
     */
    public function test_kartu_peserta_has_jogjakes_branding(): void
    {
        $kartuPath = resource_path('views/pendaftarans/kartu.blade.php');
        $content = file_get_contents($kartuPath);
        
        $this->assertStringContainsString('JOGJAKES Health Training Center', $content);
        $this->assertStringNotContainsString('Studi Kasus: Bapelkes DIY', $content);
    }

    /**
     * Test: Config portal.php ada dan menampilkan key yang benar
     */
    public function test_portal_config_exists(): void
    {
        $this->assertTrue(config('portal') !== null);
        $this->assertArrayHasKey('kontak_email', config('portal'));
        $this->assertArrayHasKey('kontak_telepon', config('portal'));
        $this->assertArrayHasKey('kontak_alamat', config('portal'));
    }
}
