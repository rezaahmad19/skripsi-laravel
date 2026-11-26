@extends('layouts.bengkel')

@section('title', 'Input Riwayat Servis - Bengkel Malik')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#0B3C5D]">Input Riwayat Servis Kendaraan</h1>
        <p class="text-sm text-gray-600">Setiap pencatatan servis baru otomatis memperbarui perhitungan Regresi Linear dan Rule Base.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <form method="POST" action="{{ route('servis.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kendaraan Pelanggan</label>
                <select name="id_kendaraan" required
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
                    <option value="">-- Pilih No. Polisi / Nama Pelanggan --</option>
                    @foreach ($kendaraans as $k)
                    @php
                    $kmTerakhir = $k->riwayatServis->last()->kilometer ?? 0;
                    @endphp
                    <option value="{{ $k->id_kendaraan }}" {{ old('id_kendaraan') == $k->id_kendaraan ? 'selected' : '' }}>
                        {{ $k->no_polisi }} - {{ $k->jenis_kendaraan }} ({{ $k->pelanggan->nama }}) [KM Terakhir: {{ number_format($kmTerakhir, 0, ',', '.') }} km]
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Servis</label>
                    <input type="date" name="tanggal_servis" value="{{ old('tanggal_servis', date('Y-m-d')) }}" required
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Angka Odometer (Kilometer)</label>
                    <input type="number" name="kilometer" value="{{ old('kilometer') }}" min="0" required
                        placeholder="Contoh: 10400"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Servis / Tindakan yang Dilakukan</label>
                <input type="text" name="jenis_servis" value="{{ old('jenis_servis') }}" required
                    placeholder="Contoh: Servis Rutin + Ganti Oli Mesin + Cek CVT"
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-[#0B3C5D] hover:bg-[#082B44] text-white font-semibold rounded-lg text-sm shadow transition">
                    Simpan & Hitung Prediksi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection