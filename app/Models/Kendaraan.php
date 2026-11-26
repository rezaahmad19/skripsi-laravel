<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraans';
    protected $primaryKey = 'id_kendaraan';
    protected $fillable = [
        'id_pelanggan',
        'jenis_kendaraan',
        'kategori_motor',
        'no_polisi',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function riwayatServis()
    {
        return $this->hasMany(RiwayatServis::class, 'id_kendaraan', 'id_kendaraan')
            ->orderBy('tanggal_servis', 'asc');
    }

    public function prediksis()
    {
        return $this->hasMany(Prediksi::class, 'id_kendaraan', 'id_kendaraan');
    }
}
