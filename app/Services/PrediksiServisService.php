<?php

namespace App\Services;

use App\Models\Kendaraan;
use App\Models\Prediksi;
use Carbon\Carbon;

class PrediksiServisService
{
    /**
     * Menghitung Regresi Linear (Model Kilometer & Tanggal),
     * menentukan status peringatan, dan mengevaluasi Rule Base R01-R09.
     */
    public function prosesDeteksi(Kendaraan $kendaraan, ?string $tanggalMulai = null, ?string $tanggalSampai = null): array
    {
        $query = $kendaraan->riwayatServis();

        if ($tanggalMulai && $tanggalSampai) {
            $query->whereBetween('tanggal_servis', [$tanggalMulai, $tanggalSampai]);
        }

        $riwayat = $query->orderBy('tanggal_servis', 'asc')->get();
        $n = $riwayat->count();

        if ($n === 0) {
            return [];
        }

        $servisPertama = $riwayat->first();
        $servisTerakhir = $riwayat->last();
        $tanggalPertama = Carbon::parse($servisPertama->tanggal_servis);
        $tanggalTerakhir = Carbon::parse($servisTerakhir->tanggal_servis);

        // Jika n < 2, gunakan interval standar sesuai kategori motor (Tabel 3.9)
        if ($n < 2) {
            $aKm = null;
            $bKm = null;
            $prediksiKm = $servisTerakhir->kilometer + 4000;

            $aHari = null;
            $bHari = null;
            $prediksiTanggal = $tanggalTerakhir->copy()->addDays(60); // Standar 2 bulan
            $selisihBulan = 2;
        } else {
            // n >= 2: Hitung Regresi Linear Sederhana (Rumus 4 - 12)
            $sumX = 0;
            $sumX2 = 0;
            $sumYKm = 0;
            $sumXYKm = 0;
            $sumYHari = 0;
            $sumXYHari = 0;

            foreach ($riwayat as $index => $item) {
                $x = $index + 1;
                $yKm = (float) $item->kilometer;
                $yHari = (float) $tanggalPertama->diffInDays(Carbon::parse($item->tanggal_servis));

                $sumX += $x;
                $sumX2 += ($x * $x);

                $sumYKm += $yKm;
                $sumXYKm += ($x * $yKm);

                $sumYHari += $yHari;
                $sumXYHari += ($x * $yHari);
            }

            $pembagi = ($n * $sumX2) - ($sumX * $sumX);
            $xBerikutnya = $n + 1;

            // 1. Model Kilometer (Rumus 5, 6, 10)
            $bKm = $pembagi != 0 ? (($n * $sumXYKm) - ($sumX * $sumYKm)) / $pembagi : 0;
            $aKm = ($sumYKm - ($bKm * $sumX)) / $n;
            $prediksiKm = (int) round($aKm + ($bKm * $xBerikutnya));

            // 2. Model Tanggal (Rumus 8, 9, 11, 12)
            $bHari = $pembagi != 0 ? (($n * $sumXYHari) - ($sumX * $sumYHari)) / $pembagi : 60;
            $aHari = ($sumYHari - ($bHari * $sumX)) / $n;
            $hHari = (int) round($aHari + ($bHari * $xBerikutnya));

            $prediksiTanggal = $tanggalPertama->copy()->addDays($hHari);
            $selisihBulan = max(1, (int) round($tanggalTerakhir->diffInDays($prediksiTanggal) / 30));
        }

        // 3. Tentukan Status Peringatan (Tabel 3.9)
        $status = $this->tentukanStatus($prediksiTanggal);

        // 4. Evaluasi Rule Base R01 - R09 (Tabel 3.5)
        $pertambahanKm = max(0, $prediksiKm - $servisTerakhir->kilometer);
        $hasilRuleBase = $this->deteksiKomponen(
            $kendaraan->kategori_motor,
            $prediksiKm,
            $pertambahanKm,
            $selisihBulan
        );

        $teksDeteksi = implode("\n", $hasilRuleBase);
        $hariIni = Carbon::now()->toDateString();

        // 5. Simpan/Perbarui ke Tabel Prediksi (Model Kilometer & Model Tanggal)
        $simpanKm = Prediksi::updateOrCreate(
            ['id_kendaraan' => $kendaraan->id_kendaraan, 'model' => 'kilometer'],
            [
                'koefisien_a'       => $aKm !== null ? round($aKm, 2) : null,
                'koefisien_b'       => $bKm !== null ? round($bKm, 2) : null,
                'nilai_prediksi'    => (string) $prediksiKm,
                'status'            => $status,
                'deteksi_kerusakan' => $teksDeteksi,
                'tanggal_dihitung'  => $hariIni,
            ]
        );

        $simpanTanggal = Prediksi::updateOrCreate(
            ['id_kendaraan' => $kendaraan->id_kendaraan, 'model' => 'tanggal'],
            [
                'koefisien_a'       => $aHari !== null ? round($aHari, 2) : null,
                'koefisien_b'       => $bHari !== null ? round($bHari, 2) : null,
                'nilai_prediksi'    => $prediksiTanggal->toDateString(),
                'status'            => $status,
                'deteksi_kerusakan' => $teksDeteksi,
                'tanggal_dihitung'  => $hariIni,
            ]
        );

        return [
            'kilometer' => $simpanKm,
            'tanggal'   => $simpanTanggal,
            'rules'     => $hasilRuleBase,
        ];
    }

