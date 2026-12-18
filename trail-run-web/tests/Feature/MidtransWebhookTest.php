<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Organizer;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_midtrans_webhook_settlement_updates_registration_to_paid_and_creates_ticket(): void
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Midtrans Test Org',
            'status' => 'active',
        ]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Midtrans Trail 2026',
            'deskripsi' => 'Desc',
            'lokasi' => 'Jawa Timur',
            'alamat' => 'Alamat',
            'tanggal_mulai' => now()->addDays(10),
            'tanggal_selesai' => now()->addDays(11),
            'status' => 'published',
        ]);
        $category = EventCategory::create([
            'event_id' => $event->id,
            'nama_kategori' => '10K',
            'jarak' => '10',
            'harga' => 300000,
            'kuota' => 10,
            'kuota_tersedia' => 9,
        ]);

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_category_id' => $category->id,
            'kode_pendaftaran' => 'REG-MIDTRANS1',
            'biaya_tiket' => 300000,
            'biaya_layanan' => 10000,
            'total_harga' => 310000,
            'status' => 'pending',
            'payment_deadline' => now()->addHour(),
            'tanggal_daftar' => now(),
        ]);

        $serverKey = config('midtrans.server_key');
        $signatureKey = hash("sha512", $registration->kode_pendaftaran . '200' . '310000.00' . $serverKey);

        // Send simulated Midtrans Webhook Callback
        $response = $this->postJson('/api/midtrans/webhook', [
            'order_id' => $registration->kode_pendaftaran,
            'status_code' => '200',
            'gross_amount' => '310000.00',
            'signature_key' => $signatureKey,
            'transaction_status' => 'settlement',
            'payment_type' => 'gopay',
            'fraud_status' => 'accept',
        ]);

        $response->assertStatus(200);

        $this->assertEquals('paid', $registration->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'status' => 'paid',
        ]);
        $this->assertDatabaseHas('tickets', [
            'registration_id' => $registration->id,
            'status' => 'active',
        ]);
    }

    public function test_midtrans_webhook_expire_releases_quota(): void
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Midtrans Test Org 2',
            'status' => 'active',
        ]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Midtrans Trail Expire',
            'deskripsi' => 'Desc',
            'lokasi' => 'Jawa Timur',
            'alamat' => 'Alamat',
            'tanggal_mulai' => now()->addDays(10),
            'tanggal_selesai' => now()->addDays(11),
            'status' => 'published',
        ]);
        $category = EventCategory::create([
            'event_id' => $event->id,
            'nama_kategori' => '21K',
            'jarak' => '21',
            'harga' => 400000,
            'kuota' => 10,
            'kuota_tersedia' => 9, // 1 reserved
        ]);

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_category_id' => $category->id,
            'kode_pendaftaran' => 'REG-MIDTRANS-EXPIRE',
            'biaya_tiket' => 400000,
            'biaya_layanan' => 10000,
            'total_harga' => 410000,
            'status' => 'pending',
            'payment_deadline' => now()->subMinute(),
            'tanggal_daftar' => now(),
        ]);

        $serverKey = config('midtrans.server_key');
        $signatureKey = hash("sha512", $registration->kode_pendaftaran . '202' . '410000.00' . $serverKey);

        $response = $this->postJson('/api/midtrans/webhook', [
            'order_id' => $registration->kode_pendaftaran,
            'status_code' => '202',
            'gross_amount' => '410000.00',
            'signature_key' => $signatureKey,
            'transaction_status' => 'expire',
            'payment_type' => 'bank_transfer',
        ]);

        $response->assertStatus(200);

        $this->assertEquals('expired', $registration->fresh()->status);
        $this->assertEquals(10, $category->fresh()->kuota_tersedia);
    }
}
