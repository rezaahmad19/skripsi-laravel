<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\RiwayatServis;
use App\Services\PrediksiServisService;

class DataBengkelSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan data uji coba sebelumnya agar bersih (akun admin tetap aman)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('prediksis')->truncate();
        DB::table('riwayat_servis')->truncate();
        DB::table('kendaraans')->truncate();
        DB::table('pelanggans')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $records = [
            ['ANDIK', 'Supra X 125', 'Honda Bebek', 'S 4675 OCH', '2025-09-01', 42500, 'Servis Heavy / Overhaul'],
            ['DAYAT', 'Suzuki Smash', 'Honda Bebek', 'S 6621 OBJ', '2023-12-01', 38000, 'Servis Heavy / Overhaul'],
            ['DIKI', 'Vega R', 'Honda Bebek', 'W 4012 ZY', '2025-11-15', 8400, 'Servis Rutin + Oli'],
            ['EKO', 'Beat Streat', 'Honda Matic', 'S 5163 OBB', '2023-12-18', 12500, 'Servis Rutin + Filter Udara'],
            ['EKO', 'Beat Streat', 'Honda Matic', 'S 5163 OBB', '2025-01-08', 24600, 'Servis Rutin + Oli'],
            ['EVI', 'Vario Techno 110', 'Honda Matic', 'S 3059 WI', '2024-09-22', 15500, 'Servis CVT'],
            ['GIMAN', 'Supra fit', 'Honda Bebek', 'S 5404 OBI', '2025-05-20', 22300, 'Ganti Chain Set / Rantai'],
            ['IRMA', 'Scoopy Prestige', 'Honda Matic', 'S 6815 YD', '2024-04-08', 5200, 'Servis Rutin + Oli'],
            ['IRMA', 'Scoopy Prestige', 'Honda Matic', 'S 6815 YD', '2025-05-02', 10800, 'Servis Rutin + Oli'],
            ['JAROT', 'Supra x 110', 'Honda Bebek', 'S 2382 OAP', '2023-04-12', 10300, 'Ganti Kanvas Rem'],
            ['JAROT', 'Supra x 110', 'Honda Bebek', 'S 2382 OAP', '2024-01-10', 15100, 'Servis Rutin + Oli'],
            ['JAROT', 'Supra x 110', 'Honda Bebek', 'S 2382 OAP', '2024-11-03', 20400, 'Ganti Ban Depan'],
            ['JOHAN', 'Vario 160', 'Honda Matic', 'S 6419 ODH', '2023-05-18', 6000, 'Servis Rutin + Oli'],
            ['JOHAN', 'Vario 160', 'Honda Matic', 'S 6419 ODH', '2023-10-11', 7800, 'Servis Rutin + Oli'],
            ['JOHAN', 'Vario 160', 'Honda Matic', 'S 6419 ODH', '2024-10-12', 9100, 'Servis Rutin + Oli'],
            ['LASIPA', 'Beat 2019', 'Honda Matic', 'S 4434 OBY', '2023-03-20', 12000, 'Tune Up + ganti filter udara'],
            ['LASIPA', 'Beat 2019', 'Honda Matic', 'S 4434 OBY', '2023-11-05', 18400, 'Servis CVT + Ganti Belt'],
            ['LASIPA', 'Beat 2019', 'Honda Matic', 'S 4434 OBY', '2024-06-20', 24600, 'Servis Rutin + Ganti Oli'],
            ['LASIPA', 'Beat 2019', 'Honda Matic', 'S 4434 OBY', '2025-10-20', 31000, 'Ganti Ban Depan/Belakang'],
            ['LUTFI', 'Honda Astrea', 'Honda Bebek', 'S 5334 OCX', '2024-05-15', 12000, 'Servis Heavy / Overhaul'],
            ['LUTFI', 'Honda Astrea', 'Honda Bebek', 'S 5334 OCX', '2025-03-05', 20900, 'Servis Rutin + Oli'],
            ['MISKAN', 'Mio J', 'Honda Matic', 'S 3720 0AM', '2025-08-05', 16200, 'Servis CVT'],
            ['MUJI', 'Revo', 'Honda Bebek', 'S 3757 OY', '2024-01-25', 6100, 'Servis Rutin + Oli'],
            ['MUJI', 'Revo', 'Honda Bebek', 'S 3757 OY', '2024-07-10', 10300, 'Tune Up + Ganti Oli'],
            ['MUJI', 'Revo', 'Honda Bebek', 'S 3757 OY', '2025-04-10', 14000, 'Ganti Ban Belakang'],
            ['RINA', 'Scoopy', 'Honda Matic', 'L 3231 MK', '2026-01-10', 21600, 'Tune Up + Ganti Busi'],
            ['ROZI', 'Beat 2021', 'Honda Matic', 'S 3168 OBD', '2023-03-05', 4500, 'Servis Rutin + Oli'],
            ['ROZI', 'Beat 2021', 'Honda Matic', 'S 3168 OBD', '2023-09-20', 8200, 'Servis CVT + Ganti Roller'],
            ['ROZI', 'Beat 2021', 'Honda Matic', 'S 3168 OBD', '2024-04-28', 12000, 'Servis Rutin + Ganti Busi'],
            ['ROZI', 'Beat 2021', 'Honda Matic', 'S 3168 OBD', '2024-09-05', 16600, 'Servis Rutin + Oli'],
            ['ROZI', 'Beat 2021', 'Honda Matic', 'S 3168 OBD', '2025-06-15', 23200, 'Servis Rutin + Servis filter udara'],
            ['SIGIT', 'Vega R', 'Honda Bebek', 'S 5221 ODA', '2023-09-02', 18000, 'Ganti Aki'],
            ['SINTA', 'Vario 150', 'Honda Matic', 'S 4559 ODC', '2023-02-10', 8100, 'Servis Rutin + Oli'],
            ['SINTA', 'Vario 150', 'Honda Matic', 'S 4559 ODC', '2023-08-15', 13500, 'Servis CVT'],
            ['SINTA', 'Vario 150', 'Honda Matic', 'S 4559 ODC', '2024-03-02', 19200, 'Servis Rutin + Ganti Busi'],
            ['SINTA', 'Vario 150', 'Honda Matic', 'S 4559 ODC', '2024-11-20', 22300, 'Tune Up + Ganti Oli'],
            ['SINTA', 'Vario 150', 'Honda Matic', 'S 4559 ODC', '2025-02-14', 26000, 'Servis CVT + Roller'],
            ['SULIS', 'Vario ESP', 'Honda Matic', 'S 2341 OG', '2023-07-10', 9200, 'Servis Rutin + Oli'],
            ['SULIS', 'Vario ESP', 'Honda Matic', 'S 2341 OG', '2024-03-20', 13500, 'Ganti Kanvas Rem'],
            ['SULIS', 'Vario ESP', 'Honda Matic', 'S 2341 OG', '2024-12-10', 17800, 'Servis Rutin + Ganti Busi'],
            ['SUPRI', 'Vario 150', 'Honda Matic', 'N 3413 WES', '2026-02-05', 13100, 'Servis Rutin + Oli'],
            ['SUTIK', 'Beat 2019', 'Honda Matic', 'S 4622 OCZ', '2024-08-01', 22400, 'Ganti Aki + Kelistrikan'],
            ['SUTIK', 'Beat 2019', 'Honda Matic', 'S 4622 OCZ', '2025-03-22', 24100, 'Tune Up'],
            ['TAUFIK', 'Supra X 125 FI', 'Honda Bebek', 'S 2504 OH', '2024-06-02', 11000, 'Servis Rutin + Oli'],
            ['TAUFIK', 'Supra X 125 FI', 'Honda Bebek', 'S 2504 OH', '2025-07-10', 18800, 'Servis Rutin + Oli'],
            ['YANTO', 'Honda Blade', 'Honda Bebek', 'S 3050 OAV', '2024-02-14', 14800, 'Ganti Ban Belakang'],
            ['YOGI', 'Supra X 125', 'Honda Bebek', 'S 4872 OCL', '2023-01-15', 5200, 'Servis Rutin + Oli'],
            ['YOGI', 'Supra X 125', 'Honda Bebek', 'S 4872 OCL', '2023-06-22', 8800, 'Ganti Ban Depan/Belakang'],
            ['YOGI', 'Supra X 125', 'Honda Bebek', 'S 4872 OCL', '2024-08-15', 17000, 'Servis aki + ganti dinamo'],
            ['YOGI', 'Supra X 125', 'Honda Bebek', 'S 4872 OCL', '2026-05-19', 23700, 'Ganti Kanvas Rem'],
        ];

        $service = new PrediksiServisService();
        $kendaraanDiproses = [];

        foreach ($records as $row) {
            $pelanggan = Pelanggan::firstOrCreate([
                'nama' => $row[0],
            ]);

            $kendaraan = Kendaraan::firstOrCreate(
                ['no_polisi' => $row[3]],
                [
                    'id_pelanggan'    => $pelanggan->id_pelanggan,
                    'jenis_kendaraan' => $row[1],
                    'kategori_motor'  => $row[2],
                ]
            );

            RiwayatServis::create([
                'id_kendaraan'   => $kendaraan->id_kendaraan,
                'tanggal_servis' => $row[4],
                'kilometer'      => $row[5],
                'jenis_servis'   => $row[6],
            ]);

            $kendaraanDiproses[$kendaraan->id_kendaraan] = $kendaraan;
        }

        // Hitung Regresi Linear & Rule Base untuk seluruh 23 kendaraan
        foreach ($kendaraanDiproses as $k) {
            $service->prosesDeteksi($k);
        }
    }
}