    /**
     * Penentuan Status Peringatan (Tabel 3.9)
     */
    public function tentukanStatus(Carbon $tanggalPrediksi, int $ambangHari = 14): string
    {
        $hariIni = Carbon::today();
        $selisihHari = $hariIni->diffInDays($tanggalPrediksi, false);

        if ($selisihHari < 0) {
            return 'terlambat';
        } elseif ($selisihHari <= $ambangHari) {
            return 'segera servis';
        }

        return 'belum waktunya';
    }

    /**
     * Evaluasi Basis Aturan (Rule Base R01 - R09) sesuai Tabel 3.5 Bab III
     */
    public function deteksiKomponen(string $kategoriMotor, int $kmPrediksi, int $pertambahanKm, int $bulanPemakaian): array
    {
        $temuan = [];

        // R01: Umum (Matic & Bebek) - Interval 4.000 km atau >= 2-3 bulan
        if (($kmPrediksi % 4000) <= 1000 || $pertambahanKm >= 4000 || $bulanPemakaian >= 2) {
            $spekOli = ($kategoriMotor === 'Honda Matic') ? 'JASO MB' : 'JASO MA';
            $temuan[] = "[R01] Oli Mesin ({$spekOli}): Potensi penurunan viskositas -> Wajib ganti oli mesin & bersihkan saringan kasa oli.";
        }

        // R02: Umum (Matic & Bebek) - Interval 8.000 km atau >= 6 bulan
        if (($kmPrediksi >= 8000 && ($kmPrediksi % 8000) <= 1500) || $bulanPemakaian >= 6) {
            $temuan[] = "[R02] Busi & Sistem Pengereman: Potensi keausan elektroda busi & kampas rem -> Ganti busi (celah 0,8-0,9 mm) & periksa ketebalan kampas rem.";
        }

        // R03: Umum (Matic & Bebek) - Interval 16.000 km atau >= 12 bulan
        if (($kmPrediksi >= 16000 && ($kmPrediksi % 16000) <= 2000) || $bulanPemakaian >= 12) {
            $temuan[] = "[R03] Elemen Saringan Udara (Air Cleaner): Potensi penyumbatan -> Wajib ganti saringan udara tipe viscous (dilarang disemprot kompresor).";
        }

        // Aturan Khusus Honda Matic (R04 - R06)
        if ($kategoriMotor === 'Honda Matic') {
            // R04: Kelipatan 8.000 km
            if ($kmPrediksi >= 8000 && ($kmPrediksi % 8000) <= 1500) {
                $temuan[] = "[R04] Komponen CVT (Roller, Slide Piece, Kampas Ganda): Potensi keausan & debu CVT -> Bersihkan ruang CVT dan periksa roller serta drive belt.";
            }

            // R05: Kelipatan 12.000 km atau >= 12 bulan
            if (($kmPrediksi >= 12000 && ($kmPrediksi % 12000) <= 1500) || $bulanPemakaian >= 12) {
                $temuan[] = "[R05] Cairan Pendingin (Radiator Coolant) & Oli Gardan: Potensi penurunan volume -> Periksa air radiator pada reserve tank & ganti oli transmisi akhir.";
            }

            // R06: Kelipatan 24.000 km
            if ($kmPrediksi >= 24000 && ($kmPrediksi % 24000) <= 2000) {
                $temuan[] = "[R06] Sabuk Penggerak (Drive Belt / V-Belt): Risiko tinggi keausan/putus -> Wajib ganti satu set V-Belt baru.";
            }
        }

        // Aturan Khusus Honda Bebek (R07 - R09)
        if ($kategoriMotor === 'Honda Bebek') {
            // R07: Pertambahan >= 1.000 km atau setiap kunjungan servis
            if ($pertambahanKm >= 1000) {
                $temuan[] = "[R07] Rantai Roda (Drive Chain): Potensi kekendoran & kekeringan -> Bersihkan, lumasi, dan setel jarak main bebas rantai (25-35 mm).";
            }

            // R08: Kelipatan 12.000 km
            if ($kmPrediksi >= 12000 && ($kmPrediksi % 12000) <= 1500) {
                $temuan[] = "[R08] Sistem Kopling & Gir Rantai: Potensi perubahan jarak main kopling & keausan gir -> Setel kopling & periksa mata gir depan-belakang.";
            }

            // R09: Kelipatan 20.000 km
            if ($kmPrediksi >= 20000 && ($kmPrediksi % 20000) <= 2000) {
                $temuan[] = "[R09] Kampas Kopling (Clutch Disc) & Katup: Potensi selip kopling & penurunan kompresi -> Periksa kampas kopling & setel kerenggangan klep.";
            }
        }

        if (empty($temuan)) {
            $temuan[] = "[Normal] Kondisi komponen masih dalam batas aman pemakaian berkala.";
        }

        return $temuan;
    }
}
