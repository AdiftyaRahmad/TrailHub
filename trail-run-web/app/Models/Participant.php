<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'nama_lengkap',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_identitas',
        'no_hp',
        'ukuran_jersey',
        'golongan_darah',
        'pengalaman_trail',
        'riwayat_penyakit',
        'catatan_medis',
        'alamat',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
