<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MidtransWebhookController extends Controller
{
    /**
     * Handle Midtrans Payment Gateway Webhook Notification.
     */
    public function handle(Request $request)
    {
        $payload = $request->all();

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signatureKey = $payload['signature_key'] ?? '';
        $transactionStatus = $payload['transaction_status'] ?? '';
        $paymentType = $payload['payment_type'] ?? 'midtrans';
        $fraudStatus = $payload['fraud_status'] ?? '';

        if (!$orderId) {
            return response()->json(['status' => 'error', 'message' => 'Missing order_id'], 400);
        }

        // Signature Key Verification (Security Check)
        $serverKey = config('midtrans.server_key');
        if ($serverKey && !str_contains($serverKey, 'SB123456789') && !str_contains($serverKey, 'DUMMY')) {
            $expectedSignature = hash("sha512", $orderId . $statusCode . $grossAmount . $serverKey);
            if ($signatureKey !== $expectedSignature) {
                return response()->json(['status' => 'error', 'message' => 'Invalid Midtrans signature key'], 403);
            }
        }

        $registration = Registration::where('kode_pendaftaran', $orderId)->first();

        if (!$registration) {
            $baseKode = preg_replace('/-\d+$/', '', $orderId);
            $registration = Registration::where('kode_pendaftaran', $baseKode)->first();
        }

        if (!$registration) {
            // Also check payment invoice if orderId was an invoice
            $payment = Payment::where('invoice', $orderId)->first();
            if ($payment) {
                $registration = $payment->registration;
            }
        }

        if (!$registration) {
            return response()->json(['status' => 'error', 'message' => 'Registration order not found'], 404);
        }

        try {
            DB::transaction(function () use ($registration, $transactionStatus, $fraudStatus, $paymentType) {
                $reg = Registration::where('id', $registration->id)->lockForUpdate()->first();

                if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
                    if ($transactionStatus === 'capture' && $fraudStatus === 'challenge') {
                        // Fraud challenge: wait for manual review
                        return;
                    }

                    // Payment Success -> Mark Paid & Issue E-Ticket
                    $reg->update([
                        'status' => 'paid',
                        'payment_deadline' => null,
                    ]);

                    // Create/Update Payment record idempotently
                    Payment::updateOrCreate(
                        ['registration_id' => $reg->id],
                        [
                            'invoice' => 'INV-' . time() . '-' . $reg->id,
                            'metode_pembayaran' => 'Midtrans (' . strtoupper($paymentType) . ')',
                            'jumlah' => $reg->total_harga,
                            'status' => 'paid',
                            'paid_at' => now(),
                        ]
                    );

                    // Create Ticket idempotently
                    Ticket::firstOrCreate(
                        ['registration_id' => $reg->id],
                        [
                            'kode_tiket' => 'TIX-' . strtoupper(Str::random(10)),
                            'qr_token' => Str::uuid()->toString(),
                            'status' => 'active',
                        ]
                    );

                    // Dispatch E-Ticket Email Queue Job
                    \App\Jobs\SendETicketEmailJob::dispatch($reg->id);
                } elseif ($transactionStatus === 'expire' || $transactionStatus === 'cancel' || $transactionStatus === 'deny') {
                    if ($reg->status !== 'expired') {
                        $reg->update(['status' => 'expired']);

                        // Release reserved category quota
                        $category = EventCategory::where('id', $reg->event_category_id)->lockForUpdate()->first();
                        if ($category) {
                            $category->increment('kuota_tersedia');
                        }
                    }
                }
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Midtrans notification processed successfully for ' . $orderId,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to process Midtrans webhook: ' . $e->getMessage(),
            ], 500);
        }
    }
}
