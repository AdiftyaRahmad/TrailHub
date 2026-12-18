<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $organizer = auth()->user()->organizer;

        if (!$organizer) {
            return redirect()->route('organizer.register-form');
        }

        $eventIds = Event::where('organizer_id', $organizer->id)->pluck('id');
        $categoryIds = \App\Models\EventCategory::whereIn('event_id', $eventIds)->pluck('id');

        $organizerRegistrations = Registration::whereIn('event_category_id', $categoryIds);
        $paidRegistrations = (clone $organizerRegistrations)->whereIn('status', ['paid', 'confirmed']);

        $totalParticipants = (clone $paidRegistrations)->count();
        $totalCheckedIn = (clone $paidRegistrations)->whereHas('ticket', fn($q) => $q->where('status', 'checked_in'))->count();
        $checkinPercentage = $totalParticipants > 0 ? round(($totalCheckedIn / $totalParticipants) * 100, 1) : 0;

        $stats = [
            'total_events' => Event::where('organizer_id', $organizer->id)->count(),
            'total_registrations' => (clone $organizerRegistrations)->count(),
            'total_participants' => $totalParticipants,
            'total_checked_in' => $totalCheckedIn,
            'checkin_percentage' => $checkinPercentage,
            'total_revenue' => Payment::whereHas('registration', fn($q) => $q->whereIn('event_category_id', $categoryIds))->where('status', 'paid')->sum('jumlah'),
            'net_organizer_revenue' => (clone $paidRegistrations)->sum('biaya_tiket'),
            'total_platform_fees' => (clone $paidRegistrations)->sum('biaya_layanan'),
        ];

        // Category breakdown analytics
        $categories = \App\Models\EventCategory::whereIn('id', $categoryIds)->withCount(['registrations' => fn($q) => $q->whereIn('status', ['paid', 'confirmed'])])->get();

        $recent_registrations = Registration::with('user', 'eventCategory.event', 'payment', 'participant')
            ->whereIn('event_category_id', $categoryIds)
            ->latest()->take(10)->get();

        return view('organizer.dashboard', compact('stats', 'recent_registrations', 'organizer', 'categories'));
    }
}
