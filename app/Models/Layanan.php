<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'gambar',
        'harga',
        'status',
    ];

    public function teknisis()
{
    return $this->belongsToMany(Teknisi::class, 'teknisi_layanan', 'layanan_id', 'teknisi_id');
}

}
