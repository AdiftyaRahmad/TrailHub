<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Event;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('event.organizer', 'event.categories')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Event $event)
    {
        $existing = Favorite::where('user_id', auth()->id())->where('event_id', $event->id)->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Event dihapus dari favorit.');
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Event ditambahkan ke favorit!');
    }
}
