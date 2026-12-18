<?php

namespace Tests\Feature;

use App\Jobs\SendRegistrationPendingEmailJob;
use App\Mail\RegistrationPendingMail;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Organizer;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationPendingEmailJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_pending_email_job_sends_email(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'runner2@example.com']);
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Pending Mail Test Org',
            'status' => 'active',
        ]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Pending Trail Run 2026',
            'deskripsi' => 'Desc',
            'lokasi' => 'Surabaya',
            'alamat' => 'Alamat',
            'tanggal_mulai' => now()->addDays(5),
            'tanggal_selesai' => now()->addDays(6),
            'status' => 'published',
        ]);
        $category = EventCategory::create([
            'event_id' => $event->id,
            'nama_kategori' => '10K',
            'jarak' => '10',
            'harga' => 200000,
            'kuota' => 20,
            'kuota_tersedia' => 19,
        ]);

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_category_id' => $category->id,
            'kode_pendaftaran' => 'REG-PENDINGMAIL',
            'total_harga' => 210000,
            'status' => 'pending',
            'payment_deadline' => now()->addHour(),
            'tanggal_daftar' => now(),
        ]);

        // Run Job synchronously
        (new SendRegistrationPendingEmailJob($registration->id))->handle();

        Mail::assertSent(RegistrationPendingMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
}
