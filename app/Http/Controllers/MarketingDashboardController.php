<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Donasi;
use App\Models\Target;

class MarketingDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $bulan = now()->month;
        $tahun = now()->year;
        
        $filter = $request->get('filter', 'harian');

        // ── KPI UTAMA (Hanya hitung yang VALID untuk realisasi) ──
        $realisasiBulanIni = Donasi::where('user_id', $user->id)
            ->where('validasi', 'valid')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('total');

        $target            = $user->targetBulanIni();
        $targetNominal     = $target?->nominal ?? 0;
        $persen            = $targetNominal > 0 ? round(($realisasiBulanIni / $targetNominal) * 100) : 0;
        
        // Menampilkan jumlah transaksi hari ini (semua status)
        $transaksiHariIni  = Donasi::where('user_id', $user->id)->whereDate('tanggal', today())->count();

        // TAMBAHAN: Menghitung donasi yang masih PENDING (Untuk kotak indikator)
        $pendingCount = Donasi::where('user_id', $user->id)
            ->where('validasi', 'pending')
            ->count();

        // ── LOGIKA FILTER KALENDER ──
        $dari   = $request->get('dari', now()->copy()->startOfWeek()->toDateString());
        $sampai = $request->get('sampai', now()->copy()->endOfWeek()->toDateString());

        // ── LOGIKA GRAFIK HARIAN (Hanya yang VALID) ──
        $period = CarbonPeriod::create($dari, $sampai);
        $grafikData = [];
        $targetHarian = $targetNominal > 0 ? ($targetNominal / now()->daysInMonth) : 0;

        foreach ($period as $date) {
            $grafikData[] = [
                'label'     => $date->format('d/m'),
                'hari'      => $date->translatedFormat('l'),
                'realisasi' => Donasi::where('user_id', $user->id)
                                ->where('validasi', 'valid') // Grafik hanya naik jika sudah dicek pimpinan
                                ->whereDate('tanggal', $date->toDateString())
                                ->sum('total'),
                'target'    => round($targetHarian),
            ];
        }

        // ── RIWAYAT ──
        $riwayatTerakhir = Donasi::with(['donatur'])
            ->where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->take(5)->get();

        return view('marketing.dashboard', compact(
            'realisasiBulanIni', 'targetNominal', 'persen', 'filter',
            'transaksiHariIni', 'pendingCount', 'grafikData', 'riwayatTerakhir', 'dari', 'sampai'
        ));
    }
}