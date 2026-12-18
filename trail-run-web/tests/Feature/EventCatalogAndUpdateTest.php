<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCatalogAndUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_catalog_filters_by_distance_price_and_location(): void
    {
        $orgUser = User::factory()->create(['role' => 'organizer']);
        $organizer = Organizer::create([
            'user_id' => $orgUser->id,
            'nama_organizer' => 'Alpine Org',
            'status' => 'active',
        ]);

        $shortEvent = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Bandung Short Trail',
            'deskripsi' => 'Rute 10K cepat',
            'lokasi' => 'Jawa Barat',
            'alamat' => 'Lembang',
            'tanggal_mulai' => now()->addDays(15),
            'tanggal_selesai' => now()->addDays(16),
            'status' => 'published',
        ]);
        EventCategory::create([
            'event_id' => $shortEvent->id,
            'nama_kategori' => '10K',
            'jarak' => '10',
            'harga' => 300000,
            'kuota' => 100,
            'kuota_tersedia' => 100,
        ]);

        $ultraEvent = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Rinjani Ultra 100',
            'deskripsi' => 'Rute 100K gunung',
            'lokasi' => 'Nusa Tenggara Barat',
            'alamat' => 'Sembalun',
            'tanggal_mulai' => now()->addDays(30),
            'tanggal_selesai' => now()->addDays(32),
            'status' => 'published',
        ]);
        EventCategory::create([
            'event_id' => $ultraEvent->id,
            'nama_kategori' => '100K Ultra',
            'jarak' => '100',
            'harga' => 2150000,
            'kuota' => 50,
            'kuota_tersedia' => 50,
        ]);

        $this->get(route('events.index', ['distance' => 'ultra']))
            ->assertStatus(200)
            ->assertSee('Rinjani Ultra 100')
            ->assertDontSee('Bandung Short Trail');

        $this->get(route('events.index', ['price' => 'under_500k']))
            ->assertStatus(200)
            ->assertSee('Bandung Short Trail')
            ->assertDontSee('Rinjani Ultra 100');

        $this->get(route('events.index', ['lokasi' => 'Jawa Barat']))
            ->assertStatus(200)
            ->assertSee('Bandung Short Trail')
            ->assertDontSee('Rinjani Ultra 100');
    }

    public function test_organizer_can_update_existing_category_and_add_new_category(): void
    {
        $orgUser = User::factory()->create(['role' => 'organizer']);
        $organizer = Organizer::create([
            'user_id' => $orgUser->id,
            'nama_organizer' => 'Mountain Org',
            'status' => 'active',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Merbabu Trail',
            'deskripsi' => 'Deskripsi awal',
            'lokasi' => 'Jawa Tengah',
            'alamat' => 'Selo',
            'tanggal_mulai' => now()->addDays(20),
            'tanggal_selesai' => now()->addDays(21),
            'status' => 'published',
        ]);

        $category = EventCategory::create([
            'event_id' => $event->id,
            'nama_kategori' => '10K',
            'jarak' => '10',
            'harga' => 350000,
            'kuota' => 100,
            'kuota_tersedia' => 80,
        ]);

        $response = $this->actingAs($orgUser)->put(route('organizer.events.update', $event), [
            'nama_event' => 'Merbabu Trail Updated',
            'deskripsi' => 'Deskripsi baru',
            'lokasi' => 'Jawa Tengah',
            'alamat' => 'Selo Boyolali',
            'tanggal_mulai' => now()->addDays(20)->format('Y-m-d H:i:s'),
            'tanggal_selesai' => now()->addDays(21)->format('Y-m-d H:i:s'),
            'kategori' => [
                [
                    'id' => $category->id,
                    'nama_kategori' => '12K',
                    'jarak' => '12',
                    'harga' => 400000,
                    'kuota' => 120,
                ],
                [
                    'nama_kategori' => '25K',
                    'jarak' => '25',
                    'harga' => 750000,
                    'kuota' => 60,
                ],
            ],
        ]);

        $response->assertRedirect(route('organizer.events.index'));

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'nama_event' => 'Merbabu Trail Updated',
        ]);

        $this->assertDatabaseHas('event_categories', [
            'id' => $category->id,
            'nama_kategori' => '12K',
            'jarak' => '12',
            'harga' => 400000,
            'kuota' => 120,
            'kuota_tersedia' => 100,
        ]);

        $this->assertDatabaseHas('event_categories', [
            'event_id' => $event->id,
            'nama_kategori' => '25K',
            'jarak' => '25',
            'harga' => 750000,
            'kuota' => 60,
            'kuota_tersedia' => 60,
        ]);
    }
}
