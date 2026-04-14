@extends('layout.app')
@section('title', 'Dashboard Pimpinan')

@section('content')
<div class="container-fluid">

    {{-- ── GREETING BANNER ── --}}
    <div class="mb-4 p-4 rounded-3 position-relative overflow-hidden"
         style="background: linear-gradient(135deg, var(--bmh-green) 0%, var(--bmh-green-dark) 60%, #0d4020 100%);">
        <div style="position:absolute;top:-30px;right:-30px;width:180px;height:180px; border-radius:50%;background:rgba(240,192,64,0.08);pointer-events:none;"></div>
        
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative">
            <div>
                <div style="color:rgba(255,255,255,0.7);font-size:12px;letter-spacing:1px;text-transform:uppercase;">Dashboard Pimpinan</div>
                <div style="color:#fff;font-size:1.4rem;font-weight:700;margin-top:2px;">{{ auth()->user()->name }} 👋</div>
                <div style="color:rgba(255,255,255,0.6);font-size:12px;margin-top:4px;"><i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="text-end">
                <div style="color:rgba(255,255,255,0.7);font-size:11px;margin-bottom:4px;">Total Donasi {{ now()->translatedFormat('F Y') }}</div>
                <div style="font-size:2rem;font-weight:800;color:var(--bmh-gold);line-height:1;">Rp {{ number_format($totalBulanIni,0,',','.') }}</div>
                <div style="color:rgba(255,255,255,0.55);font-size:11px;margin-top:4px;">Target: Rp {{ number_format($targetTotal,0,',','.') }}</div>
            </div>
        </div>

        <div class="mt-3 position-relative">
            <div class="progress" style="height:8px;border-radius:99px;background:rgba(255,255,255,0.15);">
                <div class="progress-bar progress-bar-bmh" style="width:{{ $targetTotal > 0 ? min(100, round(($totalBulanIni / $targetTotal) * 100)) : 0 }}%;border-radius:99px;transition:width 1.2s ease;"></div>
            </div>
        </div>
    </div>

    {{-- KPI CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="kpi-label">Total Donasi (Valid)</div>
                    <div style="width:34px;height:34px;border-radius:10px;background:rgba(26,107,58,0.12); display:flex;align-items:center;justify-content:center;"><i class="bi bi-cash-stack" style="color:var(--bmh-green);font-size:16px;"></i></div>
                </div>
                <div class="kpi-value" style="font-size:17px;">Rp {{ number_format($totalBulanIni,0,',','.') }}</div>
                <div class="kpi-sub kpi-green"><i class="bi bi-check-circle me-1"></i>Telah divalidasi</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="kpi-label">Total Donatur</div>
                    <div style="width:34px;height:34px;border-radius:10px;background:rgba(240,192,64,0.15); display:flex;align-items:center;justify-content:center;"><i class="bi bi-people" style="color:var(--bmh-gold-dark);font-size:16px;"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($totalDonatur) }}</div>
                <div class="kpi-sub" style="color:var(--text-secondary);">terdaftar unik</div>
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

    {{-- GRAFIK & JENIS DONASI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(145deg, #166b3a 0%, #0d4020 100%); border-radius: 15px;">
                <div class="card-header border-0 bg-transparent pt-4 px-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h5 class="card-title mb-0" style="color: #fff; font-weight: 700;">Grafik Pencapaian</h5>
                        <small style="color: rgba(255,255,255,0.6);">Statistik realisasi donasi valid</small>
                    </div>
                    <form action="" method="GET" class="d-flex align-items-center gap-2">
                        <select name="admin_id" class="form-control form-control-sm border-0 shadow-sm" style="background: rgba(255,255,255,0.1); color: #fff; font-size: 11px; width: 100px;" onchange="this.form.submit()">
                            <option value="">Semua Tim</option>
                            @foreach($admins as $a)
                                <option value="{{ $a['id'] }}" {{ request('admin_id') == $a['id'] ? 'selected' : '' }}>{{ $a['name'] }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm border-0 shadow-sm" style="background: rgba(255,255,255,0.1); color: #fff; font-size: 11px;">
                        <span style="color: rgba(255,255,255,0.7); font-weight: 600;">s/d</span>
                        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm border-0 shadow-sm" style="background: rgba(255,255,255,0.1); color: #fff; font-size: 11px;">
                        <button type="submit" class="btn btn-sm btn-bmh-gold shadow-sm"><i class="bi bi-search"></i></button>
                    </form>
                </div>
                <div class="card-body px-4 pb-4">
                    <div style="height: 250px; position: relative;">
                        <canvas id="grafikChart"></canvas>
                    </div>
                    <div class="mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div style="width: 12px; height: 12px; border-radius: 3px; background: #f0c040; margin-right: 8px;"></div>
                                <span style="color: rgba(255,255,255,0.8); font-size: 13px;">Total Realisasi Valid</span>
                            </div>
                            <h4 class="mb-0" style="color: #f0c040; font-weight: 700;">
                                Rp {{ number_format(array_sum(array_column($grafikData, 'realisasi')), 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bmh-header py-2 text-white">
                    <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Jenis Donasi Bulan Ini</h6>
                </div>
                <div class="card-body">
                    @if($jenisDonasi->isEmpty())
                        <div class="text-center py-4" style="color:var(--text-secondary);">Belum ada data</div>
                    @else
                    <div style="position:relative;width:100%;height:160px;">
                        <canvas id="jenisChart"></canvas>
                    </div>
                    <div id="jenis-legend" style="margin-top:12px;font-size:12px;"></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- RANKING & PENDING --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(145deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px;">
                <div class="card-header bmh-header py-2 text-white">
                    <h6 class="mb-0"><i class="bi bi-trophy me-2"></i>Ranking Performa Tim</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:13px;">
                            <thead style="background:var(--table-stripe);">
                                <tr>
                                    <th class="px-3 py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">POSISI</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">NAMA</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">REALISASI</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $rank = 1; @endphp
                                @foreach($admins->sortByDesc('realisasi') as $admin)
                                <tr>
                                    <td class="px-3 py-2 text-center">
                                        @if($rank == 1) <span class="badge bg-warning text-dark"><i class="bi bi-award-fill"></i> 1</span>
                                        @elseif($rank == 2) <span class="badge bg-secondary text-white">2</span>
                                        @elseif($rank == 3) <span class="badge" style="background:#cd7f32; color:white;">3</span>
                                        @else {{ $rank }} @endif
                                    </td>
                                    <td class="py-2">
                                        <div style="font-weight:600;color:var(--text-primary);">{{ $admin['name'] }}</div>
                                        <div style="font-size:10px;color:var(--text-secondary);">{{ $admin['transaksi'] }} transaksi valid</div>
                                    </td>
                                    <td class="py-2">
                                        <div style="font-weight:600;color:var(--bmh-green);">Rp {{ number_format($admin['realisasi'], 0, ',', '.') }}</div>
                                        <div style="font-size:10px;color:var(--text-secondary);">Target: Rp {{ number_format($admin['target'], 0, ',', '.') }}</div>
                                    </td>
                                    <td class="py-2">
                                        @if($admin['persen'] >= 100)
                                            <span class="badge badge-valid" style="font-size:9px;">Tercapai ✓</span>
                                        @else
                                            <span class="badge bg-light text-muted border" style="font-size:9px;">{{ $admin['persen'] }}%</span>
                                        @endif
                                    </td>
                                </tr>
                                @php $rank++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(145deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px;">
                <div class="card-header bmh-header d-flex align-items-center justify-content-between py-2 text-white">
                    <h6 class="mb-0"><i class="bi bi-patch-check me-2"></i>Pending Validasi</h6>
                </div>
                <div class="card-body px-3 py-0">
                    @forelse($pendingDonasi as $pd)
                    <div class="d-flex align-items-start justify-content-between py-2 border-bottom">
                        <div>
                            <div style="font-weight:600;font-size:13px;color:var(--text-primary);">{{ $pd->donatur->nama }}</div>
                            <div style="font-size:11px;color:var(--text-secondary);">{{ ucfirst($pd->jenis_donasi) }} · {{ $pd->user->name }}</div>
                            <div style="font-size:11px;color:var(--bmh-green); font-weight:500;"><i class="bi bi-calendar-event me-1"></i>{{ $pd->tanggal->format('d/m/Y') }}</div>
                        </div>
                        <div class="text-end">
                            <div style="font-weight:700;color:var(--text-primary);font-size:13px;">Rp {{ number_format($pd->total, 0, ',', '.') }}</div>
                            <a href="{{ route('donasi.riwayat') }}?validasi=pending" class="btn btn-sm mt-1 py-0 px-2" style="font-size:10px; background:rgba(26,107,58,0.1); color:var(--bmh-green); border:1px solid var(--bmh-green);">Validasi</a>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                        <div class="text-muted">Tidak ada donasi pending ☕</div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- SET TARGET DENGAN MASKING TITIK OTOMATIS --}}
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(145deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px;">
        <div class="card-header bmh-header py-2 text-white">
            <h6 class="mb-0"><i class="bi bi-bullseye me-2"></i>Tetapkan Target Bulanan</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($admins as $admin)
                <div class="col-md-6">
                    <form method="POST" action="{{ route('target.set') }}" class="p-2 border rounded bg-light">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $admin['id'] }}">
                        <input type="hidden" name="bulan" value="{{ now()->month }}">
                        <input type="hidden" name="tahun" value="{{ now()->year }}">
                        
                        {{-- Input Hidden asli untuk database --}}
                        <input type="hidden" name="nominal" id="real_nominal_{{ $admin['id'] }}" value="{{ (int)$admin['target'] }}">

                        <div class="d-flex align-items-center justify-content-between">
                            <span class="small fw-bold">{{ $admin['name'] }}</span>
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text bg-white">Rp</span>
                                {{-- Input Text untuk tampilan masking --}}
                                <input type="text" 
                                       class="form-control nominal-mask" 
                                       data-target-id="{{ $admin['id'] }}"
                                       value="{{ number_format($admin['target'], 0, ',', '.') }}" 
                                       placeholder="0">
                                <button type="submit" class="btn btn-bmh-gold">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const grafikData  = @json($grafikData);
    const jenisData   = @json($jenisDonasi);
    const jenisColors = { zakat:'#1a6b3a', infak:'#f0c040', sedekah:'#0d6efd', wakaf:'#6f42c1', program:'#6c757d' };

    // --- LOGIKA MASKING TITIK OTOMATIS ---
    document.querySelectorAll('.nominal-mask').forEach(input => {
        input.addEventListener('input', function(e) {
            let value = this.value.replace(/[^0-9]/g, '');
            const targetId = this.getAttribute('data-target-id');
            document.getElementById('real_nominal_' + targetId).value = value;
            this.value = value !== "" ? new Intl.NumberFormat('id-ID').format(value) : "";
        });
    });

    // --- SKALA GRAFIK REALISTIS ---
    const rawMax = grafikData.length > 0 ? Math.max(...grafikData.map(d => d.realisasi)) : 0;
    const suggestedMaxY = rawMax > 0 ? rawMax * 1.2 : 1000000;

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('grafikChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
        gradient.addColorStop(0, 'rgba(240, 192, 64, 0.35)');
        gradient.addColorStop(1, 'rgba(240, 192, 64, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: grafikData.map(d => d.label),
                datasets: [{
                    label: 'Realisasi',
                    data: grafikData.map(d => d.realisasi),
                    borderColor: '#f0c040',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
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
                        suggestedMax: suggestedMaxY,
                        ticks: {
                            callback: v => 'Rp ' + Intl.NumberFormat('id-ID', { notation: 'compact' }).format(v),
                            font: { size: 10, color: '#333' }
                        },
                        grid: { color: 'rgba(0,0,0,0.1)' }
                    },
                    x: { 
                        ticks: { 
                            font: { size: 10, weight: '600', color: '#333' } 
                        }, 
                        grid: { display: false } 
                    }
                }
            }
        });
    });

    // --- PIE CHART ---
    const jLabels = Object.keys(jenisData);
    const jValues = Object.values(jenisData).map(Number);
    const jTotal  = jValues.reduce((a, b) => a + b, 0);

    if (jLabels.length > 0) {
        new Chart(document.getElementById('jenisChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: jLabels,
                datasets: [{
                    data: jValues,
                    backgroundColor: jLabels.map(l => jenisColors[l] ?? '#888'),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                cutout: '70%'
            }
        });

        document.getElementById('jenis-legend').innerHTML = jLabels.map((l, i) => {
            const pct = jTotal > 0 ? Math.round((jValues[i] / jTotal) * 100) : 0;
            return `<div class="d-flex justify-content-between mb-1">
                <span style="color: var(--text-primary);"><i class="bi bi-circle-fill me-2" style="color:${jenisColors[l]}; font-size:8px;"></i>${l.toUpperCase()}</span>
                <span style="color: var(--text-secondary); font-size:11px;">${pct}% · Rp ${Intl.NumberFormat('id-ID',{notation:'compact'}).format(jValues[i])}</span>
            </div>`;
        }).join('');
    }
</script>
@endpush