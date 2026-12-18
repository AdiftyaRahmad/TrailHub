<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Organizer;
use App\Models\Event;
use App\Models\EventCategory;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::firstOrCreate(['email' => 'admin@trailhub.com'], [
            'name' => 'Admin Super',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 2. Create Organizer User
        $orgUser = User::firstOrCreate(['email' => 'organizer@trailhub.com'], [
            'name' => 'Mountain Goat Organizer',
            'password' => Hash::make('password'),
            'role' => 'organizer',
            'status' => 'active',
        ]);

        $organizer = Organizer::firstOrCreate(['user_id' => $orgUser->id], [
            'nama_organizer' => 'Mountain Goat Events',
            'deskripsi' => 'Penyelenggara event lari lintas alam terbaik di Indonesia.',
            'kontak' => '08123456789',
            'status' => 'active',
        ]);

        // 3. Create Regular User
        User::firstOrCreate(['email' => 'user@trailhub.com'], [
            'name' => 'John Doe Runner',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        // 4. Create Officer User
        $officerUser = User::firstOrCreate(['email' => 'officer@trailhub.com'], [
            'name' => 'Petugas Checkin 1',
            'password' => Hash::make('password'),
            'role' => 'officer',
            'status' => 'active',
        ]);

        \App\Models\Officer::firstOrCreate([
            'organizer_id' => $organizer->id,
            'user_id' => $officerUser->id,
        ]);

        // 5. Create Event: Rinjani 100 (Fonesport Reference)
        $rinjaniEvent = Event::create([
            'organizer_id' => $organizer->id,
            'nama_event' => 'Rinjani 100 Challenge',
            'deskripsi' => 'Rinjani 100 adalah salah satu event ultra trail paling menantang di Asia Tenggara yang diselenggarakan oleh F-One Sport (Fonesport Ultra Nusantara). Peserta diajak melintasi keindahan vulkanik Gunung Rinjani, Danau Segara Anak, dan Jalur Sembalun dengan medan ekstrem.',
            'lokasi' => 'Sembalun, Lombok, Nusa Tenggara Barat',
            'alamat' => 'Taman Nasional Gunung Rinjani, Sembalun East Lombok',
            'tanggal_mulai' => now()->addDays(45),
            'tanggal_selesai' => now()->addDays(48),
            'banner' => 'images/rinjani.jpg',
            'status' => 'published',
        ]);

        // Category 1: 27K
        EventCategory::create([
            'event_id' => $rinjaniEvent->id,
            'nama_kategori' => '27K',
            'jarak' => '27',
            'harga' => 1050000,
            'harga_wna' => 1400000,
            'kuota' => 300,
            'kuota_tersedia' => 300,
            'start_time' => '06:00',
            'elevation_gain' => '1350 M',
            'cut_off_time' => '9 Hours',
            'qualifications' => 'Penyelesaian sertifikat trail race 15K+ atau kondisi fisik sehat prima',
            'race_inclusions' => 'BIB Number, Race Jersey, Finisher Medal, E-Certificate, Refreshment Points, Insurance Coverage',
        ]);

        // Category 2: 36K
        EventCategory::create([
            'event_id' => $rinjaniEvent->id,
            'nama_kategori' => '36K',
            'jarak' => '36',
            'harga' => 1250000,
            'harga_wna' => 1650000,
            'kuota' => 250,
            'kuota_tersedia' => 250,
            'start_time' => '05:00',
            'elevation_gain' => '2100 M',
            'cut_off_time' => '11 Hours',
            'qualifications' => 'Finisher Trail Race 21K+ atau Road Marathon 42K',
            'race_inclusions' => 'BIB Number, Race Jersey, Finisher Medal, Finisher T-Shirt, E-Certificate, Refreshment Points',
        ]);

        // Category 3: 60K
        EventCategory::create([
            'event_id' => $rinjaniEvent->id,
            'nama_kategori' => '60K',
            'jarak' => '60',
            'harga' => 1850000,
            'harga_wna' => 2300000,
            'kuota' => 150,
            'kuota_tersedia' => 150,
            'start_time' => '00:00',
            'elevation_gain' => '3950 M',
            'cut_off_time' => '18 Hours',
            'qualifications' => 'Official Finisher Trail Race minimal 30K atau Road Marathon 42K dalam 12 bulan terakhir',
            'race_inclusions' => 'BIB Number dengan Tracking Chip, Official Race Jersey, Finisher Medal, Finisher Tee, Hot Meal Points, E-Certificate',
        ]);

        // Category 4: 100K Ultra
        EventCategory::create([
            'event_id' => $rinjaniEvent->id,
            'nama_kategori' => '100K Ultra',
            'jarak' => '100',
            'harga' => 2150000,
            'harga_wna' => 2800000,
            'kuota' => 100,
            'kuota_tersedia' => 100,
            'start_time' => '23:00',
            'elevation_gain' => '6800 M',
            'cut_off_time' => '32 Hours',
            'qualifications' => 'Wajib pernah finish minimal Rinjani 100 (60K/75K) atau Ultra Trail Race 50K+ resmi',
            'race_inclusions' => 'BIB Number dengan GPS Tracker, Official Race Jersey, Premium Finisher Medal, Finisher Jacket, Hot Meal Points, E-Certificate',
        ]);
    }
}


