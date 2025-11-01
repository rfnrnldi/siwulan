<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shuttle extends Model
{
    use HasFactory;

    protected $table = 'shuttles';

    protected $fillable = [
        'nama_shuttle',
        'tujuan',
        'waktu_keberangkatan',
        'harga_tiket',
        'kontak_po',
        'ket',
        'alamat'
    ];
}
