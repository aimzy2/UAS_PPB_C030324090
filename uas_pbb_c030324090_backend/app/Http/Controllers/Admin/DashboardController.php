<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftarProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalPendaftar = PendaftarProfile::count();
        $menunggu       = PendaftarProfile::where('status_verifikasi', 'menunggu')->count();
        $diverifikasi   = PendaftarProfile::where('status_verifikasi', 'diverifikasi')->count();
        $ditolak        = PendaftarProfile::where('status_verifikasi', 'ditolak')->count();

        // Tren pendaftaran 30 hari terakhir
        $trendData = PendaftarProfile::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // Fill missing dates with 0
        $labels = [];
        $data   = [];
        $trendMap = $trendData->pluck('jumlah', 'tanggal')->toArray();

        for ($i = 29; $i >= 0; $i--) {
            $date     = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d M');
            $data[]   = $trendMap[$date] ?? 0;
        }

        return view('admin.dashboard', compact(
            'totalPendaftar', 'menunggu', 'diverifikasi', 'ditolak',
            'labels', 'data'
        ));
    }
}
