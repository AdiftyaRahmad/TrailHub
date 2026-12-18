<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Officer;
use App\Models\Organizer;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OfficerApiLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_can_login_via_sanctum_api(): void
    {
        User::create([
            'name' => 'Test Officer',
            'email' => 'officer@trailhub.com',
            'password' => Hash::make('password'),
            'role' => 'officer',
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/organizer/login', [
            'email' => 'officer@trailhub.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'token',
            'user' => ['id', 'name', 'email', 'role']
        ]);
        $this->assertNotEmpty($response->json('token'));
    }

    public function test_inactive_officer_cannot_login_via_sanctum_api(): void
    {
        User::create([
            'name' => 'Suspended Officer',
            'email' => 'suspended@trailhub.com',
            'password' => Hash::make('password'),
            'role' => 'officer',
            'status' => 'suspended',
        ]);

        $this->postJson('/api/organizer/login', [
            'email' => 'suspended@trailhub.com',
            'password' => 'password',
        ])->assertStatus(403);
    }

    public function test_officer_can_only_checkin_tickets_of_their_own_organizer(): void
    {
        $orgUserA = User::factory()->create(['role' => 'organizer']);
        $orgA = Organizer::create(['user_id' => $orgUserA->id, 'nama_organizer' => 'Org A', 'status' => 'active']);

        $orgUserB = User::factory()->create(['role' => 'organizer']);
        $orgB = Organizer::create(['user_id' => $orgUserB->id, 'nama_organizer' => 'Org B', 'status' => 'active']);

        $officerUserA = User::factory()->create(['role' => 'officer', 'status' => 'active']);
        Officer::create(['organizer_id' => $orgA->id, 'user_id' => $officerUserA->id]);

        $eventA = Event::create([
            'organizer_id' => $orgA->id,
            'nama_event' => 'Event A',
            'deskripsi' => 'Desc',
            'lokasi' => 'Jatim',
            'alamat' => 'Bromo',
            'tanggal_mulai' => now()->addDays(10),
            'tanggal_selesai' => now()->addDays(11),
            'status' => 'published',
        ]);
        $catA = EventCategory::create([
            'event_id' => $eventA->id,
            'nama_kategori' => '10K',
            'jarak' => '10',
            'harga' => 100000,
            'kuota' => 50,
            'kuota_tersedia' => 49,
        ]);

        $eventB = Event::create([
            'organizer_id' => $orgB->id,
            'nama_event' => 'Event B',
            'deskripsi' => 'Desc',
            'lokasi' => 'NTB',
            'alamat' => 'Rinjani',
            'tanggal_mulai' => now()->addDays(15),
            'tanggal_selesai' => now()->addDays(16),
            'status' => 'published',
        ]);
        $catB = EventCategory::create([
            'event_id' => $eventB->id,
            'nama_kategori' => '21K',
            'jarak' => '21',
            'harga' => 200000,
            'kuota' => 50,
            'kuota_tersedia' => 49,
        ]);

        $runner = User::factory()->create();

        $regA = Registration::create([
            'user_id' => $runner->id,
            'event_category_id' => $catA->id,
            'kode_pendaftaran' => 'REG-ORGA-01',
            'total_harga' => 110000,
            'status' => 'paid',
            'tanggal_daftar' => now(),
        ]);
        Participant::create([
            'registration_id' => $regA->id,
            'nama_lengkap' => 'Pelari A',
            'tanggal_lahir' => '1995-01-01',
            'jenis_kelamin' => 'L',
            'no_identitas' => '123456',
            'no_hp' => '08123',
            'ukuran_jersey' => 'M',
        ]);
        $ticketA = Ticket::create([
            'registration_id' => $regA->id,
            'kode_tiket' => 'TIX-ORGA-01',
            'qr_token' => 'QR-TOKEN-A',
            'status' => 'active',
        ]);

        $regB = Registration::create([
            'user_id' => $runner->id,
            'event_category_id' => $catB->id,
            'kode_pendaftaran' => 'REG-ORGB-01',
            'total_harga' => 210000,
            'status' => 'paid',
            'tanggal_daftar' => now(),
        ]);
        $ticketB = Ticket::create([
            'registration_id' => $regB->id,
            'kode_tiket' => 'TIX-ORGB-01',
            'qr_token' => 'QR-TOKEN-B',
            'status' => 'active',
        ]);

        // Officer A cannot check in Organizer B's ticket
        $this->actingAs($officerUserA, 'sanctum')
            ->postJson('/api/organizer/check-in', ['qr_code' => $ticketB->qr_token])
            ->assertStatus(403);

        // Officer A can check in Organizer A's ticket
        $this->actingAs($officerUserA, 'sanctum')
            ->postJson('/api/organizer/check-in', ['qr_code' => $ticketA->qr_token])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticketA->id,
            'status' => 'checked_in',
        ]);
    }

    public function test_officer_can_view_web_portal(): void
    {
        $orgUser = User::factory()->create(['role' => 'organizer']);
        $org = Organizer::create(['user_id' => $orgUser->id, 'nama_organizer' => 'Mountain Org', 'status' => 'active']);
        $officerUser = User::factory()->create(['role' => 'officer', 'status' => 'active']);
        Officer::create(['organizer_id' => $org->id, 'user_id' => $officerUser->id]);

        $this->actingAs($officerUser)
            ->get(route('officer.portal'))
            ->assertStatus(200)
            ->assertSee('Portal Petugas Mobile')
            ->assertSee('Mountain Org');
    }
}
