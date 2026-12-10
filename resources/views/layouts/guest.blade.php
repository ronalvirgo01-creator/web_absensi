<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' : '' }}SiPresensi | Sistem Presensi Mahasiswa</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-950">
        <!-- Brand Header -->
        <div class="mb-6 text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-white">
                <div class="h-12 w-12 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shadow-lg">
                    <svg class="h-7 w-7 text-sky-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                </div>
                <div class="text-left">
                    <span class="block text-2xl font-bold tracking-tight">SiPresensi</span>
                    <span class="block text-xs text-blue-200">Sistem Presensi Mahasiswa — Universitas Pamulang</span>
                </div>
            </a>
        </div>

        <!-- Card -->
        <div class="w-full sm:max-w-md bg-white rounded-2xl shadow-xl border border-blue-100 px-6 py-7 sm:px-8">
            <x-flash-messages />
            {{ $slot }}
        </div>

        <!-- Footer Info -->
        <p class="mt-6 text-center text-xs text-blue-200">
            Projek Akhir Pemrograman Web 2 • Leonardo Hardi Virgo (231011402704 • 07TPLP023)
        </p>
    </div>
</body>
</html>
