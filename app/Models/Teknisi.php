<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Teknisi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_teknisi',
        'nama',
        'email',
        'telepon',
        'layanan_id',
        'jam',
        'foto',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($teknisi) {
            if (empty($teknisi->id_teknisi)) {
                $teknisi->id_teknisi = 'TKD-' . strtoupper(Str::random(8));
            }
        });
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }
}
