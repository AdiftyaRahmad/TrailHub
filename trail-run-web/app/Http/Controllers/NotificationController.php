<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }
        $notification->update(['status_baca' => true]);
        return back();
    }

    public function markAllRead()
    {
        Notification::where('user_id', auth()->id())->update(['status_baca' => true]);
        return back()->with('success', 'Semua notifikasi telah dibaca.');
    }
}
