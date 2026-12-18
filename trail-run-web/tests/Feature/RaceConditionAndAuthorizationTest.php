<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Organizer;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class RaceConditionAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_reserves_quota_and_sets_payment_deadline(): void
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Test Org',
            'status' => 'active',
        ]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Trail Race 2026',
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
            'harga' => 250000,
            'kuota' => 2,
            'kuota_tersedia' => 2,
        ]);

        $participantUser = User::factory()->create();

        $response = $this->actingAs($participantUser)->post(route('registrations.store'), [
            'event_category_id' => $category->id,
            'nama_lengkap' => 'Runner Test',
            'tanggal_lahir' => '1995-05-05',
            'jenis_kelamin' => 'L',
            'no_identitas' => '35123456789',
            'no_hp' => '08123456789',
            'ukuran_jersey' => 'L',
            'nama_darurat' => 'Emergency Contact',
            'hubungan_darurat' => 'Orang Tua',
            'no_hp_darurat' => '08987654321',
        ]);

        $this->assertDatabaseHas('registrations', [
            'user_id' => $participantUser->id,
            'event_category_id' => $category->id,
            'status' => 'pending',
        ]);

        // Verify quota is reserved (-1)
        $this->assertEquals(1, $category->fresh()->kuota_tersedia);
    }

    public function test_expired_registrations_command_releases_quota(): void
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Test Org',
            'status' => 'active',
        ]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Trail Race 2026',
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
            'harga' => 250000,
            'kuota' => 5,
            'kuota_tersedia' => 4, // 1 reserved
        ]);

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_category_id' => $category->id,
            'kode_pendaftaran' => 'REG-EXPIRED1',
            'total_harga' => 250000,
            'status' => 'pending',
            'payment_deadline' => now()->subMinutes(10),
            'tanggal_daftar' => now()->subHours(3),
        ]);

        Artisan::call('registrations:expire');

        $this->assertEquals('expired', $registration->fresh()->status);
        $this->assertEquals(5, $category->fresh()->kuota_tersedia);
    }

    public function test_payment_standardizes_status_to_paid(): void
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'nama_organizer' => 'Test Org',
            'status' => 'active',
        ]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Trail Race 2026',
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
            'harga' => 250000,
            'kuota' => 10,
            'kuota_tersedia' => 9,
        ]);
        $registration = Registration::create([
            'user_id' => $user->id,
            'event_category_id' => $category->id,
            'kode_pendaftaran' => 'REG-PAY1',
            'total_harga' => 250000,
            'status' => 'pending',
            'payment_deadline' => now()->addHour(),
            'tanggal_daftar' => now(),
        ]);

        $response = $this->actingAs($user)->post(route('checkout.pay', $registration->kode_pendaftaran));

        $this->assertEquals('paid', $registration->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'status' => 'paid',
        ]);
        $this->assertDatabaseHas('tickets', [
            'registration_id' => $registration->id,
            'status' => 'active',
        ]);
        // Quota should remain 9 (no double reduction)
        $this->assertEquals(9, $category->fresh()->kuota_tersedia);
    }

    public function test_organizer_cannot_edit_other_organizers_event_idor_protection(): void
    {
        $user1 = User::factory()->create(['role' => 'organizer']);
        $org1 = Organizer::create([
            'user_id' => $user1->id,
            'nama_organizer' => 'Org One',
            'status' => 'active',
        ]);
        $event1 = Event::create([
            'organizer_id' => $org1->id,
            'nama_event' => 'Event Org 1',
            'deskripsi' => 'Desc 1',
            'lokasi' => 'Jawa Timur',
            'alamat' => 'Alamat',
            'tanggal_mulai' => now()->addDays(10),
            'tanggal_selesai' => now()->addDays(11),
            'status' => 'published',
        ]);

        $user2 = User::factory()->create(['role' => 'organizer']);
        $org2 = Organizer::create([
            'user_id' => $user2->id,
            'nama_organizer' => 'Org Two',
            'status' => 'active',
        ]);

        // User 2 tries to access edit route of Event 1 belonging to Org 1
        $response = $this->actingAs($user2)->get(route('organizer.events.edit', $event1));
        $response->assertStatus(403);

        // User 2 tries to update Event 1 belonging to Org 1
        $updateResponse = $this->actingAs($user2)->put(route('organizer.events.update', $event1), [
            'nama_event' => 'Hacked Event Name',
            'deskripsi' => 'Hacked Desc',
            'lokasi' => 'Hacked Location',
            'alamat' => 'Hacked Address',
            'tanggal_mulai' => now()->addDays(10)->toDateString(),
            'tanggal_selesai' => now()->addDays(11)->toDateString(),
        ]);
        $updateResponse->assertStatus(403);

        $this->assertEquals('Event Org 1', $event1->fresh()->nama_event);
    }

    public function test_organizer_cannot_delete_other_organizers_officer_idor_protection(): void
    {
        $user1 = User::factory()->create(['role' => 'organizer']);
        $org1 = Organizer::create([
            'user_id' => $user1->id,
            'nama_organizer' => 'Org One',
            'status' => 'active',
        ]);
        $officerUser1 = User::factory()->create(['role' => 'officer']);
        $officer1 = \App\Models\Officer::create([
            'organizer_id' => $org1->id,
            'user_id' => $officerUser1->id,
        ]);

        $user2 = User::factory()->create(['role' => 'organizer']);
        $org2 = Organizer::create([
            'user_id' => $user2->id,
            'nama_organizer' => 'Org Two',
            'status' => 'active',
        ]);

        // User 2 tries to delete Officer 1 belonging to Org 1
        $response = $this->actingAs($user2)->delete(route('organizer.officers.destroy', $officer1));
        $response->assertStatus(403);

        // Verify Officer 1 and officerUser1 still exist in database
        $this->assertDatabaseHas('officers', ['id' => $officer1->id]);
        $this->assertDatabaseHas('users', ['id' => $officerUser1->id]);
    }
}
