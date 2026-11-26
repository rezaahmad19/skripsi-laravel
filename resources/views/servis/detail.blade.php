@extends('layouts.bengkel')

@section('title', 'Detail Prediksi ' . $kendaraan->no_polisi . ' - Bengkel Malik')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-[#0B3C5D]">Hasil Deteksi Dini & Analisis Regresi Linear</h1>
        <p class="text-sm text-gray-600">
            Pelanggan: <span class="font-semibold text-gray-800">{{ $kendaraan->pelanggan->nama }}</span> |
            Kendaraan: <span class="font-semibold text-gray-800">{{ $kendaraan->jenis_kendaraan }} ({{ $kendaraan->kategori_motor }})</span> |
            No. Polisi: <span class="font-mono font-bold text-[#0B3C5D]">{{ $kendaraan->no_polisi }}</span>
        </p>
    </div>

    <div class="flex gap-2 no-print">
        <button onclick="window.print()" class="px-4 py-2 bg-yellow-400 hover:bg-yellow-300 text-[#0B3C5D] font-bold text-xs rounded-lg shadow">
            Cetak Hasil Deteksi
        </button>
        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold text-xs rounded-lg">
            Kembali
        </a>
    </div>
</div>

@if ($prediksiKm && $prediksiTanggal)
<!-- Kartu Hasil Prediksi & Persamaan Regresi -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-t-4 border-[#0B3C5D]">
        <p class="text-xs font-semibold text-gray-500 uppercase">Prediksi Kilometer Berikutnya</p>
        <p class="text-2xl font-bold text-[#0B3C5D] mt-1">{{ number_format((int)$prediksiKm->nilai_prediksi, 0, ',', '.') }} km</p>
        <p class="text-xs text-gray-500 mt-2 font-mono">
            Persamaan: Y = {{ $prediksiKm->koefisien_a ?? '-' }} + {{ $prediksiKm->koefisien_b ?? '-' }}X
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-5 border-t-4 border-[#0B3C5D]">
        <p class="text-xs font-semibold text-gray-500 uppercase">Estimasi Tanggal Servis</p>
        <p class="text-2xl font-bold text-[#0B3C5D] mt-1">
            {{ \Carbon\Carbon::parse($prediksiTanggal->nilai_prediksi)->translatedFormat('d F Y') }}
        </p>
        <p class="text-xs text-gray-500 mt-2 font-mono">
            Persamaan: Y = {{ $prediksiTanggal->koefisien_a ?? '-' }} + {{ $prediksiTanggal->koefisien_b ?? '-' }}X
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-5 border-t-4 border-yellow-400">
        <p class="text-xs font-semibold text-gray-500 uppercase">Status Jadwal Servis</p>
        <div class="mt-2">
            @if ($prediksiTanggal->status === 'terlambat')
            <span class="px-3 py-1.5 text-sm font-bold rounded-full bg-red-100 text-red-700">TERLAMBAT SERVIS</span>
            @elseif ($prediksiTanggal->status === 'segera servis')
            <span class="px-3 py-1.5 text-sm font-bold rounded-full bg-yellow-100 text-yellow-800">SEGERA SERVIS</span>
            @else
            <span class="px-3 py-1.5 text-sm font-bold rounded-full bg-green-100 text-green-700">BELUM WAKTUNYA</span>
            @endif
        </div>
        <p class="text-xs text-gray-400 mt-3">Dihitung pada: {{ \Carbon\Carbon::parse($prediksiTanggal->tanggal_dihitung)->format('d/m/Y') }}</p>
    </div>
</div>

<!-- Hasil Deteksi Komponen (Rule Base) -->
<div class="bg-white rounded-xl shadow p-6 mb-6 border-l-4 border-yellow-400">
    <h2 class="font-bold text-[#0B3C5D] text-lg mb-3">Rekomendasi Pemeriksaan Komponen (Rule Base {{ $kendaraan->kategori_motor }})</h2>
    <div class="space-y-2">
        @foreach (explode("\n", $prediksiKm->deteksi_kerusakan) as $rule)
        <div class="p-3 rounded-lg bg-amber-50 border border-amber-200 text-sm text-gray-800">
            {{ $rule }}
        </div>
        @endforeach
    </div>
</div>

@php
$riwayat = $kendaraan->riwayatServis;
$n = $riwayat->count();
$tglAwal = $n > 0 ? \Carbon\Carbon::parse($riwayat->first()->tanggal_servis) : null;

$sumX = 0; $sumX2 = 0;
$sumYkm = 0; $sumXYkm = 0;
$sumYhari = 0; $sumXYhari = 0;
$rowsCalc = [];

foreach ($riwayat as $idx => $item) {
$x = $idx + 1;
$yKm = (int) $item->kilometer;
$yHari = $tglAwal ? $tglAwal->diffInDays(\Carbon\Carbon::parse($item->tanggal_servis)) : 0;

$xyKm = $x * $yKm;
$xyHari = $x * $yHari;
$x2 = $x * $x;

$sumX += $x;
$sumX2 += $x2;
$sumYkm += $yKm;
$sumXYkm += $xyKm;
$sumYhari += $yHari;
$sumXYhari += $xyHari;

$rowsCalc[] = [
'x' => $x,
'tanggal' => \Carbon\Carbon::parse($item->tanggal_servis)->translatedFormat('d M Y'),
'jenis' => $item->jenis_servis,
'yKm' => $yKm,
'xyKm' => $xyKm,
'yHari' => $yHari,
'xyHari' => $xyHari,
'x2' => $x2,
];
}

$penyebut = ($n * $sumX2) - ($sumX * $sumX);
$xNext = $n + 1;
@endphp

<!-- Panel Rincian Perhitungan Matematis (White-Box Verification) -->
<div class="bg-white rounded-xl shadow p-6 mb-6 border-t-4 border-[#0B3C5D]">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <div>
            <h2 class="font-bold text-[#0B3C5D] text-lg">Rincian Perhitungan Matematis Regresi Linear</h2>
            <p class="text-xs text-gray-500">Langkah perhitungan metode Kuadrat Terkecil (Least Square) berdasarkan data historis kendaraan.</p>
        </div>
        <span class="text-xs font-mono bg-blue-50 text-[#0B3C5D] px-3 py-1 rounded-full font-semibold">
            n = {{ $n }} | Target Prediksi X = {{ $xNext }}
        </span>
    </div>

    @if ($n >= 2 && $penyebut != 0)
    @php
    $bKm = (($n * $sumXYkm) - ($sumX * $sumYkm)) / $penyebut;
    $aKm = ($sumYkm - ($bKm * $sumX)) / $n;
    $predKmExact = $aKm + ($bKm * $xNext);

    $bHari = (($n * $sumXYhari) - ($sumX * $sumYhari)) / $penyebut;
    $aHari = ($sumYhari - ($bHari * $sumX)) / $n;
    $predHariExact = $aHari + ($bHari * $xNext);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs sm:text-sm">
        <!-- Langkah Model Kilometer -->
        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2 font-mono">
            <div class="font-sans font-bold text-[#0B3C5D] text-sm border-b pb-1.5 mb-2">
                1. Perhitungan Model Kilometer (Y<sub>km</sub>)
            </div>
            <p>• &Sigma;X = {{ $sumX }}, &Sigma;Y<sub>km</sub> = {{ number_format($sumYkm, 0, ',', '.') }}, &Sigma;XY<sub>km</sub> = {{ number_format($sumXYkm, 0, ',', '.') }}, &Sigma;X&sup2; = {{ $sumX2 }}</p>
            <p>• b<sub>km</sub> = [({{ $n }} &times; {{ number_format($sumXYkm, 0, ',', '.') }}) &minus; ({{ $sumX }} &times; {{ number_format($sumYkm, 0, ',', '.') }})] / [({{ $n }} &times; {{ $sumX2 }}) &minus; {{ $sumX }}&sup2;]</p>
            <p class="pl-3 text-blue-800 font-semibold">b<sub>km</sub> = {{ number_format(($n * $sumXYkm) - ($sumX * $sumYkm), 0, ',', '.') }} / {{ $penyebut }} = {{ number_format($bKm, 2, ',', '.') }}</p>
            <p>• a<sub>km</sub> = [{{ number_format($sumYkm, 0, ',', '.') }} &minus; ({{ number_format($bKm, 2, ',', '.') }} &times; {{ $sumX }})] / {{ $n }}</p>
            <p class="pl-3 text-blue-800 font-semibold">a<sub>km</sub> = {{ number_format($aKm, 2, ',', '.') }}</p>
            <p>• Persamaan: <span class="font-bold">Y<sub>km</sub> = {{ number_format($aKm, 2, ',', '.') }} + {{ number_format($bKm, 2, ',', '.') }}X</span></p>
            <p class="pt-1 text-emerald-700 font-bold">
                &rarr; Untuk X = {{ $xNext }}: Y<sub>km</sub> = {{ number_format($predKmExact, 2, ',', '.') }} &approx; {{ number_format(round($predKmExact), 0, ',', '.') }} km
            </p>
        </div>

        <!-- Langkah Model Tanggal -->
        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2 font-mono">
            <div class="font-sans font-bold text-[#0B3C5D] text-sm border-b pb-1.5 mb-2">
                2. Perhitungan Model Tanggal (Y<sub>hari</sub>)
            </div>
            <p>• &Sigma;X = {{ $sumX }}, &Sigma;Y<sub>hari</sub> = {{ $sumYhari }}, &Sigma;XY<sub>hari</sub> = {{ $sumXYhari }}, &Sigma;X&sup2; = {{ $sumX2 }}</p>
            <p>• b<sub>hari</sub> = [({{ $n }} &times; {{ $sumXYhari }}) &minus; ({{ $sumX }} &times; {{ $sumYhari }})] / [({{ $n }} &times; {{ $sumX2 }}) &minus; {{ $sumX }}&sup2;]</p>
            <p class="pl-3 text-blue-800 font-semibold">b<sub>hari</sub> = {{ ($n * $sumXYhari) - ($sumX * $sumYhari) }} / {{ $penyebut }} = {{ number_format($bHari, 2, ',', '.') }}</p>
            <p>• a<sub>hari</sub> = [{{ $sumYhari }} &minus; ({{ number_format($bHari, 2, ',', '.') }} &times; {{ $sumX }})] / {{ $n }}</p>
            <p class="pl-3 text-blue-800 font-semibold">a<sub>hari</sub> = {{ number_format($aHari, 2, ',', '.') }}</p>
            <p>• Persamaan: <span class="font-bold">Y<sub>hari</sub> = {{ number_format($aHari, 2, ',', '.') }} + {{ number_format($bHari, 2, ',', '.') }}X</span></p>
            <p class="pt-1 text-emerald-700 font-bold">
                &rarr; Untuk X = {{ $xNext }}: Y<sub>hari</sub> = {{ number_format($predHariExact, 2, ',', '.') }} &approx; {{ round($predHariExact) }} hari dari {{ $tglAwal->format('d/m/Y') }}
            </p>
        </div>
    </div>
    @else
    <div class="p-4 rounded-lg bg-amber-50 border border-amber-200 text-sm text-amber-900">
        Jumlah riwayat servis saat ini <strong>n = {{ $n }}</strong> (kurang dari 2 data). Sesuai aturan sistem, persamaan regresi linear belum dapat dibentuk sehingga sistem menggunakan <strong>interval standar awal</strong> (+4.000 km dan +60 hari dari servis terakhir).
    </div>
    @endif
</div>
@else
<div class="bg-yellow-50 border border-yellow-300 text-yellow-800 p-4 rounded-xl mb-6 text-sm">
    Kendaraan ini belum memiliki riwayat servis. Silakan input riwayat servis terlebih dahulu untuk melihat hasil prediksi.
</div>
@endif

<!-- Tabel Riwayat Servis & Tabulasi Variabel Regresi -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-3 bg-[#0B3C5D] text-white font-semibold text-sm">
        Tabulasi Data Riwayat Servis & Variabel Regresi (n = {{ $kendaraan->riwayatServis->count() }})
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs sm:text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 border-b">
                <tr>
                    <th class="px-3 py-3">X</th>
                    <th class="px-3 py-3">Tanggal Servis</th>
                    <th class="px-3 py-3">Jenis Servis</th>
                    <th class="px-3 py-3 text-right">Y<sub>km</sub></th>
                    <th class="px-3 py-3 text-right">X &middot; Y<sub>km</sub></th>
                    <th class="px-3 py-3 text-right">Y<sub>hari</sub></th>
                    <th class="px-3 py-3 text-right">X &middot; Y<sub>hari</sub></th>
                    <th class="px-3 py-3 text-right">X&sup2;</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($rowsCalc ?? [] as $rc)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2.5 font-bold">{{ $rc['x'] }}</td>
                    <td class="px-3 py-2.5">{{ $rc['tanggal'] }}</td>
                    <td class="px-3 py-2.5">{{ $rc['jenis'] }}</td>
                    <td class="px-3 py-2.5 text-right font-semibold">{{ number_format($rc['yKm'], 0, ',', '.') }}</td>
                    <td class="px-3 py-2.5 text-right text-gray-600">{{ number_format($rc['xyKm'], 0, ',', '.') }}</td>
                    <td class="px-3 py-2.5 text-right font-semibold">{{ $rc['yHari'] }}</td>
                    <td class="px-3 py-2.5 text-right text-gray-600">{{ $rc['xyHari'] }}</td>
                    <td class="px-3 py-2.5 text-right text-gray-600">{{ $rc['x2'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada riwayat servis tercatat.</td>
                </tr>
                @endforelse
            </tbody>
            @if (($n ?? 0) > 0)
            <tfoot class="bg-blue-50 font-bold text-[#0B3C5D] border-t-2 border-[#0B3C5D]">
                <tr>
                    <td class="px-3 py-2.5">&Sigma;X = {{ $sumX }}</td>
                    <td colspan="2" class="px-3 py-2.5">Jumlah Total (&Sigma;)</td>
                    <td class="px-3 py-2.5 text-right">{{ number_format($sumYkm, 0, ',', '.') }}</td>
                    <td class="px-3 py-2.5 text-right">{{ number_format($sumXYkm, 0, ',', '.') }}</td>
                    <td class="px-3 py-2.5 text-right">{{ $sumYhari }}</td>
                    <td class="px-3 py-2.5 text-right">{{ $sumXYhari }}</td>
                    <td class="px-3 py-2.5 text-right">{{ $sumX2 }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection