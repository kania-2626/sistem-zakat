@extends('layout.app')
@section('title', 'Detail Donatur')

@section('content')
<div class="container-fluid">
    <div class="row g-3">
        {{-- Info Donatur --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bmh-header py-2">
                    <h6 class="mb-0"><i class="bi bi-person-circle me-2"></i>Profil Donatur</h6>
                </div>
                <div class="card-body text-center pt-4">
                    <div style="width:64px;height:64px;border-radius:50%;background:var(--bmh-green);
                                display:flex;align-items:center;justify-content:center;
                                margin:0 auto 1rem;font-size:24px;font-weight:700;color:#fff;">
                        {{ strtoupper(substr($donatur->nama, 0, 1)) }}
                    </div>
                    <h5 style="color:var(--text-primary);font-weight:700;">{{ $donatur->nama }}</h5>
                    <span class="badge mb-3" style="font-size:12px;
                        background:{{ $donatur->tipe == 'korporat' ? '#e8d5ff' : '#d1e7dd' }};
                        color:{{ $donatur->tipe == 'korporat' ? '#6f42c1' : '#1a6b3a' }};">
                        {{ ucfirst($donatur->tipe) }}
                    </span>

                    <table class="table table-sm text-start mt-2" style="font-size:13px;color:var(--text-primary);">
                        <tr>
                            <td style="color:var(--text-secondary);">No. HP</td>
                            <td>{{ $donatur->no_hp ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary);">Total Donasi</td>
                            <td style="font-weight:700;color:var(--bmh-green);">
                                Rp {{ number_format($donatur->totalDonasi(), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary);">Total Transaksi</td>
                            <td>{{ $donatur->donasi->count() }} kali</td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary);">Donasi Pertama</td>
                            <td>{{ optional($donatur->donasi->last()?->tanggal)->format('d M Y') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary);">Donasi Terakhir</td>
                            <td>{{ optional($donatur->donasi->first()?->tanggal)->format('d M Y') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary);">Terdaftar</td>
                            <td>{{ $donatur->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('donatur.index') }}" class="btn btn-sm btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        {{-- Riwayat Donasi --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bmh-header py-2">
                    <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Donasi</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:13px;">
                            <thead style="background:var(--table-stripe);">
                                <tr>
                                    <th class="px-3 py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">KODE</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">TANGGAL</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">JENIS</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">NOMINAL</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">ADMIN</th>
                                    <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($donatur->donasi as $d)
                                <tr>
                                    <td class="px-3 py-2">
                                        <code style="font-size:11px;color:var(--bmh-green);">{{ $d->kode_transaksi }}</code>
                                    </td>
                                    <td class="py-2" style="color:var(--text-secondary);">
                                        {{ $d->tanggal->format('d M Y') }}
                                    </td>
                                    <td class="py-2">
                                        @php
                                        $warna = ['zakat'=>'#1a6b3a','infak'=>'#c8a020','sedekah'=>'#0d6efd','wakaf'=>'#6f42c1','program'=>'#6c757d'];
                                        $bg    = ['zakat'=>'#d1e7dd','infak'=>'#fff3cd','sedekah'=>'#cfe2ff','wakaf'=>'#e8d5ff','program'=>'#e9ecef'];
                                        @endphp
                                        <span class="badge" style="background:{{ $bg[$d->jenis_donasi] ?? '#e9ecef' }};color:{{ $warna[$d->jenis_donasi] ?? '#333' }};font-size:11px;">
                                            {{ ucfirst($d->jenis_donasi) }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <strong style="color:var(--text-primary);">Rp {{ number_format($d->total, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="py-2" style="color:var(--text-secondary);">{{ $d->user->name }}</td>
                                    <td class="py-2">
                                        <span class="badge badge-{{ $d->validasi }}" style="font-size:11px;">
                                            {{ ucfirst($d->validasi) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4" style="color:var(--text-secondary);">
                                        Belum ada riwayat donasi
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
