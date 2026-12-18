<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organizer;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $paidRegistrations = Registration::whereIn('status', ['paid', 'confirmed']);

        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_organizers' => Organizer::count(),
            'total_events' => Event::count(),
            'total_registrations' => Registration::count(),
            'total_transactions' => Payment::where('status', 'paid')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('jumlah'),
            'platform_commission' => (clone $paidRegistrations)->sum('biaya_layanan'),
            'organizer_payout' => (clone $paidRegistrations)->sum('biaya_tiket'),
        ];

        $recent_registrations = Registration::with('user', 'eventCategory.event', 'payment')
            ->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recent_registrations'));
    }
}
