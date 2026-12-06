<?php

namespace Tests\Feature;

use Tests\TestCase;

class TiyasHasilTampilanTest extends TestCase
{
    public function test_view_hasil_tiyas_tidak_memuat_karakter_n_literal(): void
    {
        $isi = file_get_contents(resource_path('views/tiyas/hasil.blade.php'));

        // Sisa "\n" literal di dalam template tampil sebagai teks di halaman.
        $this->assertDoesNotMatchRegularExpression('/>\\\\n\s*@/', $isi);
    }
}
