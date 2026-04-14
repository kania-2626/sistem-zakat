@extends('layout.app')
@section('title', 'Edit Donasi')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0">Edit Donasi</h4>
            <small class="text-muted">Kode: {{ $donasi->kode_transaksi }}</small>
        </div>
        <a href="{{ route('donasi.riwayat') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    {{-- Form Edit --}}
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bmh-header">
                    <h6 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Donasi</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('donasi.update', $donasi->id) }}" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        <div class="row g-3">
                            {{-- Tanggal --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-primary);">Tanggal Donasi <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control"
                                       value="{{ old('tanggal', $donasi->tanggal->format('Y-m-d')) }}" required>
                            </div>

                            {{-- Total --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-primary);">Total Donasi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" name="total" id="total" class="form-control"
                                           value="{{ old('total', number_format($donasi->total, 0, ',', '.')) }}"
                                           placeholder="0" required>
                                </div>
                            </div>

                            {{-- Jenis Donasi --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-primary);">Jenis Donasi <span class="text-danger">*</span></label>
                                <select name="jenis_donasi" class="form-select" required>
                                    <option value="">Pilih Jenis Donasi</option>
                                    @foreach(['zakat','infak','sedekah','wakaf','program'] as $j)
                                        <option value="{{ $j }}" {{ old('jenis_donasi', $donasi->jenis_donasi) == $j ? 'selected' : '' }}>
                                            {{ ucfirst($j) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Jenis Transaksi --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-primary);">Jenis Transaksi <span class="text-danger">*</span></label>
                                <select name="jenis_transaksi" class="form-select" required>
                                    <option value="">Pilih Jenis Transaksi</option>
                                    <option value="transfer" {{ old('jenis_transaksi', $donasi->jenis_transaksi) == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                    <option value="cash" {{ old('jenis_transaksi', $donasi->jenis_transaksi) == 'cash' ? 'selected' : '' }}>Cash</option>
                                </select>
                            </div>

                            {{-- Kode Rekening --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-primary);">Kode Rekening</label>
                                <input type="text" name="kode_rekening" class="form-control"
                                       value="{{ old('kode_rekening', $donasi->kode_rekening) }}"
                                       placeholder="Contoh: BCA-1234567890">
                            </div>

                            {{-- Bukti Donasi --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-primary);">Bukti Transfer</label>
                                <input type="file" name="bukti_donasi" class="form-control" accept="image/*">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah bukti</small>
                            </div>

                            {{-- Keterangan --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold" style="color: var(--text-primary);">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3"
                                          placeholder="Catatan tambahan...">{{ old('keterangan', $donasi->keterangan) }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-bmh-green">
                                <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('donasi.riwayat') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x me-1"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            {{-- Info Donatur --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bmh-header">
                    <h6 class="mb-0"><i class="bi bi-person me-2"></i>Info Donatur</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>{{ $donasi->donatur->nama }}</strong>
                    </div>
                    <div class="text-muted small">
                        <div><i class="bi bi-tag me-1"></i>{{ ucfirst($donasi->donatur->tipe) }}</div>
                        @if($donasi->donatur->no_hp)
                        <div><i class="bi bi-telephone me-1"></i>{{ $donasi->donatur->no_hp }}</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bukti Lama --}}
            @if($donasi->bukti_donasi)
            <div class="card border-0 shadow-sm">
                <div class="card-header bmh-header">
                    <h6 class="mb-0"><i class="bi bi-image me-2"></i>Bukti Transfer Lama</h6>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $donasi->bukti_donasi) }}" class="img-fluid rounded" alt="Bukti Transfer">
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Masking untuk input total
document.getElementById('total').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^\d]/g, '');
    e.target.value = new Intl.NumberFormat('id-ID').format(value);
});

// Submit form dengan value asli
document.querySelector('form').addEventListener('submit', function(e) {
    const totalInput = document.getElementById('total');
    const rawValue = totalInput.value.replace(/[^\d]/g, '');
    totalInput.value = rawValue;
});
</script>
@endpush