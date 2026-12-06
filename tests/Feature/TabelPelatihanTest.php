<?php

namespace Tests\Feature;

use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TabelPelatihanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabel_kelola_pelatihan_boleh_turun_baris_agar_muat_di_laptop(): void
    {
        $panitia = User::factory()->create(['role' => 'panitia']);
        Pelatihan::factory()->create(['nama' => 'Pelatihan Uji Tabel', 'status' => 'selesai']);

        $html = $this->actingAs($panitia)->get(route('pelatihans.index'))->assertOk()->getContent();

        $this->assertStringContainsString('Pelatihan Uji Tabel', $html);
        $this->assertStringContainsString('Hasil TIYAS', $html);
        // Sel tabel yang dipaksa satu baris membuat kolom Nama terdorong keluar layar.
        $tbody = substr($html, strpos($html, '<tbody class="tabel-institusi'));
        $this->assertStringNotContainsString('whitespace-nowrap', substr($tbody, 0, strpos($tbody, '</tbody>')));
        $this->assertStringContainsString('flex flex-wrap justify-end', $tbody);
    }
}
