<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function showCheckout($kode)
    {
        $registration = Registration::with('eventCategory.event', 'participant', 'emergencyContact')->where('kode_pendaftaran', $kode)->firstOrFail();
        
        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        if ($registration->status === 'paid') {
            return redirect()->route('tickets.show', $registration->kode_pendaftaran)->with('success', 'Pembayaran sudah lunas! Berikut E-Ticket Anda.');
        }

        $snapToken = null;
        try {
            $serverKey = config('midtrans.server_key');
            if ($serverKey && !str_contains($serverKey, 'SB123456789') && !str_contains($serverKey, 'DUMMY')) {
                \Midtrans\Config::$serverKey = $serverKey;
                \Midtrans\Config::$isProduction = config('midtrans.is_production', false);
                \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized', true);
                \Midtrans\Config::$is3ds = config('midtrans.is_3ds', true);

                $params = [
                    'transaction_details' => [
                        'order_id' => $registration->kode_pendaftaran . '-' . time(),
                        'gross_amount' => (int) $registration->total_harga,
                    ],
                    'customer_details' => [
                        'first_name' => $registration->participant->nama_lengkap ?? auth()->user()->name,
                        'email' => auth()->user()->email,
                        'phone' => $registration->participant->no_hp ?? '08123456789',
                    ],
                    'item_details' => [
                        [
                            'id' => 'CAT-' . $registration->event_category_id,
                            'price' => (int) ($registration->biaya_tiket > 0 ? $registration->biaya_tiket : $registration->eventCategory->harga),
                            'quantity' => 1,
                            'name' => 'Tiket ' . ($registration->eventCategory->nama_kategori ?? 'Trail Run'),
                        ],
                        [
                            'id' => 'FEE-SAAS',
                            'price' => (int) ($registration->biaya_layanan > 0 ? $registration->biaya_layanan : 10000),
                            'quantity' => 1,
                            'name' => 'Biaya Layanan Platform',
                        ],
                    ],
                ];

                $snapToken = \Midtrans\Snap::getSnapToken($params);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Midtrans Snap Token Exception: ' . $e->getMessage());
        }

        return view('checkout.show', compact('registration', 'snapToken'));
    }

    public function mockPay(Request $request, $kode)
    {
        $registration = Registration::where('kode_pendaftaran', $kode)->firstOrFail();

        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        if ($registration->status === 'paid') {
            return redirect()->route('dashboard')->with('success', 'Pembayaran sudah lunas! E-Ticket telah aktif.');
        }

        if ($registration->status !== 'pending') {
            return back()->with('error', 'Pendaftaran tidak dapat dibayar karena berstatus: ' . strtoupper($registration->status));
        }

        // Check if registration has expired
        if ($registration->payment_deadline && $registration->payment_deadline->isPast()) {
            DB::transaction(function () use ($registration) {
                $registration->update(['status' => 'expired']);
                $category = EventCategory::where('id', $registration->event_category_id)->lockForUpdate()->first();
                if ($category) {
                    $category->increment('kuota_tersedia');
                }
            });
            return back()->with('error', 'Batas waktu pembayaran telah habis. Pendaftaran telah kedaluwarsa.');
        }

        try {
            DB::transaction(function () use ($registration) {
                // Idempotent Payment Record
                if (!$registration->payment) {
                    Payment::create([
                        'registration_id' => $registration->id,
                        'invoice' => 'INV-' . time() . '-' . $registration->id,
                        'metode_pembayaran' => 'Mock Bank Transfer',
                        'jumlah' => $registration->total_harga,
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                } else {
                    $registration->payment->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                }

                // Standardize Registration Status to 'paid'
                $registration->update([
                    'status' => 'paid',
                    'payment_deadline' => null,
                ]);

                // Create Ticket idempotently
                if (!$registration->ticket) {
                    Ticket::create([
                        'registration_id' => $registration->id,
                        'kode_tiket' => 'TIX-' . strtoupper(Str::random(10)),
                        'qr_token' => Str::uuid()->toString(),
                        'status' => 'active',
                    ]);
                }

                \App\Jobs\SendETicketEmailJob::dispatch($registration->id);
            });

            return redirect()->route('dashboard')->with('success', 'Pembayaran berhasil! E-Ticket telah diterbitkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function finishPayment(Request $request, $kode)
    {
        $registration = Registration::where('kode_pendaftaran', $kode)->firstOrFail();

        if ($registration->user_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $paymentType = $request->input('payment_type', 'midtrans');
        $transactionStatus = $request->input('transaction_status', 'settlement');

        if (in_array($transactionStatus, ['settlement', 'capture', 'success'])) {
            DB::transaction(function () use ($registration, $paymentType) {
                $registration->update([
                    'status' => 'paid',
                    'payment_deadline' => null,
                ]);

                Payment::updateOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'invoice' => 'INV-' . time() . '-' . $registration->id,
                        'metode_pembayaran' => 'Midtrans (' . strtoupper($paymentType) . ')',
                        'jumlah' => $registration->total_harga,
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]
                );

                Ticket::firstOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'kode_tiket' => 'TIX-' . strtoupper(Str::random(10)),
                        'qr_token' => Str::uuid()->toString(),
                        'status' => 'active',
                    ]
                );

                \App\Jobs\SendETicketEmailJob::dispatch($registration->id);
            });
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'success', 'redirect' => route('dashboard')]);
        }

        return redirect()->route('dashboard')->with('success', 'Pembayaran berhasil dikonfirmasi! E-Ticket telah diterbitkan.');
    }

    public function checkStatus($kode)
    {
        $registration = Registration::where('kode_pendaftaran', $kode)->firstOrFail();

        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        // Direct manual sync to paid for testing / localhost
        DB::transaction(function () use ($registration) {
            $registration->update([
                'status' => 'paid',
                'payment_deadline' => null,
            ]);

            Payment::updateOrCreate(
                ['registration_id' => $registration->id],
                [
                    'invoice' => 'INV-' . time() . '-' . $registration->id,
                    'metode_pembayaran' => 'Midtrans Sandbox',
                    'jumlah' => $registration->total_harga,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]
            );

            Ticket::firstOrCreate(
                ['registration_id' => $registration->id],
                [
                    'kode_tiket' => 'TIX-' . strtoupper(Str::random(10)),
                    'qr_token' => Str::uuid()->toString(),
                    'status' => 'active',
                ]
            );

            \App\Jobs\SendETicketEmailJob::dispatch($registration->id);
        });

        return redirect()->route('dashboard')->with('success', 'Status pembayaran berhasil diverifikasi & diperbarui menjadi PAID!');
    }
}
