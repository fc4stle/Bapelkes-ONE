<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()?->isAdmin()) {
            abort(403);
        }

        $perPeran = User::query()
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $totalAkun = (int) $perPeran->sum();
        $totalPeserta = (int) ($perPeran['peserta'] ?? 0);
        $totalPanitia = (int) ($perPeran['panitia'] ?? 0);
        $totalAdmin = (int) ($perPeran['admin'] ?? 0);
        $totalNonaktif = User::whereNotNull('dinonaktifkan_at')->count();

        $aktivitasTerbaru = AktivitasLog::query()
            ->with('pelaku')
            ->latest('created_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAkun',
            'totalPeserta',
            'totalPanitia',
            'totalAdmin',
            'totalNonaktif',
            'aktivitasTerbaru',
        ));
    }
}
