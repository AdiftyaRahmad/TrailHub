<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Ticket;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $event1 = Event::create([
            'title' => 'Bromo Tengger Semeru Ultra 2026',
            'description' => 'Lomba lari lintas alam (trail run) bergengsi di kawasan Taman Nasional Bromo Tengger Semeru. Rasakan sensasi berlari melintasi lautan pasir dan padang savana.',
            'date' => Carbon::now()->addMonths(2)->format('Y-m-d H:i:s'),
            'location' => 'Taman Nasional Bromo Tengger Semeru, Jawa Timur',
            'image_url' => 'https://images.unsplash.com/photo-1541625602330-2277a4c4618c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'status' => 'upcoming',
        ]);

        Ticket::create([
            'event_id' => $event1->id,
            'name' => '10K Fun Trail',
            'description' => 'Cocok untuk pemula. Rute melintasi lautan pasir dengan sedikit elevasi bukit.',
            'price' => 250000.00,
            'capacity' => 100,
        ]);

        Ticket::create([
            'event_id' => $event1->id,
            'name' => '30K Half Ultra',
            'description' => 'Kategori menantang dengan kombinasi padang savana dan rute menanjak ke arah Ranu Kumbolo.',
            'price' => 500000.00,
            'capacity' => 50,
        ]);

        $event2 = Event::create([
            'title' => 'Rinjani 100 Ultra 2026',
            'description' => 'Salah satu balapan lari ekstrem paling berat dan indah di Asia Tenggara. Buktikan ketangguhan fisik dan mental Anda.',
            'date' => Carbon::now()->addMonths(5)->format('Y-m-d H:i:s'),
            'location' => 'Gunung Rinjani, Lombok, NTB',
            'image_url' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'status' => 'upcoming',
        ]);

        Ticket::create([
            'event_id' => $event2->id,
            'name' => '36K Rinjani',
            'description' => 'Rute hingga ke Plawangan Sembalun dan kembali. Ekstrem dan menantang.',
            'price' => 750000.00,
            'capacity' => 200,
        ]);
    }
}
