<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Target extends Model
{
    protected $fillable = ['user_id', 'bulan', 'tahun', 'nominal', 'set_by'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
