<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'petugas_id',
        'waktu_scan',
        'status',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function officerUser()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
