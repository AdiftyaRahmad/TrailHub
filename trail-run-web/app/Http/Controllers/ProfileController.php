<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form matching Stitch screen 4.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // Fetch all registrations for this user with relationships
        $registrations = \App\Models\Registration::where('user_id', $user->id)
            ->with(['eventCategory.event', 'ticket', 'participant', 'emergencyContact'])
            ->latest()
            ->get();

        // Calculate Stats (Only registrations with checked_in tickets count as Event Selesai & Total Jarak)
        $completedRegistrations = $registrations->filter(fn($r) => optional($r->ticket)->status === 'checked_in');
        $eventSelesaiCount = $completedRegistrations->count();
        $totalJarak = $completedRegistrations->sum(fn($r) => (float) ($r->eventCategory->jarak ?? 0));

        // Nearest / Upcoming Event (Paid or latest pending registration)
        $upcomingRegistration = $registrations
            ->filter(fn($r) => $r->status === 'paid')
            ->filter(fn($r) => optional($r->eventCategory->event)->tanggal_mulai >= now()->subMonths(12)->toDateString())
            ->sortBy(fn($r) => $r->eventCategory->event->tanggal_mulai ?? '')
            ->first() ?? $registrations->first();

        // Latest Participant Info for display
        $latestParticipant = $registrations->pluck('participant')->filter()->first();
        $latestEmergency = $registrations->pluck('emergencyContact')->filter()->first();

        return view('profile.edit', compact(
            'user',
            'registrations',
            'eventSelesaiCount',
            'totalJarak',
            'upcomingRegistration',
            'latestParticipant',
            'latestEmergency'
        ));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
