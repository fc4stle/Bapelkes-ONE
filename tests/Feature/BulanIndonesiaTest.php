<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;

class BulanIndonesiaTest extends TestCase
{
    public function test_bahasa_waktu_bawaan_adalah_indonesia(): void
    {
        $tanggal = Carbon::create(2026, 12, 8);

        $this->assertSame('08 Des 2026', $tanggal->translatedFormat('d M Y'));
        $this->assertSame('Agu', Carbon::create(2026, 8, 1)->translatedFormat('M'));
    }

    public function test_tampilan_tidak_memakai_nama_bulan_inggris(): void
    {
        // format('d M') selalu berbahasa Inggris ("Dec"); translatedFormat mengikuti bahasa aplikasi.
        $berkas = array_merge(
            glob(base_path('resources/views/*.blade.php')) ?: [],
            glob(base_path('resources/views/*/*.blade.php')) ?: [],
            glob(base_path('resources/views/*/*/*.blade.php')) ?: [],
            glob(base_path('app/Http/Controllers/*.php')) ?: [],
        );

        $salah = [];
        foreach ($berkas as $path) {
            if (preg_match("/->format\\('[dj] M/", file_get_contents($path))) {
                $salah[] = str_replace(base_path().'/', '', $path);
            }
        }

        $this->assertSame([], $salah, 'Pakai translatedFormat() agar bulan berbahasa Indonesia: '.implode(', ', $salah));
    }
}
