<?php

namespace App\Models;

use App\Models\JadwalBrt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HalteBrt extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan model ini
     *
     * @var string
     */
    protected $table = 'halte_brt';

    /**
     * Atribut yang dapat diisi (mass assignable)
     *
     * @var array
     */
    protected $fillable = [
        'nama_jalan',
        'lokasi_pemberhentian_bus',
        'titik_bus_stop_halte',
        'jenis_prasarana',
    ];

    /**
     * Relasi ke jadwal BRT
     *
     * @return HasMany
     */
    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalBrt::class, 'halte_id');
    }

    /**
     * Mendapatkan semua jadwal bus untuk halte ini dikelompokkan berdasarkan bus dan rute
     *
     * @return array
     */
    public function getJadwalMatrix()
    {
        $matrix = [];

        foreach ($this->jadwal as $jadwal) {
            $matrix[$jadwal->nomor_bus][$jadwal->nomor_rute] = $jadwal->waktu;
        }

        return $matrix;
    }
}
