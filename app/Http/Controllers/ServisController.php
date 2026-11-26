<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\RiwayatServis;
use App\Services\PrediksiServisService;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    protected PrediksiServisService $prediksiService;

    public function __construct(PrediksiServisService $prediksiService)
    {
        $this->prediksiService = $prediksiService;
    }

    // Halaman Input Riwayat Servis (Gambar 3.10)
    public function create()
    {
        $kendaraans = Kendaraan::with(['pelanggan', 'riwayatServis'])->get();
        return view('servis.create', compact('kendaraans'));
    }

    // Simpan Riwayat Servis & Jalankan Regresi + Rule Base
    public function store(Request $request)
    {
        $request->validate([
            'id_kendaraan'   => 'required|exists:kendaraans,id_kendaraan',
            'tanggal_servis' => 'required|date',
            'kilometer'      => 'required|integer|min:0',
            'jenis_servis'   => 'required|string|max:191',
        ]);

        RiwayatServis::create([
            'id_kendaraan'   => $request->id_kendaraan,
            'tanggal_servis' => $request->tanggal_servis,
            'kilometer'      => $request->kilometer,
            'jenis_servis'   => $request->jenis_servis,
        ]);

        $kendaraan = Kendaraan::findOrFail($request->id_kendaraan);
        $this->prediksiService->prosesDeteksi($kendaraan);

        return redirect()->route('prediksi.detail', $kendaraan->id_kendaraan)
            ->with('success', 'Riwayat servis disimpan dan hasil deteksi berhasil diperbarui.');
    }

    // Halaman Prediksi Manual dengan Rentang Tanggal (Gambar 3.11)
    public function formPrediksi()
    {
        $kendaraans = Kendaraan::with('pelanggan')->get();
        return view('servis.prediksi', compact('kendaraans'));
    }

    // Proses Prediksi dari Halaman Prediksi
    public function hitungPrediksi(Request $request)
    {
        $request->validate([
            'id_kendaraan'   => 'required|exists:kendaraans,id_kendaraan',
            'tanggal_mulai'  => 'nullable|date',
            'tanggal_sampai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $kendaraan = Kendaraan::findOrFail($request->id_kendaraan);
        $this->prediksiService->prosesDeteksi(
            $kendaraan,
            $request->tanggal_mulai,
            $request->tanggal_sampai
        );

        return redirect()->route('prediksi.detail', $kendaraan->id_kendaraan);
    }

    // Halaman Detail Prediksi (Gambar 3.12)
    public function detailPrediksi($id)
    {
        $kendaraan = Kendaraan::with(['pelanggan', 'riwayatServis', 'prediksis'])->findOrFail($id);
        $prediksiKm = $kendaraan->prediksis->where('model', 'kilometer')->first();
        $prediksiTanggal = $kendaraan->prediksis->where('model', 'tanggal')->first();

        return view('servis.detail', compact('kendaraan', 'prediksiKm', 'prediksiTanggal'));
    }

    // Halaman Laporan Riwayat & Hasil Deteksi (Use Case 6)
    public function laporan()
    {
        $kendaraans = Kendaraan::with(['pelanggan', 'riwayatServis', 'prediksis'])->get();
        return view('laporan.index', compact('kendaraans'));
    }
}
