<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organizer extends Model
{
    protected $fillable = [
        'user_id',
        'nama_organizer',
        'logo',
        'deskripsi',
        'kontak',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function officers()
    {
        return $this->hasMany(Officer::class);
    }
}
