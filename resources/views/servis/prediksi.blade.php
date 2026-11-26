@extends('layouts.bengkel')

@section('title', 'Hitung Prediksi Servis - Bengkel Malik')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#0B3C5D]">Prediksi Jadwal Servis (Regresi Linear)</h1>
        <p class="text-sm text-gray-600">Pilih kendaraan dan rentang riwayat servis untuk menghitung estimasi kilometer, tanggal berikutnya, serta deteksi komponen.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <form method="POST" action="{{ route('prediksi.hitung') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kendaraan</label>
                <select name="id_kendaraan" required
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
                    <option value="">-- Pilih Kendaraan Pelanggan --</option>
                    @foreach ($kendaraans as $k)
                    <option value="{{ $k->id_kendaraan }}">
                        {{ $k->no_polisi }} - {{ $k->jenis_kendaraan }} ({{ $k->kategori_motor }}) — {{ $k->pelanggan->nama }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-xs font-semibold text-[#0B3C5D] mb-3">Filter Rentang Tanggal Riwayat (Opsional — Kosongkan untuk menghitung seluruh riwayat)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <input type="date" name="tanggal_sampai"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                    </div>
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 bg-[#0B3C5D] hover:bg-[#082B44] text-white font-semibold rounded-lg text-sm shadow transition">
                Jalankan Perhitungan Regresi Linear & Rule Base
            </button>
        </form>
    </div>
</div>
@endsection