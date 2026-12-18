<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function landing()
    {
        $events = Event::with('organizer', 'categories')->where('status', 'published')->take(6)->get();
        return view('welcome', compact('events'));
    }

    public function index(Request $request)
    {
        // Event catalog with search, filters, and sorting
        $query = Event::with('organizer', 'categories')->where('status', 'published');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_event', 'like', '%' . $search . '%')
                  ->orWhere('lokasi', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }

        if ($request->filled('distance')) {
            $distance = $request->distance;
            $query->whereHas('categories', function ($q) use ($distance) {
                if ($distance === 'short') {
                    $q->whereRaw('CAST(jarak AS UNSIGNED) <= 15');
                } elseif ($distance === 'medium') {
                    $q->whereRaw('CAST(jarak AS UNSIGNED) > 15 AND CAST(jarak AS UNSIGNED) <= 50');
                } elseif ($distance === 'ultra') {
                    $q->whereRaw('CAST(jarak AS UNSIGNED) > 50');
                }
            });
        }

        if ($request->filled('price')) {
            $price = $request->price;
            $query->whereHas('categories', function ($q) use ($price) {
                if ($price === 'under_500k') {
                    $q->where('harga', '<', 500000);
                } elseif ($price === '500k_1500k') {
                    $q->whereBetween('harga', [500000, 1500000]);
                } elseif ($price === 'above_1500k') {
                    $q->where('harga', '>', 1500000);
                }
            });
        }

        $sort = $request->input('sort', 'terdekat');
        if ($sort === 'terbaru') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'termurah') {
            $query->withMin('categories', 'harga')->orderBy('categories_min_harga', 'asc');
        } else {
            $query->orderBy('tanggal_mulai', 'asc');
        }

        $events = $query->get();

        $locations = Event::where('status', 'published')
            ->select('lokasi')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi');

        return view('events.index', compact('events', 'locations'));
    }

    public function show(Event $event)
    {
        $event->load('categories', 'organizer');
        return view('events.show', compact('event'));
    }

    public function register(Request $request, Event $event)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk melakukan pendaftaran.');
        }

        $event->load('categories', 'organizer');
        $selectedCategory = $event->categories->where('id', $request->query('category_id'))->first() 
                            ?? $event->categories->first();

        return view('events.register', compact('event', 'selectedCategory'));
    }
}
