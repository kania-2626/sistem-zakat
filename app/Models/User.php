<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    public function donasi(): HasMany
    {
        return $this->hasMany(Donasi::class);
    }

    public function targets(): HasMany
    {
        return $this->hasMany(Target::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function isPimpinan(): bool
    {
        return $this->role === 'pimpinan';
    }

    public function targetBulanIni(): ?Target
    {
        return $this->targets()
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->first();
    }

    public function totalDonasiByBulan(int $bulan, int $tahun): float
    {
        return $this->donasi()
            ->where('validasi', 'valid')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('total');
    }
}
