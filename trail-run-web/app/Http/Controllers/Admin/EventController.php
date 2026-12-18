<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('organizer');

        if ($request->has('search') && $request->search) {
            $query->where('nama_event', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $events = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.events.index', compact('events'));
    }

    public function approve(Event $event)
    {
        $event->update(['status' => 'published']);
        return back()->with('success', 'Event "' . $event->nama_event . '" berhasil di-approve.');
    }

    public function reject(Event $event)
    {
        $event->update(['status' => 'cancelled']);
        return back()->with('success', 'Event "' . $event->nama_event . '" ditolak.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }
}
