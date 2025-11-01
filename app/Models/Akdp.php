<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Akdp extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model.
     *
     * @var string
     */
    protected $table = 'akdp';

    /**
     * Atribut yang dapat diisi (mass assignable).
     *
     * @var array
     */
    protected $fillable = [
        'bus_shuttle',
        'tujuan',
        'tarif',
        'waktu_kedatangan',
        'waktu_keberangkatan',
        'kontak_po',
        'nama_po',
        'keterangan',
    ];

    /**
     * Atribut yang harus dikonversi.
     *
     * @var array
     */
    protected $casts = [
        'tarif' => 'decimal:2',
        // Waktu kedatangan dan keberangkatan tidak di-cast
    ];

    /**
     * Accessor untuk format waktu kedatangan
     */
    public function getFormattedWaktuKedatanganAttribute()
    {
        return $this->waktu_kedatangan ?? '-';
    }

    /**
     * Accessor untuk format waktu keberangkatan
     */
    public function getFormattedWaktuKeberangkatanAttribute()
    {
        return $this->waktu_keberangkatan ?? '-';
    }
}
