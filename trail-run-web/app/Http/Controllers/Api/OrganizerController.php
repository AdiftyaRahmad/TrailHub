<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Ticket;
use App\Models\CheckIn;
use App\Models\Officer;
use App\Models\Organizer;

class OrganizerController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Kredensial tidak valid'], 401);
        }

        if ($user->status !== 'active') {
            return response()->json(['message' => 'Akun Anda tidak aktif atau ditangguhkan.'], 403);
        }

        if (!in_array($user->role, ['officer', 'organizer', 'admin'])) {
            return response()->json(['message' => 'Akses ditolak. Hanya untuk petugas check-in/panitia.'], 403);
        }

        $token = $user->createToken('mobile-officer-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $user = $request->user();
        if (!$user || !in_array($user->role, ['officer', 'organizer', 'admin']) || $user->status !== 'active') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya petugas aktif yang dapat melakukan check-in.'
            ], 403);
        }

        // Resolve organizer scope for officer/organizer roles
        $allowedOrganizerId = null;
        if ($user->role === 'officer') {
            $officer = Officer::where('user_id', $user->id)->first();
            if (!$officer) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akun petugas belum terhubung ke organizer manapun.'
                ], 403);
            }
            $allowedOrganizerId = $officer->organizer_id;
        } elseif ($user->role === 'organizer') {
            $organizer = Organizer::where('user_id', $user->id)->first();
            $allowedOrganizerId = $organizer?->id;
        }

        $rawToken = trim($request->qr_code);
        $parsedPath = parse_url($rawToken, PHP_URL_PATH);
        $qrToken = $parsedPath ? basename($parsedPath) : $rawToken;

        try {
            return DB::transaction(function () use ($rawToken, $qrToken, $user, $allowedOrganizerId) {
                // Lock row to prevent concurrent scans
                $ticket = Ticket::where('qr_token', $rawToken)
                    ->orWhere('qr_token', $qrToken)
                    ->orWhere('kode_tiket', $rawToken)
                    ->orWhere('kode_tiket', $qrToken)
                    ->orWhereHas('registration', function ($query) use ($rawToken, $qrToken) {
                        $query->where('kode_pendaftaran', $rawToken)
                              ->orWhere('kode_pendaftaran', $qrToken);
                    })
                    ->with(['registration.participant', 'registration.eventCategory.event'])
                    ->lockForUpdate()
                    ->first();

                if (!$ticket) {
                    return response()->json([
                        'status' => 'error',
                        'message' => '✕ TIKET TIDAK VALID'
                    ], 404);
                }

                $ticketOrganizerId = $ticket->registration?->eventCategory?->event?->organizer_id;
                if ($allowedOrganizerId !== null && (int) $ticketOrganizerId !== (int) $allowedOrganizerId) {
                    return response()->json([
                        'status' => 'error',
                        'message' => '✕ TIKET BUKAN MILIK EVENT ORGANIZER ANDA'
                    ], 403);
                }

                if ($ticket->status === 'checked_in') {
                    return response()->json([
                        'status' => 'already_used',
                        'message' => '✕ TIKET SUDAH DIGUNAKAN',
                        'data' => [
                            'peserta' => $ticket->registration->participant->nama_lengkap ?? '-',
                            'event' => $ticket->registration->eventCategory->event->nama_event ?? '-',
                            'kategori' => $ticket->registration->eventCategory->nama_kategori ?? '-',
                            'kode_tiket' => $ticket->kode_tiket,
                            'status_tiket' => 'CHECKED-IN',
                        ]
                    ], 400);
                }

                if ($ticket->status !== 'active') {
                    return response()->json([
                        'status' => 'error',
                        'message' => '✕ TIKET TIDAK AKTIF (' . strtoupper($ticket->status) . ')'
                    ], 400);
                }

                $regStatus = $ticket->registration?->status;
                if (!in_array($regStatus, ['paid', 'confirmed'])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => '✕ PEMBAYARAN TIKET BELUM LUNAS'
                    ], 400);
                }

                // Execute check-in
                $ticket->update(['status' => 'checked_in']);

                CheckIn::create([
                    'ticket_id' => $ticket->id,
                    'petugas_id' => $user->id,
                    'waktu_scan' => now(),
                    'status' => 'success',
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => '✓ TIKET VALID',
                    'data' => [
                        'peserta' => $ticket->registration->participant->nama_lengkap ?? '-',
                        'event' => $ticket->registration->eventCategory->event->nama_event ?? '-',
                        'kategori' => ($ticket->registration->eventCategory->nama_kategori ?? '-') . ' (' . ($ticket->registration->eventCategory->jarak ?? '0') . ' KM)',
                        'jarak' => ($ticket->registration->eventCategory->jarak ?? '0') . ' KM',
                        'kode_tiket' => $ticket->kode_tiket,
                        'status_tiket' => 'CHECKED-IN',
                    ]
                ], 200);
            });
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses check-in: ' . $e->getMessage()
            ], 500);
        }
    }
}
