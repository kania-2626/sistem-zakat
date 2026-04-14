<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donatur;

class DonaturController extends Controller
{
    public function index(Request $request)
    {
        $query = Donatur::withCount('donasi')
            ->withSum(['donasi' => fn($q) => $q->where('validasi', 'valid')], 'total')
            ->with(['donasi' => fn($q) => $q->with('user')->select('id', 'donatur_id', 'user_id')]);

        // Filter berdasarkan admin yang input (untuk pimpinan)
        if (auth()->user()->isPimpinan() && $request->filled('admin_id')) {
            $query->whereHas('donasi', fn($q) => $q->where('user_id', $request->admin_id));
        }
        // Untuk admin biasa, hanya tampilkan donatur yang mereka input
        elseif (!auth()->user()->isPimpinan()) {
            $query->whereHas('donasi', fn($q) => $q->where('user_id', auth()->id()));
        }

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $donatur = $query->orderByDesc('donasi_sum_total')->paginate(20)->withQueryString();

        // Donatur loyal (top 5 total donasi) - filter berdasarkan admin juga
        $loyalQuery = Donatur::withSum(['donasi' => fn($q) => $q->where('validasi', 'valid')], 'total');
        if (auth()->user()->isPimpinan() && $request->filled('admin_id')) {
            $loyalQuery->whereHas('donasi', fn($q) => $q->where('user_id', $request->admin_id));
        } elseif (!auth()->user()->isPimpinan()) {
            $loyalQuery->whereHas('donasi', fn($q) => $q->where('user_id', auth()->id()));
        }
        $donaturLoyal = $loyalQuery->orderByDesc('donasi_sum_total')->take(5)->get();

        // Donatur tidak aktif > 30 hari - filter berdasarkan admin juga
        $tidakAktifQuery = Donatur::whereHas('donasi', fn($q) =>
            $q->where('tanggal', '<', now()->subDays(30))
        )->whereDoesntHave('donasi', fn($q) =>
            $q->where('tanggal', '>=', now()->subDays(30))
        );
        if (auth()->user()->isPimpinan() && $request->filled('admin_id')) {
            $tidakAktifQuery->whereHas('donasi', fn($q) => $q->where('user_id', $request->admin_id));
        } elseif (!auth()->user()->isPimpinan()) {
            $tidakAktifQuery->whereHas('donasi', fn($q) => $q->where('user_id', auth()->id()));
        }
        $tidakAktif = $tidakAktifQuery->take(5)->get();

        // Ambil list admin untuk filter (hanya untuk pimpinan)
        $admins = [];
        if (auth()->user()->isPimpinan()) {
            $admins = \App\Models\User::where('role', 'marketing')->get(['id', 'name']);
        }

        return view('shared.donatur', compact('donatur', 'donaturLoyal', 'tidakAktif', 'admins'));
    }

    public function show($id)
    {
        $donatur = Donatur::with(['donasi' => fn($q) => $q->with('user')->orderByDesc('tanggal')])
            ->findOrFail($id);

        return view('shared.donatur-detail', compact('donatur'));
    }
}