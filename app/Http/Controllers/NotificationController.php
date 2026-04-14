<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function baca($id)
    {
        $notif = Notification::where('user_id', Auth::id())->findOrFail($id);

        // Simpan link dulu biar aman sebelum update
        $link = $notif->link ?? route('dashboard.marketing');

        $notif->update(['dibaca' => true]);

        return redirect($link);
    }

    public function bacaSemua()
    {
        Notification::where('user_id', Auth::id())
            ->update(['dibaca' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca');
    }
    public function destroy($id)
    {
        Notification::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('success', 'Notifikasi berhasil dihapus');
    }

    public function hapusDibaca()
    {
        $deleted = Notification::where('user_id', Auth::id())
            ->where('dibaca', true)
            ->delete();

        return back()->with('success', "$deleted notifikasi berhasil dihapus");
    }
}