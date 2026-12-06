<?php

namespace Tests\Feature;

use Tests\TestCase;

class PaletBersihTest extends TestCase
{
    public function test_view_tidak_memakai_warna_tailwind_bawaan(): void
    {
        $pola = '/\b(?:bg|text|border|ring|divide|from|to)-(?:red|green|yellow|amber|orange|gray|slate|zinc|blue|indigo|purple|pink|emerald|teal|cyan)-\d{2,3}\b/';
        $temuan = [];

        $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));
        foreach ($iter as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            if (preg_match($pola, file_get_contents($file->getPathname()), $m)) {
                $temuan[] = str_replace(resource_path('views').'/', '', $file->getPathname()).' => '.$m[0];
            }
        }

        $this->assertSame([], $temuan, "Warna bawaan Tailwind masih dipakai:\n".implode("\n", $temuan));
    }

    public function test_view_tidak_memakai_hex_warna_lama(): void
    {
        $lama = ['#f0fdf4', '#15803d', '#10b981', '#ef4444', '#7A1F2B', '#1e293b', '#475569', '#f8fafc', '#e2e8f0'];
        $temuan = [];

        $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));
        foreach ($iter as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            $isi = strtolower(file_get_contents($file->getPathname()));
            foreach ($lama as $hex) {
                if (str_contains($isi, strtolower($hex))) {
                    $temuan[] = basename($file->getPathname()).' => '.$hex;
                }
            }
        }

        $this->assertSame([], $temuan, implode("\n", $temuan));
    }

    public function test_kelas_nada_status_didefinisikan_di_css(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        foreach (['success', 'warning', 'danger', 'info', 'neutral'] as $nada) {
            $this->assertStringContainsString('.tone-'.$nada, $css);
        }
    }

    public function test_sertifikat_pdf_memakai_warna_jogjakes(): void
    {
        $isi = file_get_contents(resource_path('views/pendaftarans/sertifikat_pdf.blade.php'));

        $this->assertStringContainsString('#004858', $isi);
        $this->assertStringNotContainsString('linear-gradient', $isi);
    }
}
