<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\CheckIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScannerController extends Controller
{
    public function index()
    {
        return view('officer.scanner');
    }

    public function processScan(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        $qrToken = trim($request->qr_token);

        try {
            return DB::transaction(function () use ($qrToken) {
                // Lock the ticket row to prevent double check-in concurrency
                $ticket = Ticket::where('qr_token', $qrToken)
                    ->with(['registration.participant', 'registration.eventCategory.event'])
                    ->lockForUpdate()
                    ->first();

                if (!$ticket) {
                    return response()->json([
                        'status' => 'error',
                        'message' => '✕ TIKET TIDAK VALID',
                    ], 404);
                }

                if ($ticket->status === 'checked_in') {
                    return response()->json([
                        'status' => 'already_used',
                        'message' => '✕ TIKET SUDAH DIGUNAKAN',
                        'ticket' => [
                            'kode_tiket' => $ticket->kode_tiket,
                            'nama_peserta' => $ticket->registration->participant->nama_lengkap ?? '-',
                            'nama_event' => $ticket->registration->eventCategory->event->nama_event ?? '-',
                            'kategori' => $ticket->registration->eventCategory->nama_kategori ?? '-',
                            'status_tiket' => 'CHECKED-IN',
                        ]
                    ], 400);
                }

                if ($ticket->status !== 'active') {
                    return response()->json([
                        'status' => 'error',
                        'message' => '✕ TIKET TIDAK AKTIF (' . strtoupper($ticket->status) . ')',
                    ], 400);
                }

                // Update ticket status
                $ticket->update(['status' => 'checked_in']);

                // Create check-in record
                CheckIn::create([
                    'ticket_id' => $ticket->id,
                    'petugas_id' => auth()->id() ?? 1,
                    'waktu_scan' => now(),
                    'status' => 'success',
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => '✓ TIKET VALID',
                    'ticket' => [
                        'kode_tiket' => $ticket->kode_tiket,
                        'nama_peserta' => $ticket->registration->participant->nama_lengkap ?? '-',
                        'nama_event' => $ticket->registration->eventCategory->event->nama_event ?? '-',
                        'kategori' => $ticket->registration->eventCategory->nama_kategori ?? '-',
                        'status_tiket' => 'CHECKED-IN',
                    ]
                ], 200);
            });
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses validasi tiket: ' . $e->getMessage(),
            ], 500);
        }
    }
}
