<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Bengkel Malik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B3C5D] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header Navy & Aksen Kuning -->
        <div class="bg-[#082B44] p-6 text-center border-b-4 border-yellow-400">
            <h1 class="text-2xl font-bold text-white tracking-wide">BENGKEL MALIK</h1>
            <p class="text-xs text-yellow-300 mt-1">Sistem Deteksi Dini Jadwal Servis Berkala</p>
        </div>

        <div class="p-6 sm:p-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-6 text-center">Masuk ke Sistem Admin</h2>

            @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-300 text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Input Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                        placeholder="Masukkan username (contoh: admin)"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] focus:border-[#0B3C5D] outline-none">
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input id="password" type="password" name="password" required
                        placeholder="Masukkan password"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0B3C5D] focus:border-[#0B3C5D] outline-none">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#0B3C5D] focus:ring-[#0B3C5D]">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 bg-[#0B3C5D] hover:bg-[#082B44] text-white font-semibold rounded-lg shadow transition duration-150">
                    MASUK
                </button>
            </form>
        </div>
    </div>

</body>

</html>