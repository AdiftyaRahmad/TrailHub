<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_profile_stats_only_increment_after_ticket_checked_in(): void
    {
        $user = User::factory()->create();
        $organizer = \App\Models\Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Stats Test Org',
            'status' => 'active',
        ]);
        $event = \App\Models\Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Stats Trail Run',
            'deskripsi' => 'Desc',
            'lokasi' => 'Malang',
            'alamat' => 'Alamat',
            'tanggal_mulai' => now()->addDays(2),
            'tanggal_selesai' => now()->addDays(3),
            'status' => 'published',
        ]);
        $category = \App\Models\EventCategory::create([
            'event_id' => $event->id,
            'nama_kategori' => '21K',
            'jarak' => '21',
            'harga' => 250000,
            'kuota' => 50,
            'kuota_tersedia' => 49,
        ]);

        $registration = \App\Models\Registration::create([
            'user_id' => $user->id,
            'event_category_id' => $category->id,
            'kode_pendaftaran' => 'REG-STATS1',
            'total_harga' => 260000,
            'status' => 'paid',
            'tanggal_daftar' => now(),
        ]);

        $ticket = \App\Models\Ticket::create([
            'registration_id' => $registration->id,
            'kode_tiket' => 'TIX-STATS1',
            'qr_token' => 'qr-token-stats1',
            'status' => 'active', // Active (paid), but NOT checked in yet
        ]);

        // When ticket is only 'active', stats should show 0 Event Selesai and 0 KM
        $response = $this->actingAs($user)->get('/profile');
        $response->assertOk();
        $response->assertViewHas('eventSelesaiCount', 0);
        $response->assertViewHas('totalJarak', 0);

        // After ticket is scanned/checked-in by officer
        $ticket->update(['status' => 'checked_in']);

        $response2 = $this->actingAs($user)->get('/profile');
        $response2->assertOk();
        $response2->assertViewHas('eventSelesaiCount', 1);
        $response2->assertViewHas('totalJarak', 21);
    }
}
