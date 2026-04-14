<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Penting untuk hapus file bukti
use Carbon\Carbon;
use App\Models\User; 
use App\Models\Donasi;
use App\Models\Donatur;
use App\Models\Notification;
use App\Models\Target;

class DonasiController extends Controller
{
    /**
     * Tampilkan form input donasi
     */
    public function create()
    {
        return view('marketing.input-donasi');
    }

    /**
     * Fitur pencarian otomatis nama donatur
     */
    public function autocomplete(Request $request)
    {
        $q = $request->get('q', '');
        $results = Donatur::where('nama', 'like', "%{$q}%")
            ->select('id', 'nama', 'tipe', 'no_hp')
            ->limit(10)
            ->get();
        return response()->json($results);
    }

    /**
     * Simpan data donasi baru (Status: Pending)
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'         => 'required|date',
            'tipe_donatur'    => 'required|in:perorangan,korporat',
            'nama_donatur'    => 'required|string|max:150',
            'no_hp'           => 'nullable|string|max:20',
            'bukti_donasi'    => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'kode_rekening'   => 'required|string|max:80',
            'jenis_transaksi' => 'required|in:tunai,transfer,qris',
            'jenis_donasi'    => 'required|in:zakat,infak,sedekah,wakaf,program',
            'total'           => 'required|numeric|min:0',
            'keterangan'      => 'nullable|string',
        ]);

        $user = Auth::user();

        // Cek/Simpan Donatur
        $donatur = Donatur::firstOrCreate(
            ['nama' => $request->nama_donatur, 'tipe' => $request->tipe_donatur],
            ['no_hp' => $request->no_hp]
        );

        if ($donatur->no_hp === null && $request->no_hp) {
            $donatur->update(['no_hp' => $request->no_hp]);
        }

        $path = $request->file('bukti_donasi')->store('donasi', 'public');

        // 1. Simpan ke Database
        $donasi = Donasi::create([
            'kode_transaksi'  => Donasi::generateKode(),
            'user_id'         => $user->id,
            'donatur_id'      => $donatur->id,
            'tanggal'         => $request->tanggal,
            'kode_rekening'   => $request->kode_rekening,
            'jenis_transaksi' => $request->jenis_transaksi,
            'jenis_donasi'    => $request->jenis_donasi,
            'total'           => $request->total,
            'bukti_donasi'    => $path,
            'keterangan'      => $request->keterangan,
            'validasi'        => 'pending', 
        ]);

        // 2. Notifikasi untuk Pimpinan
        $pimpinan = User::where('role', 'pimpinan')->first();
        if ($pimpinan) {
            Notification::create([
                'user_id' => $pimpinan->id,
                'judul'   => '🔔 Butuh Validasi Donasi',
                'pesan'   => $user->name . ' menginput donasi dari ' . $donatur->nama . '. Silakan cek bukti transfer.',
                'link'    => route('donasi.riwayat'),
                'is_read' => false
            ]);
        }

        // 3. Notifikasi Motivasi untuk Admin
        if ($request->total >= 1000000) {
            Notification::create([
                'user_id' => $user->id,
                'judul'   => '🔥 Donasi Besar Terinput!',
                'pesan'   => 'Mantap! Donasi Rp ' . number_format($request->total, 0, ',', '.') . ' sudah masuk antrean validasi.',
                'link'    => route('donasi.riwayat'),
                'is_read' => false
            ]);
        }

        // Cek Progres Target & Milestone
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;
        $realisasi = $user->totalDonasiByBulan($bulanIni, $tahunIni); // Asumsi method ini hitung yg valid+pending utk motivasi
        $target = Target::where('user_id', $user->id)->where('bulan', $bulanIni)->where('tahun', $tahunIni)->first();
        $targetNominal = $target?->nominal ?? 0;

        if ($targetNominal > 0) {
            $persenSekarang = ($realisasi / $targetNominal) * 100;
            if ($persenSekarang >= 100) {
                Notification::create([
                    'user_id' => $user->id,
                    'judul'   => '🎊 TARGET TERCAPAI!',
                    'pesan'   => 'Luar biasa! Target bulan ini sudah tembus 100%.',
                    'link'    => route('dashboard.marketing'),
                    'is_read' => false
                ]);
            }
        }

        $redirect = $user->isPimpinan() ? route('dashboard.pimpinan') : route('dashboard.marketing');
        return redirect($redirect)->with('success', 'Donasi berhasil disimpan dan menunggu validasi!');
    }

    /**
     * Tampilkan Riwayat Transaksi (Marketing hanya lihat miliknya, Pimpinan lihat semua)
     */
    public function riwayat(Request $request)
    {
        $query = Donasi::with(['donatur', 'user', 'validatedBy'])
            ->when(!Auth::user()->isPimpinan(), fn($q) => $q->where('user_id', Auth::id()));

        // Filter Pencarian
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->whereHas('donatur', fn($dq) => $dq->where('nama', 'like', "%{$s}%"))
                  ->orWhere('kode_transaksi', 'like', "%{$s}%");
            });
        }

        // Filter Lainnya
        if ($request->filled('jenis_donasi')) $query->where('jenis_donasi', $request->jenis_donasi);
        if ($request->filled('validasi')) $query->where('validasi', $request->validasi);
        if ($request->filled('dari') && $request->filled('sampai')) $query->whereBetween('tanggal', [$request->dari, $request->sampai]);

        $donasi = $query->orderByDesc('tanggal')->orderByDesc('created_at')->paginate(15)->withQueryString();

        // Pastikan file view dipindah ke resources/views/marketing/riwayat.blade.php
        return view('marketing.riwayat', compact('donasi'));
    }

    /**
     * Ambil data detail donasi (JSON untuk Modal)
     */
    public function detail($id)
    {
        $donasi = Donasi::with(['donatur', 'user', 'validatedBy'])->findOrFail($id);
        if ($donasi->bukti_donasi) {
            $donasi->bukti_url = asset('storage/' . $donasi->bukti_donasi);
        }
        return response()->json($donasi);
    }

    /**
     * Form Edit Donasi
     */
    public function edit($id)
    {
        $donasi = Donasi::findOrFail($id);
        
        // Proteksi: Jika sudah valid, tidak boleh diedit (kecuali pimpinan jika perlu)
        if ($donasi->validasi === 'valid' && !Auth::user()->isPimpinan()) {
            return back()->with('error', 'Data yang sudah valid tidak dapat diubah.');
        }

        return view('marketing.edit-donasi', compact('donasi'));
    }

    /**
     * Update data donasi
     */
    public function update(Request $request, $id)
    {
        $donasi = Donasi::findOrFail($id);

        $request->validate([
            'tanggal'         => 'required|date',
            'total'           => 'required|numeric|min:0',
            'bukti_donasi'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_donasi'    => 'required',
            'jenis_transaksi' => 'required',
        ]);

        $data = $request->except('bukti_donasi');

        if ($request->hasFile('bukti_donasi')) {
            // Hapus bukti lama
            if ($donasi->bukti_donasi) Storage::disk('public')->delete($donasi->bukti_donasi);
            $data['bukti_donasi'] = $request->file('bukti_donasi')->store('donasi', 'public');
        }

        $donasi->update($data);

        return redirect()->route('donasi.riwayat')->with('success', 'Data donasi berhasil diperbarui.');
    }

    /**
     * Hapus data donasi (Hanya yang belum valid)
     */
    public function destroy($id)
    {
        $donasi = Donasi::findOrFail($id);

        if ($donasi->validasi === 'valid' && !Auth::user()->isPimpinan()) {
            return back()->with('error', 'Tidak dapat menghapus data yang sudah tervalidasi.');
        }

        if ($donasi->bukti_donasi) {
            Storage::disk('public')->delete($donasi->bukti_donasi);
        }

        $donasi->delete();

        return back()->with('success', 'Data donasi berhasil dihapus.');
    }
}