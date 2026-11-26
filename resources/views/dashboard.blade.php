@extends('layouts.bengkel')

@section('title', 'Dashboard - Bengkel Malik')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#0B3C5D]">Dashboard Monitoring Servis</h1>
    <p class="text-sm text-gray-600">Ringkasan status jadwal servis berkala dan peringatan dini komponen kendaraan.</p>
</div>

<!-- 3 Kartu Ringkasan Status -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-red-600">
        <p class="text-xs font-semibold text-gray-500 uppercase">Terlambat Servis</p>
        <p class="text-3xl font-bold text-red-600 mt-1">{{ $jumlahTerlambat }}</p>
        <p class="text-xs text-gray-400 mt-1">Melewati estimasi tanggal servis</p>
    </div>

    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-yellow-500">
        <p class="text-xs font-semibold text-gray-500 uppercase">Segera Servis (&le; 14 Hari)</p>
        <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $jumlahSegera }}</p>
        <p class="text-xs text-gray-400 mt-1">Mendekati jadwal servis berkala</p>
    </div>

    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-600">
        <p class="text-xs font-semibold text-gray-500 uppercase">Belum Waktunya</p>
        <p class="text-3xl font-bold text-green-600 mt-1">{{ $jumlahBelumWaktunya }}</p>
        <p class="text-xs text-gray-400 mt-1">Masih dalam batas aman pemakaian</p>
    </div>
</div>

<!-- Bar Pencarian & Filter Status -->
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <input type="text" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari nama pelanggan, no. polisi (misal: S 4559 ODC), atau tipe motor..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#0B3C5D] focus:border-[#0B3C5D] outline-none">
        </div>

        <div class="sm:w-52">
            <select name="status"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#0B3C5D] outline-none bg-white">
                <option value="">-- Semua Status --</option>
                <option value="terlambat" {{ ($statusFilter ?? '') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                <option value="segera servis" {{ ($statusFilter ?? '') === 'segera servis' ? 'selected' : '' }}>Segera Servis</option>
                <option value="belum waktunya" {{ ($statusFilter ?? '') === 'belum waktunya' ? 'selected' : '' }}>Belum Waktunya</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                class="px-5 py-2 bg-[#0B3C5D] hover:bg-[#082B44] text-white font-semibold text-sm rounded-lg transition">
                Cari
            </button>
            @if (!empty($search) || !empty($statusFilter))
            <a href="{{ route('dashboard') }}"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold text-sm rounded-lg transition">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

<!-- Daftar Kendaraan Terurut Prioritas -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 bg-[#0B3C5D] text-white flex flex-wrap justify-between items-center gap-2">
        <h2 class="font-semibold">
            Daftar Prioritas Jadwal Servis Kendaraan ({{ $daftarKendaraan->count() }} Data)
        </h2>
        <a href="{{ route('servis.create') }}" class="text-xs bg-yellow-400 text-[#0B3C5D] font-bold px-3 py-1.5 rounded-lg hover:bg-yellow-300">
            + Input Servis Baru
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 border-b">
                <tr>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Kendaraan & Kategori</th>
                    <th class="px-4 py-3">No. Polisi</th>
                    <th class="px-4 py-3">Prediksi KM</th>
                    <th class="px-4 py-3">Prediksi Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($daftarKendaraan as $item)
                @php
                $predKm = $item->prediksis->where('model', 'kilometer')->first();
                $predTgl = $item->prediksis->where('model', 'tanggal')->first();
                $status = $predTgl->status ?? 'belum dihitung';
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $item->pelanggan->nama }}</td>
                    <td class="px-4 py-3">
                        <div>{{ $item->jenis_kendaraan }}</div>
                        <span class="text-xs px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-medium">{{ $item->kategori_motor }}</span>
                    </td>
                    <td class="px-4 py-3 font-mono font-semibold">{{ $item->no_polisi }}</td>
                    <td class="px-4 py-3 font-semibold">
                        {{ $predKm ? number_format((int)$predKm->nilai_prediksi, 0, ',', '.') . ' km' : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $predTgl ? \Carbon\Carbon::parse($predTgl->nilai_prediksi)->translatedFormat('d M Y') : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        @if ($status === 'terlambat')
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700">TERLAMBAT</span>
                        @elseif ($status === 'segera servis')
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">SEGERA SERVIS</span>
                        @elseif ($status === 'belum waktunya')
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700">BELUM WAKTUNYA</span>
                        @else
                        <span class="px-2.5 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Belum ada riwayat</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('prediksi.detail', $item->id_kendaraan) }}"
                            class="inline-block px-3 py-1.5 bg-[#0B3C5D] text-white text-xs font-semibold rounded-lg hover:bg-[#082B44]">
                            Detail Deteksi
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                        Data kendaraan tidak ditemukan untuk kata kunci tersebut.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection