<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\RiwayatServis;
use App\Services\PrediksiServisService;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin Bengkel Malik (untuk Login)
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin Bengkel Malik',
                'email'    => 'admin@bengkelmalik.test',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        // 2. Buat Data Pelanggan & Kendaraan Ilustrasi (Sesuai Bab III)
        $pelanggan = Pelanggan::create([
            'nama' => 'Andi Wijaya',
        ]);

        $kendaraan = Kendaraan::create([
            'id_pelanggan'    => $pelanggan->id_pelanggan,
            'jenis_kendaraan' => 'Honda Beat',
            'kategori_motor'  => 'Honda Matic',
            'no_polisi'       => 'S 5188 KD',
        ]);

        // 3. Masukkan 4 Riwayat Servis Ilustrasi (Tabel 3.3 & 3.4 Bab III)
        $dataServis = [
            ['tanggal_servis' => '2026-03-08', 'kilometer' => 2000, 'jenis_servis' => 'Servis Rutin + Oli'],
            ['tanggal_servis' => '2026-05-09', 'kilometer' => 4200, 'jenis_servis' => 'Servis Rutin + Oli'],
            ['tanggal_servis' => '2026-07-03', 'kilometer' => 6100, 'jenis_servis' => 'Servis Ringan'],
            ['tanggal_servis' => '2026-09-10', 'kilometer' => 8300, 'jenis_servis' => 'Servis Rutin + Oli'],
        ];

        foreach ($dataServis as $servis) {
            RiwayatServis::create([
                'id_kendaraan'   => $kendaraan->id_kendaraan,
                'tanggal_servis' => $servis['tanggal_servis'],
                'kilometer'      => $servis['kilometer'],
                'jenis_servis'   => $servis['jenis_servis'],
            ]);
        }

        // 4. Jalankan otomatis perhitungan Regresi Linear & Rule Base
        $service = new PrediksiServisService();
        $service->prosesDeteksi($kendaraan);
    }
}
