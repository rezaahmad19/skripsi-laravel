<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatServis extends Model
{
    protected $table = 'riwayat_servis';
    protected $primaryKey = 'id_servis';
    protected $fillable = [
        'id_kendaraan',
        'tanggal_servis',
        'kilometer',
        'jenis_servis',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }
}
