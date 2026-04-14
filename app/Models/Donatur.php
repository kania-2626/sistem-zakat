<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donatur extends Model
{
    protected $table = 'donatur';
    protected $fillable = ['nama', 'tipe', 'no_hp'];

    public function donasi(): HasMany
    {
        return $this->hasMany(Donasi::class);
    }

    public function totalDonasi(): float
    {
        return $this->donasi()->where('validasi', 'valid')->sum('total');
    }

    public function transaksiTerakhir(): ?Donasi
    {
        return $this->donasi()->latest('tanggal')->first();
    }
}
