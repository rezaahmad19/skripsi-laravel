<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediksi extends Model
{
    protected $table = 'prediksis';
    protected $primaryKey = 'id_prediksi';
    protected $fillable = [
        'id_kendaraan',
        'model',
        'koefisien_a',
        'koefisien_b',
        'nilai_prediksi',
        'status',
        'deteksi_kerusakan',
        'tanggal_dihitung',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }
}
