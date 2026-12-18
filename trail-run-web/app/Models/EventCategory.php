<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'nama_kategori',
        'jarak',
        'harga',
        'harga_wna',
        'kuota',
        'kuota_tersedia',
        'start_time',
        'elevation_gain',
        'cut_off_time',
        'qualifications',
        'race_inclusions',
        'jersey_image',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
