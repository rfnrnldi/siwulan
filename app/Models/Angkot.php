<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Angkot extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini
     *
     * @var string
     */
    protected $table = 'angkot';

    /**
     * Kolom yang dapat diisi secara massal
     *
     * @var array
     */
    protected $fillable = [
        'kode_trayek',
        'jumlah_angkot',
        'jalur_trayek',
    ];

    /**
     * Aturan validasi untuk data angkot
     *
     * @return array
     */
    public static function rules()
    {
        return [
            'kode_trayek' => 'required|string|max:10',
            'jumlah_angkot' => 'required|string',
            'jalur_trayek' => 'required|string',
        ];
    }

    /**
     * Pesan validasi kustom
     *
     * @return array
     */
    public static function messages()
    {
        return [
            'kode_trayek.required' => 'Kode trayek harus diisi',
            'jumlah_angkot.required' => 'Jumlah angkot harus diisi',
            'jalur_trayek.required' => 'Jalur trayek harus diisi',
        ];
    }
}
