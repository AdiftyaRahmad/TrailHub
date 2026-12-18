<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Ticket;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketController extends Controller
{
    public function show($kode)
    {
        $registration = Registration::with('eventCategory.event', 'participant', 'ticket', 'payment')
            ->where('kode_pendaftaran', $kode)
            ->firstOrFail();

        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        return view('tickets.show', compact('registration'));
    }

    public function download($kode)
    {
        $registration = Registration::with('eventCategory.event', 'participant', 'ticket')
            ->where('kode_pendaftaran', $kode)
            ->firstOrFail();

        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$registration->ticket) {
            return back()->with('error', 'Tiket belum tersedia.');
        }

        return view('tickets.download', compact('registration'));
    }
}
