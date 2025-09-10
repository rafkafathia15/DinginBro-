<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'nama',
    'telepon',
    'lokasi',
    'layanan_id',
    'teknisi_id', // WAJIB ADA
    'jadwal',
    'pembayaran',
    'pesan',
    'status',
    'harga',
];


    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function teknisi() 
    {
     return $this->belongsTo(Teknisi::class);
    }
  

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
