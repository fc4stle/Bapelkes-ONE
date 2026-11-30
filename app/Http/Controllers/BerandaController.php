<?php

namespace App\Http\Controllers;

use App\Enums\StatusPelatihan;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;

class BerandaController extends Controller
{
    public function index()
    {
        // Hitung statistik untuk dashboard tamu
        $pelatihanBukaQuery = Pelatihan::where('status', StatusPelatihan::Dibuka)
            ->belumSelesai();

        $stats = [
            'pelatihan_dibuka' => $pelatihanBukaQuery->count(),
            'total_pelatihan_pernah' => Pelatihan::count(),
            'peserta_terverifikasi' => Pendaftaran::where('status_verifikasi', 'diverifikasi')
                ->distinct('peserta_id')
                ->count('peserta_id'),
        ];

        // Hitung sisa kuota dengan logika sederhana (not aggregate)
        $pelatihanBuka = Pelatihan::where('status', StatusPelatihan::Dibuka)
            ->belumSelesai()
            ->withCount(['pendaftarans' => fn ($q) => $q->where('status_verifikasi', 'diverifikasi')])
            ->get();

        $sisa_kuota_total = $pelatihanBuka->sum(fn ($p) => $p->sisaKuota());
        $stats['sisa_kuota_total'] = $sisa_kuota_total;

        // Pelatihan yang sedang dibuka (maks 6)
        $pelatihanDibuka = Pelatihan::where('status', StatusPelatihan::Dibuka)
            ->belumSelesai()
            ->withCount(['pendaftarans' => fn ($q) => $q->where('status_verifikasi', 'diverifikasi')])
            ->orderBy('tanggal_mulai')
            ->limit(6)
            ->get();

        // Segera dimulai: 3 pelatihan dengan tanggal_mulai terdekat di masa depan
        $segaraDimulai = Pelatihan::where('status', StatusPelatihan::Dibuka)
            ->whereDate('tanggal_mulai', '>', now()->toDate())
            ->orderBy('tanggal_mulai')
            ->limit(3)
            ->get();

        return view('beranda', compact('stats', 'pelatihanDibuka', 'segaraDimulai'));
    }
}
