<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'nama',
        'hubungan',
        'no_hp',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
