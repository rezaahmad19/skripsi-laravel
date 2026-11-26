@extends('layouts.bengkel')

@section('title', 'Laporan Deteksi Dini Servis - Bengkel Malik')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-[#0B3C5D]">Laporan Rekapitulasi Deteksi Dini Servis</h1>
        <p class="text-sm text-gray-600">Laporan lengkap hasil prediksi Regresi Linear dan rekomendasi perawatan komponen seluruh kendaraan.</p>
    </div>

    <button onclick="window.print()" class="px-4 py-2.5 bg-[#0B3C5D] hover:bg-[#082B44] text-white font-semibold text-sm rounded-lg shadow no-print">
        Cetak / Simpan PDF
    </button>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs sm:text-sm text-left">
            <thead class="bg-[#0B3C5D] text-white">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Kendaraan & Nopol</th>
                    <th class="px-4 py-3">Jml Servis</th>
                    <th class="px-4 py-3">Prediksi KM</th>
                    <th class="px-4 py-3">Prediksi Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Deteksi Komponen (Rule Base)</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($kendaraans as $i => $k)
                @php
                $predKm = $k->prediksis->where('model', 'kilometer')->first();
                $predTgl = $k->prediksis->where('model', 'tanggal')->first();
                @endphp
                <tr class="align-top hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium">{{ $k->pelanggan->nama }}</td>
                    <td class="px-4 py-3">
                        <div class="font-semibold">{{ $k->jenis_kendaraan }}</div>
                        <div class="text-xs text-gray-500">{{ $k->kategori_motor }} | {{ $k->no_polisi }}</div>
                    </td>
                    <td class="px-4 py-3 text-center">{{ $k->riwayatServis->count() }}x</td>
                    <td class="px-4 py-3 font-semibold">
                        {{ $predKm ? number_format((int)$predKm->nilai_prediksi, 0, ',', '.') . ' km' : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $predTgl ? \Carbon\Carbon::parse($predTgl->nilai_prediksi)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="px-4 py-3 uppercase font-bold text-xs">
                        {{ $predTgl->status ?? '-' }}
                    </td>
                    <td class="px-4 py-3 text-xs space-y-1">
                        @if ($predKm && $predKm->deteksi_kerusakan)
                        @foreach (explode("\n", $predKm->deteksi_kerusakan) as $baris)
                        <div>• {{ $baris }}</div>
                        @endforeach
                        @else
                        -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">Tidak ada data laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection