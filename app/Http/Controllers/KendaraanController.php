<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::with(['pelanggan', 'prediksis'])->latest()->get();
        return view('kendaraan.index', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan'  => 'required|string|max:191',
            'jenis_kendaraan' => 'required|string|max:191',
            'kategori_motor'  => 'required|in:Honda Matic,Honda Bebek',
            'no_polisi'       => 'required|string|max:50|unique:kendaraans,no_polisi',
        ]);

        $pelanggan = Pelanggan::firstOrCreate([
            'nama' => $request->nama_pelanggan,
        ]);

        Kendaraan::create([
            'id_pelanggan'    => $pelanggan->id_pelanggan,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'kategori_motor'  => $request->kategori_motor,
            'no_polisi'       => strtoupper($request->no_polisi),
        ]);

        return redirect()->route('kendaraan.index')->with('success', 'Data pelanggan & kendaraan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $request->validate([
            'nama_pelanggan'  => 'required|string|max:191',
            'jenis_kendaraan' => 'required|string|max:191',
            'kategori_motor'  => 'required|in:Honda Matic,Honda Bebek',
            'no_polisi'       => 'required|string|max:50|unique:kendaraans,no_polisi,' . $kendaraan->id_kendaraan . ',id_kendaraan',
        ]);

        $kendaraan->pelanggan->update(['nama' => $request->nama_pelanggan]);
        $kendaraan->update([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'kategori_motor'  => $request->kategori_motor,
            'no_polisi'       => strtoupper($request->no_polisi),
        ]);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $idPelanggan = $kendaraan->id_pelanggan;

        // Hapus seluruh prediksi & riwayat servis milik kendaraan ini
        $kendaraan->prediksis()->delete();
        $kendaraan->riwayatServis()->delete();
        $kendaraan->delete();

        // Hapus data pelanggan jika sudah tidak memiliki kendaraan lain
        $sisaKendaraan = Kendaraan::where('id_pelanggan', $idPelanggan)->count();
        if ($sisaKendaraan === 0) {
            \App\Models\Pelanggan::where('id_pelanggan', $idPelanggan)->delete();
        }

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan beserta riwayat servis dan prediksinya berhasil dihapus.');
    }
}
