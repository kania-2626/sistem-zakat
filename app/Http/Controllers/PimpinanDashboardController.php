<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\User;
use App\Models\Donasi;
use App\Models\Donatur;
use App\Models\Target;
use App\Models\Notification;

class PimpinanDashboardController extends Controller
{
    public function index(Request $request)
    {
        $bulan = now()->month;
        $tahun = now()->year;
        $filter = $request->get('filter', 'mingguan');

        // ── 1. KPI UTAMA (Hanya hitung yang VALID agar laporan akurat) ──
        $totalBulanIni = Donasi::where('validasi', 'valid')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('total');

        $totalDonatur = Donatur::count();

        // KEMBALIKAN: Hitung jumlah yang butuh divalidasi
        $pendingCount = Donasi::where('validasi', 'pending')->count();
        
        $targetTotal  = Target::where('bulan', $bulan)->where('tahun', $tahun)->sum('nominal');
        
        // Ambil notifikasi terbaru pimpinan
        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // ── 2. PERFORMA PER ADMIN (Berdasarkan realisasi VALID) ──
        $admins = User::with(['targets' => fn($q) => $q->where('bulan', $bulan)->where('tahun', $tahun)])
            ->get()
            ->map(function ($u) use ($bulan, $tahun) {
                // Pastikan fungsi totalDonasiByBulan di Model User hanya menghitung status 'valid'
                $realisasi = $u->totalDonasiByBulan($bulan, $tahun);
                $target    = $u->targets->first()?->nominal ?? 0;
                return [
                    'id'         => $u->id,
                    'name'       => $u->name,
                    'role'       => $u->role,
                    'realisasi'  => $realisasi,
                    'target'     => $target,
                    'persen'     => $target > 0 ? round(($realisasi / $target) * 100) : 0,
                    // Hitung transaksi yang sudah disetujui
                    'transaksi'  => $u->donasi()->where('validasi', 'valid')->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->count(),
                ];
            });

        // ── LOGIKA GRAFIK DINAMIS (VALID ONLY) ──
        $adminIdFilter = $request->get('admin_id');
        $dari   = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());

        $grafikData = [];

        $period = CarbonPeriod::create($dari, $sampai);
        $hariCount = iterator_count($period);
        $period = CarbonPeriod::create($dari, $sampai);

        $targetQuery = Target::where('tahun', $tahun)->where('bulan', $bulan);
        if ($adminIdFilter) {
            $targetQuery->where('user_id', $adminIdFilter);
        }
        $totalTarget = $targetQuery->sum('nominal');
        $targetPerHari = $hariCount > 0 ? round($totalTarget / $hariCount) : 0;

        foreach ($period as $date) {
            $query = Donasi::where('validasi', 'valid')
                ->whereDate('tanggal', $date->toDateString());

            if ($adminIdFilter) {
                $query->where('user_id', $adminIdFilter);
            }

            $grafikData[] = [
                'label'     => $date->format('d/m'),
                'realisasi' => (int) $query->sum('total'),
                'target'    => $targetPerHari,
            ];
        }

        $dariValue   = $dari;
        $sampaiValue = $sampai;

        // ── 4. JENIS DONASI BULAN INI (VALID ONLY) ──
        $jenisDonasi = Donasi::where('validasi', 'valid')
            ->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)
            ->select('jenis_donasi', DB::raw('SUM(total) as jumlah'))
            ->groupBy('jenis_donasi')
            ->pluck('jumlah', 'jenis_donasi');

        // ── 5. DAFTAR PENDING (Tugas Pimpinan) ──
        // Menampilkan data yang butuh segera divalidasi oleh pimpinan
        $pendingDonasi = Donasi::with(['donatur', 'user'])
            ->where('validasi', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // ── 6. DONATUR TIDAK AKTIF (Tetap Ada) ──
        $donaturTidakAktif = Donatur::whereHas('donasi', fn($q) =>
            $q->where('tanggal', '<', now()->subDays(30))
        )->whereDoesntHave('donasi', fn($q) =>
            $q->where('tanggal', '>=', now()->subDays(30))
        )->withCount('donasi')->orderByDesc('donasi_count')->take(5)->get();

        return view('pimpinan.dashboard', compact(
            'totalBulanIni', 'totalDonatur', 'pendingCount', 'targetTotal',
            'admins', 'grafikData', 'filter', 'dari', 'sampai',
            'jenisDonasi', 'pendingDonasi', 'donaturTidakAktif', 'notifications'
        ));
    }

    public function setTarget(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nominal' => 'required|numeric|min:0',
            'bulan'   => 'required|integer|min:1|max:12',
            'tahun'   => 'required|integer',
        ]);

        Target::updateOrCreate(
            ['user_id' => $request->user_id, 'bulan' => $request->bulan, 'tahun' => $request->tahun],
            ['nominal' => $request->nominal, 'set_by' => auth()->id()]
        );

        return back()->with('success', 'Target berhasil disimpan!');
    }
}