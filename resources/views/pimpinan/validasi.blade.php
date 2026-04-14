@extends('layout.app')
@section('title', 'Validasi Donasi')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header bmh-header d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0"><i class="bi bi-patch-check me-2"></i>Donasi Menunggu Validasi</h6>
            <span style="font-size:12px;opacity:0.8;">{{ $pending->total() }} transaksi</span>
        </div>
        <div class="card-body p-0">
            @forelse($pending as $d)
            <div class="p-3" style="border-bottom:1px solid var(--border-color);">
                <div class="row g-3 align-items-start">

                    {{-- Info Donasi --}}
                    <div class="col-md-4">
                        <div style="font-weight:700;font-size:14px;color:var(--text-primary);">{{ $d->donatur->nama }}</div>
                        <div style="font-size:11px;color:var(--text-secondary);margin-bottom:6px;">
                            {{ ucfirst($d->donatur->tipe) }}
                            @if($d->donatur->no_hp) · {{ $d->donatur->no_hp }} @endif
                        </div>
                        <table style="font-size:12px;width:100%;">
                            <tr>
                                <td style="color:var(--text-secondary);padding:2px 0;">Kode</td>
                                <td><code style="color:var(--bmh-green);">{{ $d->kode_transaksi }}</code></td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-secondary);padding:2px 0;">Tanggal</td>
                                <td style="color:var(--text-primary);">{{ $d->tanggal->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-secondary);padding:2px 0;">Jenis</td>
                                <td style="color:var(--text-primary);">{{ ucfirst($d->jenis_donasi) }}</td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-secondary);padding:2px 0;">Transaksi</td>
                                <td style="color:var(--text-primary);">{{ ucfirst($d->jenis_transaksi) }}</td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-secondary);padding:2px 0;">Rekening</td>
                                <td style="color:var(--text-primary);font-size:11px;">{{ $d->kode_rekening }}</td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-secondary);padding:2px 0;">Admin</td>
                                <td style="color:var(--text-primary);">{{ $d->user->name }}</td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-secondary);padding:2px 0;">Nominal</td>
                                <td style="font-weight:700;font-size:15px;color:var(--bmh-green);">
                                    Rp {{ number_format($d->total, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>
                        @if($d->keterangan)
                        <div style="font-size:12px;color:var(--text-secondary);margin-top:6px;font-style:italic;">
                            "{{ $d->keterangan }}"
                        </div>
                        @endif
                    </div>

                    {{-- Bukti --}}
                    <div class="col-md-4">
                        <div style="font-size:11px;font-weight:600;color:var(--text-secondary);margin-bottom:6px;">BUKTI DONASI</div>
                        @if($d->bukti_donasi)
                        <a href="{{ asset('storage/'.$d->bukti_donasi) }}" target="_blank">
                            <img src="{{ asset('storage/'.$d->bukti_donasi) }}"
                                 style="max-height:220px;width:100%;object-fit:contain;border-radius:8px;background:var(--table-stripe);"
                                 class="img-thumbnail">
                        </a>
                        <div style="font-size:10px;color:var(--text-secondary);margin-top:4px;">Klik untuk perbesar</div>
                        @else
                        <div style="font-size:13px;color:var(--text-secondary);text-align:center;padding:2rem;background:var(--table-stripe);border-radius:8px;">
                            Tidak ada bukti
                        </div>
                        @endif
                    </div>

                    {{-- Form Validasi --}}
                    <div class="col-md-4">
                        <div style="font-size:11px;font-weight:600;color:var(--text-secondary);margin-bottom:10px;">TINDAKAN VALIDASI</div>
                        <form method="POST" action="{{ route('pimpinan.validasi.proses', $d->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" style="font-size:12px;font-weight:600;">Catatan (opsional)</label>
                                <textarea name="catatan_validasi" class="form-control form-control-sm" rows="3"
                                          placeholder="Tambah catatan validasi..."></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="aksi" value="valid"
                                        class="btn btn-sm btn-bmh-green flex-fill"
                                        onclick="return confirm('Setujui donasi ini?')">
                                    <i class="bi bi-check-circle me-1"></i>Setujui
                                </button>
                                <button type="submit" name="aksi" value="ditolak"
                                        class="btn btn-sm btn-outline-danger flex-fill"
                                        onclick="return confirm('Tolak donasi ini?')">
                                    <i class="bi bi-x-circle me-1"></i>Tolak
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5" style="color:var(--text-secondary);">
                <i class="bi bi-check-all" style="font-size:3rem;display:block;margin-bottom:12px;color:var(--bmh-green);"></i>
                <div style="font-size:15px;font-weight:600;">Semua donasi sudah divalidasi!</div>
            </div>
            @endforelse
        </div>
        @if($pending->hasPages())
        <div class="card-footer" style="background:var(--bg-card);border-color:var(--border-color);">
            {{ $pending->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
