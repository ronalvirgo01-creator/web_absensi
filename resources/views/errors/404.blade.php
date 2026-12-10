<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Halaman Tidak Ditemukan — SiPresensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-lg p-8 text-center">
            <div class="mx-auto mb-5 h-16 w-16 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            <p class="text-sm font-bold uppercase tracking-widest text-blue-600">Error 404</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Halaman Tidak Ditemukan</h1>
            <p class="mt-2 text-sm text-slate-600">
                Halaman atau data yang Anda cari tidak tersedia atau telah dipindahkan.
            </p>
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                       class="w-full sm:w-auto inline-flex justify-center items-center rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                        Kembali ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="w-full sm:w-auto inline-flex justify-center items-center rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                        Halaman Login
                    </a>
                @endauth
            </div>
            <p class="mt-6 text-xs text-slate-400">SiPresensi — Universitas Pamulang</p>
        </div>
    </div>
</body>
</html>
