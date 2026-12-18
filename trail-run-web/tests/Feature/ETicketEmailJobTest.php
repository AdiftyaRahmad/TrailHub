<?php

namespace Tests\Feature;

use App\Jobs\SendETicketEmailJob;
use App\Mail\ETicketMail;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Organizer;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ETicketEmailJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_e_ticket_email_job_is_dispatched_and_sends_mail(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'runner@example.com']);
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Mail Test Org',
            'status' => 'active',
        ]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Mail Trail Run 2026',
            'deskripsi' => 'Desc',
            'lokasi' => 'Bandung',
            'alamat' => 'Alamat',
            'tanggal_mulai' => now()->addDays(5),
            'tanggal_selesai' => now()->addDays(6),
            'status' => 'published',
        ]);
        $category = EventCategory::create([
            'event_id' => $event->id,
            'nama_kategori' => '5K',
            'jarak' => '5',
            'harga' => 150000,
            'kuota' => 20,
            'kuota_tersedia' => 19,
        ]);

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_category_id' => $category->id,
            'kode_pendaftaran' => 'REG-MAILTEST',
            'total_harga' => 160000,
            'status' => 'paid',
            'tanggal_daftar' => now(),
        ]);

        Ticket::create([
            'registration_id' => $registration->id,
            'kode_tiket' => 'TIX-MAILTEST',
            'qr_token' => 'qr-token-123',
            'status' => 'active',
        ]);

        // Run Job synchronously
        (new SendETicketEmailJob($registration->id))->handle();

        Mail::assertSent(ETicketMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
}
