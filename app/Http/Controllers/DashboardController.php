<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Prediksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status');

        $query = Kendaraan::with(['pelanggan', 'prediksis']);

        // Filter pencarian berdasarkan Nama Pelanggan, No. Polisi, atau Jenis Kendaraan
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('no_polisi', 'like', "%{$search}%")
                    ->orWhere('jenis_kendaraan', 'like', "%{$search}%")
                    ->orWhere('kategori_motor', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($qPelanggan) use ($search) {
                        $qPelanggan->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan status prediksi (terlambat / segera servis / belum waktunya)
        if (!empty($statusFilter)) {
            $query->whereHas('prediksis', function ($qPrediksi) use ($statusFilter) {
                $qPrediksi->where('model', 'tanggal')
                    ->where('status', $statusFilter);
            });
        }

        $kendaraans = $query->get();

        // Hitung ringkasan status global HANYA untuk kendaraan yang masih aktif
        $prediksiTanggal = Prediksi::where('model', 'tanggal')
            ->whereHas('kendaraan')
            ->get();

        $jumlahTerlambat    = $prediksiTanggal->where('status', 'terlambat')->count();
        $jumlahSegera       = $prediksiTanggal->where('status', 'segera servis')->count();
        $jumlahBelumWaktunya = $prediksiTanggal->where('status', 'belum waktunya')->count();

        // Urutkan kendaraan: terlambat -> segera servis -> belum waktunya
        $urutanStatus = ['terlambat' => 1, 'segera servis' => 2, 'belum waktunya' => 3];
        $daftarKendaraan = $kendaraans->sortBy(function ($item) use ($urutanStatus) {
            $predTgl = $item->prediksis->where('model', 'tanggal')->first();
            $status = $predTgl ? $predTgl->status : 'belum waktunya';
            return $urutanStatus[$status] ?? 4;
        });

        return view('dashboard', compact(
            'daftarKendaraan',
            'jumlahTerlambat',
            'jumlahSegera',
            'jumlahBelumWaktunya',
            'search',
            'statusFilter'
        ));
    }
}
