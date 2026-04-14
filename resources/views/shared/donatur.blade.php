@extends('layout.app')
@section('title', 'Daftar Donatur')

@section('content')
<div class="container-fluid">

    {{-- Insight Cards --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="kpi-card h-100">
                <div class="kpi-label">Total Donatur Terdaftar</div>
                <div class="kpi-value">{{ $donatur->total() }}</div>
                <div class="kpi-sub kpi-green"><i class="bi bi-people-fill me-1"></i>Unik, tanpa duplikasi</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 h-100" style="background:var(--bg-card);">
                <div class="card-body">
                    <div class="kpi-label">🏆 Donatur Paling Loyal</div>
                    @forelse($donaturLoyal as $dl)
                    <div class="d-flex justify-content-between align-items-center py-1" style="border-bottom:0.5px solid var(--border-color);">
                        <a href="{{ route('donatur.show', $dl->id) }}" style="font-size:13px;font-weight:600;color:var(--text-primary);text-decoration:none;">
                            {{ $dl->nama }}
                        </a>
                        <span style="font-size:12px;color:var(--bmh-green);font-weight:600;">
                            Rp {{ number_format($dl->donasi_sum_total ?? 0, 0, ',', '.') }}
                        </span>
                    </div>
                    @empty
                    <div style="font-size:13px;color:var(--text-secondary);">Belum ada data</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 h-100" style="background:var(--bg-card);">
                <div class="card-body">
                    <div class="kpi-label">💤 Tidak Aktif (&gt;30 hari)</div>
                    @forelse($tidakAktif as $ta)
                    <div class="d-flex justify-content-between align-items-center py-1" style="border-bottom:0.5px solid var(--border-color);">
                        <a href="{{ route('donatur.show', $ta->id) }}" style="font-size:13px;font-weight:600;color:var(--text-primary);text-decoration:none;">
                            {{ $ta->nama }}
                        </a>
                        <span style="font-size:11px;color:#dc3545;">
                            Terakhir: {{ optional($ta->transaksiTerakhir()?->tanggal)->format('d M Y') ?? '—' }}
                        </span>
                    </div>
                    @empty
                    <div style="font-size:13px;color:var(--text-secondary);">Semua donatur masih aktif 🎉</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Tabel --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bmh-header d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0"><i class="bi bi-people me-2"></i>Semua Donatur</h6>
        </div>
        <div class="card-body py-2 border-bottom" style="border-color:var(--border-color)!important;">
            <form method="GET" action="{{ route('donatur.index') }}">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Cari nama donatur..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="tipe" class="form-select form-select-sm">
                            <option value="">Semua Tipe</option>
                            <option value="perorangan" {{ request('tipe') == 'perorangan' ? 'selected' : '' }}>Perorangan</option>
                            <option value="korporat"   {{ request('tipe') == 'korporat'   ? 'selected' : '' }}>Korporat</option>
                        </select>
                    </div>
                    @if(auth()->user()->isPimpinan())
                    <div class="col-md-2">
                        <select name="admin_id" class="form-select form-select-sm">
                            <option value="">Semua Admin</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-auto d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-bmh-green px-3">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>
                        <a href="{{ route('donatur.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead style="background:var(--table-stripe);">
                        <tr>
                            <th class="px-3 py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">#</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">NAMA</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">TIPE</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">NO. HP</th>
                            @if(auth()->user()->isPimpinan())
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">ADMIN INPUT</th>
                            @endif
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">TOTAL TRANSAKSI</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">TOTAL DONASI</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">DONASI TERAKHIR</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donatur as $i => $d)
                        <tr>
                            <td class="px-3 py-2" style="color:var(--text-secondary);">{{ $donatur->firstItem() + $i }}</td>
                            <td class="py-2">
                                <a href="{{ route('donatur.show', $d->id) }}"
                                   style="font-weight:600;color:var(--text-primary);text-decoration:none;">
                                    {{ $d->nama }}
                                </a>
                            </td>
                            <td class="py-2">
                                <span class="badge" style="font-size:11px;
                                    background:{{ $d->tipe == 'korporat' ? '#e8d5ff' : '#d1e7dd' }};
                                    color:{{ $d->tipe == 'korporat' ? '#6f42c1' : '#1a6b3a' }};">
                                    {{ ucfirst($d->tipe) }}
                                </span>
                            </td>
                            <td class="py-2" style="color:var(--text-secondary);">{{ $d->no_hp ?? '—' }}</td>
                            @if(auth()->user()->isPimpinan())
                            <td class="py-2" style="color:var(--text-secondary);font-size:12px;">
                                {{ $d->donasi->first()?->user->name ?? '—' }}
                            </td>
                            @endif
                            <td class="py-2 text-center" style="color:var(--text-primary);">
                                <span class="badge" style="background:rgba(26,107,58,0.1);color:var(--bmh-green);">
                                    {{ $d->donasi_count }} transaksi
                                </span>
                            </td>
                            <td class="py-2">
                                <span style="font-weight:600;color:var(--text-primary);">
                                    Rp {{ number_format($d->donasi_sum_total ?? 0, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-2" style="color:var(--text-secondary);font-size:12px;">
                                {{ optional($d->transaksiTerakhir()?->tanggal)->format('d M Y') ?? '—' }}
                            </td>
                            <td class="py-2">
                                <a href="{{ route('donatur.show', $d->id) }}"
                                   class="btn btn-sm" style="background:rgba(26,107,58,0.1);color:var(--bmh-green);border:none;font-size:11px;">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5" style="color:var(--text-secondary);">
                                <i class="bi bi-person-x" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                                Tidak ada donatur ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($donatur->hasPages())
        <div class="card-footer" style="background:var(--bg-card);border-color:var(--border-color);">
            {{ $donatur->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
