@extends('layout.app')

@section('content')

<style>
    /* ── CSS DISESUAIKAN DENGAN TEMA BMH ── */
    .stat-card {
        background: linear-gradient(145deg, #166b3a 0%, #0d4020 100%);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.15);
        padding: 1.5rem;
        color: #f3f6fa;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-card-title {
        font-family: "Inter", sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: #f3f6fa;
        margin: 0;
        background: linear-gradient(90deg, #fff 0%, #f3f6fa 50%, var(--bmh-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stat-card-chart {
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }

    .linechart {
        width: 100%;
        height: 180px; /* Sedikit lebih tinggi agar lega */
        display: block;
    }

    .linechart path.line-path {
        fill: none;
        stroke: #f0c040; /* BMH Gold */
        stroke-width: 3;
        stroke-linecap: round;
        stroke-linejoin: round;
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
    }

    .linechart .area-path {
        fill: url(#chartGradient);
        stroke: none;
    }

    .linechart circle {
        fill: #f0c040;
        stroke: #0d4020;
        stroke-width: 2;
        transition: r 0.2s;
    }

    .dot-group:hover circle {
        r: 6;
    }

    .dot-group .chart-tooltip {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s;
    }

    .dot-group:hover .chart-tooltip {
        opacity: 1;
    }

    .dot-group .chart-tooltip rect {
        fill: #ffffff;
        rx: 4;
    }

    .dot-group .chart-tooltip text {
        font-size: 10px;
        fill: #166b3a;
        font-weight: 700;
    }

    .stat-card-legend {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 1rem;
    }

    .legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.9rem;
        color: rgba(255,255,255,0.7);
    }

    .legend-dot.income {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 0.5rem;
        background: var(--bmh-gold);
    }

    .legend-value {
        font-size: 1.4rem;
        color: var(--bmh-gold);
        font-weight: 700;
    }

    .input-dark-bmh {
        background: rgba(255,255,255,0.08) !important;
        border: 1px solid rgba(255,255,255,0.1) !important;
        color: white !important;
        font-size: 11px !important;
    }

    .badge-pending { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
    .badge-valid { background: rgba(25, 135, 84, 0.2); color: #2ecc71; }
</style>

{{-- ── GREETING BANNER ── --}}
<div class="mb-4 p-4 rounded-3 position-relative overflow-hidden"
     style="background: linear-gradient(135deg, var(--bmh-green) 0%, var(--bmh-green-dark) 60%, #0d4020 100%);">
    <div style="position:absolute;top:-30px;right:-30px;width:180px;height:180px; border-radius:50%;background:rgba(240,192,64,0.08);pointer-events:none;"></div>
    
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative">
        <div>
            <div style="color:rgba(255,255,255,0.7);font-size:12px;letter-spacing:1px;text-transform:uppercase;">Selamat datang kembali</div>
            <div style="color:#fff;font-size:1.4rem;font-weight:700;margin-top:2px;">{{ auth()->user()->name }} 👋</div>
            <div style="color:rgba(255,255,255,0.6);font-size:12px;margin-top:4px;"><i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
        </div>
        <div class="text-end">
            <div style="color:rgba(255,255,255,0.7);font-size:11px;margin-bottom:4px;">Progres Target {{ now()->translatedFormat('F Y') }}</div>
            <div style="font-size:2rem;font-weight:800;color:var(--bmh-gold);line-height:1;">{{ $persen }}%</div>
            <div style="color:rgba(255,255,255,0.55);font-size:11px;margin-top:4px;">Rp {{ number_format($realisasiBulanIni,0,',','.') }} / Rp {{ number_format($targetNominal,0,',','.') }}</div>
        </div>
    </div>

    <div class="mt-3 position-relative">
        <div class="progress" style="height:8px;border-radius:99px;background:rgba(255,255,255,0.15);">
            <div class="progress-bar progress-bar-bmh" style="width:{{ min(100,$persen) }}%;border-radius:99px;transition:width 1.2s ease;"></div>
        </div>
    </div>
</div>

{{-- ── KPI CARDS ── --}}
@php
    $prevBulan  = now()->subMonth();
    $totalLalu  = auth()->user()->totalDonasiByBulan($prevBulan->month, $prevBulan->year);
    $growthPct  = $totalLalu > 0 ? round(($realisasiBulanIni - $totalLalu) / $totalLalu * 100, 1) : ($realisasiBulanIni > 0 ? 100 : 0);
@endphp

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="kpi-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="kpi-label">Donasi (Valid)</div>
                <div style="width:34px;height:34px;border-radius:10px;background:rgba(26,107,58,0.12); display:flex;align-items:center;justify-content:center;"><i class="bi bi-cash-stack" style="color:var(--bmh-green);font-size:16px;"></i></div>
            </div>
            <div class="kpi-value" style="font-size:17px;">Rp {{ number_format($realisasiBulanIni,0,',','.') }}</div>
            <div class="kpi-sub {{ $growthPct >= 0 ? 'kpi-green' : 'kpi-red' }}"><i class="bi bi-arrow-{{ $growthPct >= 0 ? 'up' : 'down' }}-short"></i>{{ abs($growthPct) }}% vs bulan lalu</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="kpi-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="kpi-label">Transaksi Hari Ini</div>
                <div style="width:34px;height:34px;border-radius:10px;background:rgba(240,192,64,0.15); display:flex;align-items:center;justify-content:center;"><i class="bi bi-receipt" style="color:var(--bmh-gold-dark);font-size:16px;"></i></div>
            </div>
            <div class="kpi-value">{{ $transaksiHariIni }}</div>
            <div class="kpi-sub" style="color:var(--text-secondary);">total entri</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="kpi-card h-100 border-warning" style="border-left: 3px solid #ffc107 !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="kpi-label text-warning">Menunggu Validasi</div>
                <div style="width:34px;height:34px;border-radius:10px;background:rgba(255,193,7,0.1); display:flex;align-items:center;justify-content:center;"><i class="bi bi-hourglass-split" style="color:#ffc107;font-size:16px;"></i></div>
            </div>
            <div class="kpi-value">{{ $pendingCount }}</div>
            <div class="kpi-sub" style="color:var(--text-secondary);">perlu dicek pimpinan</div>
        </div>
    </div>
</div>

{{-- ── GRAFIK PERFORMA DONASI (CHART.JS VERSION) ── --}}
<div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(145deg, #166b3a 0%, #0d4020 100%); border-radius: 15px;">
    <div class="card-header border-0 bg-transparent pt-4 px-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h5 class="card-title mb-0" style="color: #fff; font-weight: 700;">Performa Donasi Harian</h5>
            <small style="color: rgba(255,255,255,0.6);">Statistik realisasi donasi valid</small>
        </div>
        <form action="" method="GET" class="d-flex align-items-center gap-2">
            <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm border-0 shadow-sm" style="background: rgba(255,255,255,0.1); color: #fff; font-size: 11px;">
            <span style="color: rgba(255,255,255,0.4);">s/d</span>
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm border-0 shadow-sm" style="background: rgba(255,255,255,0.1); color: #fff; font-size: 11px;">
            <button type="submit" class="btn btn-sm btn-bmh-gold shadow-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>
    
    <div class="card-body px-4 pb-4">
        <div style="height: 250px; position: relative;">
            <canvas id="donationChart"></canvas>
        </div>
        
        <div class="mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div style="width: 12px; height: 12px; border-radius: 3px; background: #f0c040; margin-right: 8px;"></div>
                    <span style="color: rgba(255,255,255,0.8); font-size: 13px;">Total Realisasi (Valid)</span>
                </div>
                <h4 class="mb-0" style="color: #f0c040; font-weight: 700;">
                    Rp {{ number_format(array_sum(array_column($grafikData, 'realisasi')), 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
</div>

{{-- Tambahkan script Chart.js jika belum ada di layout.app --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('donationChart').getContext('2d');
    
    // Buat gradient untuk area bawah grafik (Emas ke Transparan)
    const gradient = ctx.createLinearGradient(0, 0, 0, 250);
    gradient.addColorStop(0, 'rgba(240, 192, 64, 0.4)');
    gradient.addColorStop(1, 'rgba(240, 192, 64, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($grafikData, 'label')) !!},
            datasets: [{
                label: 'Donasi',
                data: {!! json_encode(array_column($grafikData, 'realisasi')) !!},
                borderColor: '#f0c040',
                borderWidth: 3,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4, // Membuat garis melengkung (smooth)
                pointBackgroundColor: '#f0c040',
                pointBorderColor: '#0d4020',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#ffffff',
                    titleColor: '#166b3a',
                    bodyColor: '#166b3a',
                    bodyFont: { weight: 'bold' },
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.6)',
                        font: { size: 10 },
                        callback: function(value) {
                            return 'Rp ' + (value / 1000) + 'k';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.6)',
                        font: { size: 10 }
                    }
                }
            }
        }
    });
});
</script>
{{-- ── RIWAYAT TERAKHIR ── --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bmh-header d-flex align-items-center justify-content-between py-3">
        <div>
            <div style="font-weight:600;font-size:14px;">Transaksi Terbaru</div>
            <div style="font-size:11px;opacity:0.75;">5 entri terakhir saya</div>
        </div>
        <a href="{{ route('donasi.riwayat') }}" style="font-size:12px;color:var(--bmh-gold);text-decoration:none;">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="card-body p-0">
        @if($riwayatTerakhir->isEmpty())
            <div class="text-center py-4" style="font-size:13px;color:var(--text-secondary);"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada transaksi.</div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0" style="font-size:13px;">
                    <thead>
                        <tr style="color:var(--text-secondary);font-size:11px; text-transform:uppercase;letter-spacing:0.5px;">
                            <th class="px-3 py-2 fw-semibold">Kode</th>
                            <th class="px-3 py-2 fw-semibold">Tanggal</th>
                            <th class="px-3 py-2 fw-semibold">Donatur</th>
                            <th class="px-3 py-2 fw-semibold text-end">Total</th>
                            <th class="px-3 py-2 fw-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayatTerakhir as $d)
                        <tr>
                            <td class="px-3 py-2"><span style="font-family:monospace;font-size:11px;color:var(--text-secondary);">{{ $d->kode_transaksi }}</span></td>
                            <td class="px-3 py-2" style="color:var(--text-secondary);">{{ $d->tanggal->format('d/m/Y') }}</td>
                            <td class="px-3 py-2" style="font-weight:500;">{{ $d->donatur?->nama ?? '—' }}</td>
                            <td class="px-3 py-2 text-end" style="font-weight:600;">Rp {{ number_format($d->total,0,',','.') }}</td>
                            <td class="px-3 py-2 text-center">
                                <span class="badge {{ $d->validasi == 'valid' ? 'badge-valid' : 'badge-pending' }}" style="font-size: 10px; padding: 4px 10px; border-radius: 50px;">
                                    {{ ucfirst($d->validasi) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection