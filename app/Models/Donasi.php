<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donasi extends Model
{
    protected $table = 'donasi';

    protected $fillable = [
        'kode_transaksi', 'user_id', 'donatur_id', 'tanggal',
        'kode_rekening', 'jenis_transaksi', 'jenis_donasi',
        'total', 'bukti_donasi', 'keterangan', 'validasi',
        'validated_by', 'validated_at', 'catatan_validasi',
    ];

    protected $casts = [
        'tanggal'      => 'date',
        'validated_at' => 'datetime',
        'total'        => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function donatur(): BelongsTo
    {
        return $this->belongsTo(Donatur::class);
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public static function generateKode(): string
    {
        $prefix = 'BMH-' . date('ym') . '-';
        $last   = self::where('kode_transaksi', 'like', $prefix . '%')
            ->orderByDesc('id')->first();
        $seq = $last ? ((int) substr($last->kode_transaksi, -4)) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
