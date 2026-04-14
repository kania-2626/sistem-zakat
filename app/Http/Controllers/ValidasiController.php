<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Donasi;
use App\Models\Notification;

class ValidasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Donasi::with(['donatur', 'user'])
            ->where('validasi', 'pending');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $pending = $query->orderByDesc('created_at')->paginate(15);

        return view('pimpinan.validasi', compact('pending'));
    }

    public function proses(Request $request, $id)
    {
        $request->validate([
            'aksi'             => 'required|in:valid,ditolak',
            'catatan_validasi' => 'nullable|string|max:300',
        ]);

        $donasi = Donasi::with(['donatur', 'user'])->findOrFail($id);

        $donasi->update([
            'validasi'         => $request->aksi,
            'validated_by'     => Auth::id(),
            'validated_at'     => Carbon::now(),
            'catatan_validasi' => $request->catatan_validasi,
        ]);

        // Notifikasi ke admin yang input
        $statusLabel = $request->aksi === 'valid' ? 'disetujui' : 'ditolak';
        Notification::create([
            'user_id' => $donasi->user_id,
            'judul'   => 'Donasi ' . ucfirst($statusLabel),
            'pesan'   => 'Donasi dari ' . $donasi->donatur->nama . ' (Rp ' . number_format($donasi->total, 0, ',', '.') . ') telah ' . $statusLabel . ' oleh pimpinan.' . ($request->catatan_validasi ? ' Catatan: ' . $request->catatan_validasi : ''),
            'link'    => route('donasi.riwayat'),
        ]);

        return back()->with('success', 'Donasi berhasil ' . $statusLabel . '!');
    }
}