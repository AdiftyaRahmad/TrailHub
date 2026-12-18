<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'nama_event',
        'deskripsi',
        'banner',
        'lokasi',
        'alamat',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }

    public function categories()
    {
        return $this->hasMany(EventCategory::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Resolve event banner URL whether stored as a public path, storage path, or external URL.
     */
    public function getBannerUrlAttribute(): string
    {
        if (! $this->banner) {
            return asset('images/rinjani.jpg');
        }

        if (str_starts_with($this->banner, 'http://') || str_starts_with($this->banner, 'https://')) {
            return $this->banner;
        }

        if (str_starts_with($this->banner, 'images/')) {
            return asset($this->banner);
        }

        return asset('storage/' . ltrim($this->banner, '/'));
    }
}
