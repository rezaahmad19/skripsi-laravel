<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel Malik - Deteksi Dini Servis')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col font-sans">

    <!-- Top Navbar -->
    <nav class="bg-[#0B3C5D] text-white shadow-md border-b-4 border-yellow-400 no-print">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <span class="font-bold text-lg tracking-wide">BENGKEL MALIK</span>
                <span class="text-xs bg-yellow-400 text-[#0B3C5D] font-bold px-2 py-0.5 rounded">ADMIN</span>
            </a>

            <div class="flex flex-wrap items-center gap-1 sm:gap-3 text-sm">
                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-yellow-400 text-[#0B3C5D] font-bold' : 'hover:bg-[#082B44]' }}">
                    Dashboard
                </a>
                <a href="{{ route('kendaraan.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('kendaraan.*') ? 'bg-yellow-400 text-[#0B3C5D] font-bold' : 'hover:bg-[#082B44]' }}">
                    Kendaraan
                </a>
                <a href="{{ route('servis.create') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('servis.*') ? 'bg-yellow-400 text-[#0B3C5D] font-bold' : 'hover:bg-[#082B44]' }}">
                    Input Servis
                </a>
                <a href="{{ route('prediksi.form') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('prediksi.*') ? 'bg-yellow-400 text-[#0B3C5D] font-bold' : 'hover:bg-[#082B44]' }}">
                    Prediksi
                </a>
                <a href="{{ route('laporan.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-yellow-400 text-[#0B3C5D] font-bold' : 'hover:bg-[#082B44]' }}">
                    Laporan
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white font-medium ml-1">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-6">
        @if (session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-50 border border-green-300 text-green-800 text-sm font-medium no-print">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-300 text-red-700 text-sm no-print">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-500 py-4 no-print">
        &copy; {{ date('Y') }} Bengkel Malik — Sistem Deteksi Dini Jadwal Servis Berkala (Regresi Linear & Rule Base Honda)
    </footer>

</body>

</html>