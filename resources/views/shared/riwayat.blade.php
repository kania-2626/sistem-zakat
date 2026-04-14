@extends('layout.app')
@section('title', 'Riwayat Transaksi')

@section('content')
<div class="container-fluid">

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('donasi.riwayat') }}" id="filter-form">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1" style="font-size:12px;font-weight:600;color:var(--text-secondary);">Cari Donatur / Kode</label>
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Nama donatur atau kode transaksi..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1" style="font-size:12px;font-weight:600;color:var(--text-secondary);">Jenis Donasi</label>
                        <select name="jenis_donasi" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            @foreach(['zakat','infak','sedekah','wakaf','program'] as $j)
                                <option value="{{ $j }}" {{ request('jenis_donasi') == $j ? 'selected' : '' }}>{{ ucfirst($j) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1" style="font-size:12px;font-weight:600;color:var(--text-secondary);">Status</label>
                        <select name="validasi" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="pending"  {{ request('validasi') == 'pending'  ? 'selected' : '' }}>Pending</option>
                            <option value="valid"    {{ request('validasi') == 'valid'    ? 'selected' : '' }}>Valid</option>
                            <option value="ditolak"  {{ request('validasi') == 'ditolak'  ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1" style="font-size:12px;font-weight:600;color:var(--text-secondary);">Dari Tanggal</label>
                        <input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1" style="font-size:12px;font-weight:600;color:var(--text-secondary);">Sampai Tanggal</label>
                        <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
                    </div>
                    <div class="col-md-1 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-bmh-green w-100">
                            <i class="bi bi-search"></i>
                        </button>
                        <a href="{{ route('donasi.riwayat') }}" class="btn btn-sm btn-outline-secondary w-100">
                            <i class="bi bi-x"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bmh-header d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</h6>
            <span style="font-size:12px;opacity:0.8;">{{ $donasi->total() }} transaksi ditemukan</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead style="background:var(--table-stripe);">
                        <tr>
                            <th class="px-3 py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">KODE</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">TANGGAL</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">DONATUR</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">JENIS</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">TRANSAKSI</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">NOMINAL</th>
                            @if(auth()->user()->isPimpinan())
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">ADMIN</th>
                            @endif
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">STATUS</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">DIVALIDASI</th>
                            <th class="py-2" style="color:var(--text-secondary);font-weight:600;font-size:11px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donasi as $d)
                        <tr>
                            <td class="px-3 py-2">
                                <code style="font-size:11px;color:var(--bmh-green);">{{ $d->kode_transaksi }}</code>
                            </td>
                            <td class="py-2" style="color:var(--text-secondary);">
                                {{ $d->tanggal->format('d M Y') }}
                            </td>
                            <td class="py-2">
                                <div style="font-weight:600;color:var(--text-primary);">{{ $d->donatur->nama }}</div>
                                <div style="font-size:11px;color:var(--text-secondary);">{{ ucfirst($d->donatur->tipe) }}</div>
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
                            <td class="py-2" style="color:var(--text-secondary);">{{ ucfirst($d->jenis_transaksi) }}</td>
                            <td class="py-2">
                                <span style="font-weight:600;color:var(--text-primary);">
                                    Rp {{ number_format($d->total, 0, ',', '.') }}
                                </span>
                            </td>
                            @if(auth()->user()->isPimpinan())
                            <td class="py-2" style="color:var(--text-secondary);">{{ $d->user->name }}</td>
                            @endif
                            <td class="py-2">
                                <span class="badge {{ 'badge-'.$d->validasi }}" style="font-size:11px;">
                                    {{ ucfirst($d->validasi) }}
                                </span>
                            </td>
                            <td class="py-2" style="font-size:11px;color:var(--text-secondary);">
                                @if($d->validatedBy)
                                    <div>{{ $d->validatedBy->name }}</div>
                                    <div>{{ $d->validated_at?->format('d M Y H:i') }}</div>
                                @else
                                    <span style="color:var(--text-secondary);">—</span>
                                @endif
                            </td>
                            <td class="py-2">
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm" style="background:rgba(26,107,58,0.1);color:var(--bmh-green);border:none;font-size:11px;"
                                            onclick="lihatDetail({{ $d->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if($d->validasi !== 'valid' || auth()->user()->isPimpinan())
                                    <a href="{{ route('donasi.edit', $d->id) }}" class="btn btn-sm" style="background:rgba(255,193,7,0.1);color:#ffc107;border:none;font-size:11px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('donasi.destroy', $d->id) }}" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background:rgba(220,53,69,0.1);color:#dc3545;border:none;font-size:11px;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isPimpinan() ? '11' : '10' }}" class="text-center py-5" style="color:var(--text-secondary);">
                                <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                                Tidak ada transaksi ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($donasi->hasPages())
        <div class="card-footer" style="background:var(--bg-card);border-color:var(--border-color);">
            {{ $donasi->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background:var(--bg-card);border-color:var(--border-color);">
            <div class="modal-header bmh-header">
                <h6 class="modal-title mb-0"><i class="bi bi-receipt me-2"></i>Detail Transaksi</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modal-body-content">
                <div class="text-center py-4">
                    <div class="spinner" style="margin:0 auto;">
                        <div></div><div></div><div></div><div></div><div></div>
                        <div></div><div></div><div></div><div></div><div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    .spinner { position:relative; width:32px; height:32px; }
    .spinner div {
        position:absolute; width:15%; height:35%;
        background:var(--bmh-green);
        left:42.5%; top:32.5%; border-radius:3px;
        transform:rotate(calc(var(--rotation)*1deg)) translate(0,calc(var(--translation)*1%));
        animation:spinner-fzua35 1s calc(var(--delay)*0.1s) infinite ease;
    }
    .spinner div:nth-child(1){--delay:1;--rotation:36;--translation:150}
    .spinner div:nth-child(2){--delay:2;--rotation:72;--translation:150}
    .spinner div:nth-child(3){--delay:3;--rotation:108;--translation:150}
    .spinner div:nth-child(4){--delay:4;--rotation:144;--translation:150}
    .spinner div:nth-child(5){--delay:5;--rotation:180;--translation:150}
    .spinner div:nth-child(6){--delay:6;--rotation:216;--translation:150}
    .spinner div:nth-child(7){--delay:7;--rotation:252;--translation:150}
    .spinner div:nth-child(8){--delay:8;--rotation:288;--translation:150}
    .spinner div:nth-child(9){--delay:9;--rotation:324;--translation:150}
    .spinner div:nth-child(10){--delay:10;--rotation:360;--translation:150}
    @keyframes spinner-fzua35{
        0%,10%,20%,30%,50%,60%,70%,80%,90%,100%{transform:rotate(calc(var(--rotation)*1deg)) translate(0,calc(var(--translation)*1%))}
        50%{transform:rotate(calc(var(--rotation)*1deg)) translate(0,calc(var(--translation)*1.5%))}
    }
</style>
<script>
function lihatDetail(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    document.getElementById('modal-body-content').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner" style="margin:0 auto;"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
        </div>`;
    modal.show();

    fetch(`/donasi/detail/${id}`)
        .then(r => r.json())
        .then(d => {
            const statusMap = {pending:'badge-pending',valid:'badge-valid',ditolak:'badge-ditolak'};
            document.getElementById('modal-body-content').innerHTML = `
            <div class="row g-3">
                <div class="col-md-6">
                    <table class="table table-sm" style="font-size:13px;color:var(--text-primary);">
                        <tr><td style="color:var(--text-secondary);width:45%;">Kode</td>
                            <td><code style="color:var(--bmh-green);">${d.kode_transaksi}</code></td></tr>
                        <tr><td style="color:var(--text-secondary);">Tanggal</td><td>${d.tanggal}</td></tr>
                        <tr><td style="color:var(--text-secondary);">Donatur</td><td><strong>${d.donatur.nama}</strong></td></tr>
                        <tr><td style="color:var(--text-secondary);">Tipe</td><td>${d.donatur.tipe}</td></tr>
                        <tr><td style="color:var(--text-secondary);">No. HP</td><td>${d.donatur.no_hp ?? '—'}</td></tr>
                        <tr><td style="color:var(--text-secondary);">Jenis Donasi</td><td>${d.jenis_donasi}</td></tr>
                        <tr><td style="color:var(--text-secondary);">Transaksi</td><td>${d.jenis_transaksi}</td></tr>
                        <tr><td style="color:var(--text-secondary);">Rekening</td><td style="font-size:11px;">${d.kode_rekening}</td></tr>
                        <tr><td style="color:var(--text-secondary);">Nominal</td>
                            <td><strong style="color:var(--bmh-green);font-size:15px;">Rp ${Number(d.total).toLocaleString('id-ID')}</strong></td></tr>
                        <tr><td style="color:var(--text-secondary);">Status</td>
                            <td><span class="badge ${statusMap[d.validasi]}">${d.validasi}</span></td></tr>
                        ${d.validated_by_user ? `
                        <tr><td style="color:var(--text-secondary);">Divalidasi</td>
                            <td>${d.validated_by_user.name}<br><small style="color:var(--text-secondary);">${d.validated_at}</small></td></tr>` : ''}
                        ${d.catatan_validasi ? `
                        <tr><td style="color:var(--text-secondary);">Catatan</td><td>${d.catatan_validasi}</td></tr>` : ''}
                        ${d.keterangan ? `
                        <tr><td style="color:var(--text-secondary);">Keterangan</td><td>${d.keterangan}</td></tr>` : ''}
                        <tr><td style="color:var(--text-secondary);">Diinput oleh</td><td>${d.user.name}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    ${d.bukti_url ? `
                    <p style="font-size:12px;font-weight:600;color:var(--text-secondary);">BUKTI DONASI</p>
                    <a href="${d.bukti_url}" target="_blank">
                        <img src="${d.bukti_url}" class="img-fluid rounded" style="max-height:320px;width:100%;object-fit:contain;background:var(--table-stripe);">
                    </a>
                    <div style="font-size:11px;color:var(--text-secondary);margin-top:4px;">Klik untuk perbesar</div>
                    ` : '<div class="text-center py-5" style="color:var(--text-secondary);">Tidak ada bukti</div>'}
                </div>
            </div>`;
        });
}
</script>
@endpush
