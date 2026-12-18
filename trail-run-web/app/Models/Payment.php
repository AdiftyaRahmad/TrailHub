<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'invoice',
        'metode_pembayaran',
        'jumlah',
        'status',
        'paid_at',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
