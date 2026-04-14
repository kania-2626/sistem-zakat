@extends('layout.app')
@section('title', 'Input Donasi')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bmh-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Input Donasi</h5>
            <a href="{{ url()->previous() }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2);color:#fff;">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data" id="form-donasi">
                @csrf
                <div class="row g-3">

                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Tipe Donatur <span class="text-danger">*</span></label>
                            <select name="tipe_donatur" id="tipe_donatur" class="form-select" required>
                                <option value="">-- pilih tipe --</option>
                                <option value="perorangan" {{ old('tipe_donatur') == 'perorangan' ? 'selected' : '' }}>Perorangan</option>
                                <option value="korporat"   {{ old('tipe_donatur') == 'korporat'   ? 'selected' : '' }}>Korporat</option>
                            </select>
                        </div>

                        <div class="mb-3 position-relative">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Nama Donatur <span class="text-danger">*</span></label>
                            <input type="text" name="nama_donatur" id="nama_donatur" class="form-control"
                                   value="{{ old('nama_donatur') }}"
                                   placeholder="Ketik nama donatur..." autocomplete="off" required>
                            <div id="autocomplete-list" class="autocomplete-list" style="display:none;"></div>
                            <div class="form-text" style="color: var(--text-secondary);">
                                <i class="bi bi-info-circle text-bmh-green"></i>
                                Jika donatur sudah pernah berdonasi, akan muncul saran otomatis.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">No. HP Donatur</label>
                            <input type="text" name="no_hp" id="no_hp" class="form-control"
                                   value="{{ old('no_hp') }}" placeholder="Opsional">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Jenis Donasi <span class="text-danger">*</span></label>
                            <select name="jenis_donasi" class="form-select" required>
                                <option value="">-- pilih jenis --</option>
                                @foreach(['zakat','infak','sedekah','wakaf','program'] as $j)
                                    <option value="{{ $j }}" {{ old('jenis_donasi') == $j ? 'selected' : '' }}>
                                        {{ ucfirst($j) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Opsional">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Bukti Donasi <span class="text-danger">*</span></label>
                            <input type="file" name="bukti_donasi" id="bukti_donasi" class="form-control" accept="image/*" required>
                            <div id="preview-wrap" style="display:none;margin-top:10px;">
                                <img id="preview-bukti" style="max-height:180px;border-radius:8px;" class="img-thumbnail">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Nominal Total (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:var(--input-bg);color:var(--text-secondary);border-color:var(--border-color);">Rp</span>
                                <input type="number" name="total" class="form-control" min="0" value="{{ old('total') }}"
                                       placeholder="0" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Kode Rekening <span class="text-danger">*</span></label>
                            <select name="kode_rekening" class="form-select" required>
                                <option value="">-- pilih rekening --</option>
                                @php
                                $rekening = [
                                    'Bayar'                         => 'Tunai',
                                    'BSI 542 878 6660'              => 'BANK BSI — 542 878 6660',
                                    'MUAMALAT 601 001 5811'         => 'BANK MUAMALAT — 601 001 5811',
                                    'MAYBANK SYARIAH 272 800 0799'  => 'BANK MAYBANK SYARIAH — 272 800 0799',
                                    'BSI 700 3882 688'              => 'BANK BSI — 700 3882 688',
                                    'BCA 191 115 5899'              => 'BANK BCA — 191 115 5899',
                                    'BNI 763 90648'                 => 'BANK BNI — 763 90648',
                                    'BANK KALTIMTARA 003 153 6766'  => 'BANK KALTIMTARA — 003 153 6766',
                                    'MANDIRI 149 000 453 0046'      => 'BANK MANDIRI — 149 000 453 0046',
                                    'BTN 268 013 000 00760'         => 'BANK BTN — 268 013 000 00760',
                                    'BRI 0121 0100 0674 308'        => 'BANK BRI — 0121 0100 0674 308',
                                    'CIMB NIAGA SYARIAH 860 019 454 400' => 'BANK CIMB NIAGA SYARIAH — 860 019 454 400',
                                ];
                                @endphp
                                @foreach($rekening as $val => $label)
                                    <option value="{{ $val }}" {{ old('kode_rekening') == $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Jenis Transaksi <span class="text-danger">*</span></label>
                            <select name="jenis_transaksi" class="form-select" required>
                                @foreach(['tunai'=>'Tunai','transfer'=>'Transfer','qris'=>'QRIS'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('jenis_transaksi') == $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12 mt-2 d-flex justify-content-end gap-2">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary" style="color: var(--text-primary);">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-bmh-green px-4" id="btn-simpan">
                            <i class="bi bi-save me-1"></i>Simpan Donasi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview gambar
    document.getElementById('bukti_donasi').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-bukti').src = e.target.result;
            document.getElementById('preview-wrap').style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    // Autocomplete donatur
    const namaInput   = document.getElementById('nama_donatur');
    const tipeSelect  = document.getElementById('tipe_donatur');
    const noHpInput   = document.getElementById('no_hp');
    const acList      = document.getElementById('autocomplete-list');
    let   debounce;

    namaInput.addEventListener('input', function () {
        clearTimeout(debounce);
        const q = this.value.trim();
        if (q.length < 2) { acList.style.display = 'none'; return; }
        debounce = setTimeout(() => fetchAutocomplete(q), 250);
    });

    function fetchAutocomplete(q) {
        fetch(`{{ route('donasi.autocomplete') }}?q=${encodeURIComponent(q)}`, {
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(r => r.json())
        .then(data => {
            if (!data.length) { acList.style.display = 'none'; return; }
            acList.innerHTML = data.map(d => `
                <div class="autocomplete-item"
                     data-nama="${d.nama}" data-tipe="${d.tipe}" data-hp="${d.no_hp ?? ''}">
                    <strong>${d.nama}</strong>
                    <span style="font-size:11px;color:var(--text-secondary);margin-left:6px;">
                        ${d.tipe} ${d.no_hp ? '· '+d.no_hp : ''}
                    </span>
                </div>
            `).join('');
            acList.style.display = 'block';

            acList.querySelectorAll('.autocomplete-item').forEach(item => {
                item.addEventListener('click', function () {
                    namaInput.value  = this.dataset.nama;
                    tipeSelect.value = this.dataset.tipe;
                    if (this.dataset.hp) noHpInput.value = this.dataset.hp;
                    acList.style.display = 'none';
                });
            });
        });
    }

    document.addEventListener('click', e => {
        if (!namaInput.contains(e.target)) acList.style.display = 'none';
    });
</script>
@endpush
