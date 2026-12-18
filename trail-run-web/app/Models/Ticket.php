<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'kode_tiket',
        'qr_token',
        'status',
        'tanggal_terbit',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function checkIns()
    {
        return $this->hasMany(CheckIn::class);
    }
}
