<?php

namespace App\Models;

use App\Models\HalteBrt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JadwalBrt extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan model ini
     *
     * @var string
     */
    protected $table = 'jadwal_brt';

    /**
     * Atribut yang dapat diisi (mass assignable)
     *
     * @var array
     */
    protected $fillable = [
        'halte_id',
        'nomor_bus',
        'nomor_rute',
        'waktu',
    ];

    /**
     * Atribut yang harus diubah ke tipe data tertentu
     *
     * @var array
     */
    protected $casts = [
        'waktu' => 'datetime',
    ];

    /**
     * Relasi ke halte BRT
     *
     * @return BelongsTo
     */
    public function halte(): BelongsTo
    {
        return $this->belongsTo(HalteBrt::class, 'halte_id');
    }

    /**
     * Mendapatkan waktu dalam format yang mudah dibaca
     *
     * @return string
     */
    public function getFormattedWaktuAttribute()
    {
        return $this->waktu ? $this->waktu->format('H:i') : '';
    }
}
