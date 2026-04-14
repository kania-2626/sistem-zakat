<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = ['user_id', 'judul', 'pesan', 'link', 'dibaca'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function kirimKePimpinan(string $judul, string $pesan, string $link = null): void
    {
        $pimpinan = User::where('role', 'pimpinan')->get();
        foreach ($pimpinan as $p) {
            self::create([
                'user_id' => $p->id,
                'judul'   => $judul,
                'pesan'   => $pesan,
                'link'    => $link,
            ]);
        }
    }
}
