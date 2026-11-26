@extends('layouts.bengkel')

@section('title', 'Data Pelanggan & Kendaraan - Bengkel Malik')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#0B3C5D]">Data Pelanggan & Kendaraan</h1>
    <p class="text-sm text-gray-600">Kelola master data pelanggan dan kategori motor Honda untuk analisis Rule Base.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Kendaraan -->
    <div class="bg-white rounded-xl shadow p-6 h-fit">
        <h2 class="font-bold text-[#0B3C5D] mb-4 border-b pb-2">Tambah Pelanggan & Kendaraan</h2>

        <form method="POST" action="{{ route('kendaraan.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required
                    placeholder="Contoh: Budi Santoso"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe / Jenis Kendaraan</label>
                <input type="text" name="jenis_kendaraan" value="{{ old('jenis_kendaraan') }}" required
                    placeholder="Contoh: Honda Vario 125 / Supra X 125"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Motor (Rule Base)</label>
                <select name="kategori_motor" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm">
                    <option value="Honda Matic" {{ old('kategori_motor') == 'Honda Matic' ? 'selected' : '' }}>Honda Matic (R01-R06)</option>
                    <option value="Honda Bebek" {{ old('kategori_motor') == 'Honda Bebek' ? 'selected' : '' }}>Honda Bebek (R01-R03, R07-R09)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Polisi</label>
                <input type="text" name="no_polisi" value="{{ old('no_polisi') }}" required
                    placeholder="Contoh: S 1234 AB"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] outline-none text-sm uppercase">
            </div>

            <button type="submit"
                class="w-full py-2.5 bg-[#0B3C5D] hover:bg-[#082B44] text-white font-semibold rounded-lg text-sm transition">
                Simpan Data Kendaraan
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Kendaraan -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 bg-[#0B3C5D] text-white font-semibold">
            Daftar Kendaraan Terdaftar ({{ $kendaraans->count() }})
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 border-b">
                    <tr>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Kendaraan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">No. Polisi</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($kendaraans as $k)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $k->pelanggan->nama }}</td>
                        <td class="px-4 py-3">{{ $k->jenis_kendaraan }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-medium">
                                {{ $k->kategori_motor }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-mono font-semibold">{{ $k->no_polisi }}</td>
                        <td class="px-4 py-3 text-center space-x-1">
                            <a href="{{ route('prediksi.detail', $k->id_kendaraan) }}"
                                class="inline-block px-2.5 py-1 bg-[#0B3C5D] text-white text-xs rounded hover:bg-[#082B44]">
                                Detail
                            </a>
                            <form action="{{ route('kendaraan.destroy', $k->id_kendaraan) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus kendaraan {{ $k->no_polisi }} beserta seluruh riwayat servisnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data kendaraan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection