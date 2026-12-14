<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Peminjaman Peralatan Laboratorium</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 text-gray-800 min-h-screen flex flex-col justify-center items-center p-6">
    <div class="max-w-3xl w-full bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
        <div class="bg-indigo-700 px-8 py-6 text-white">
            <p class="text-xs uppercase tracking-widest text-indigo-200 font-semibold">Fakultas Teknologi Informasi • Prodi Informatika UKDW</p>
            <h1 class="text-2xl font-bold mt-1">Sistem Peminjaman Peralatan Laboratorium</h1>
            <p class="text-sm text-indigo-100 mt-1">UAS Pemrograman Web Lanjut — Laravel 12, Breeze, Role Authorization, Stok & DomPDF</p>
        </div>

        <div class="p-8 space-y-6">
            <p class="text-gray-600 text-sm leading-relaxed">
                Aplikasi pengelolaan inventaris peralatan laboratorium dan transaksi peminjaman terintegrasi dengan otentikasi pengguna, otorisasi peran (<strong>Admin</strong> &amp; <strong>Anggota</strong>), pengendalian integritas stok antar tabel secara otomatis, serta pencetakan laporan PDF.
            </p>

            <div class="flex flex-wrap gap-3">
                @auth
                    <a href="{{ auth()->user()->peran === 'admin' ? route('dashboard') : route('peminjaman.index') }}"
                       class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">
                        Masuk ke Halaman Kerja
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-5 py-2.5 bg-gray-200 text-gray-800 text-sm font-semibold rounded-lg hover:bg-gray-300">
                            Register Anggota Baru
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</body>
</html>
