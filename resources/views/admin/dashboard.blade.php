<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>
    <x-slot name="header">Dashboard Administrator</x-slot>

    <div class="space-y-6">
        <!-- Ringkasan Data Master -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Mahasiswa</p>
                    <p class="mt-2 text-3xl font-bold text-blue-900">{{ $totalMahasiswa }}</p>
                    <p class="mt-1 text-xs text-slate-500">Akun mahasiswa aktif</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Dosen</p>
                    <p class="mt-2 text-3xl font-bold text-blue-900">{{ $totalDosen }}</p>
                    <p class="mt-1 text-xs text-slate-500">Dosen pengampu mata kuliah</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Mata Kuliah</p>
                    <p class="mt-2 text-3xl font-bold text-blue-900">{{ $totalMataKuliah }}</p>
                    <p class="mt-1 text-xs text-slate-500">Jadwal perkuliahan terdaftar</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Izin/Sakit Pending</p>
                    <p class="mt-2 text-3xl font-bold text-amber-600">{{ $pendingLeaveRequests }}</p>
                    <p class="mt-1 text-xs text-slate-500">Menunggu verifikasi dosen</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-yellow-50 text-yellow-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Statistik Kehadiran Hari Ini -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Statistik Kehadiran Hari Ini</h2>
                    <p class="text-xs text-slate-500">{{ $hariIni }}, {{ $now->format('d F Y') }}</p>
                </div>
                <a href="{{ route('admin.reports.index', ['tanggal_mulai' => $now->toDateString(), 'tanggal_selesai' => $now->toDateString()]) }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700">
                    <span>Lihat Rekap Lengkap</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-xl border border-green-200 bg-green-50/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-green-800 uppercase">Hadir</span>
                        <x-status-badge status="Hadir" />
                    </div>
                    <p class="mt-3 text-2xl font-bold text-green-900">{{ $hadirHariIni }}</p>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-amber-800 uppercase">Terlambat</span>
                        <x-status-badge status="Terlambat" />
                    </div>
                    <p class="mt-3 text-2xl font-bold text-amber-900">{{ $terlambatHariIni }}</p>
                </div>

                <div class="rounded-xl border border-sky-200 bg-sky-50/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-sky-800 uppercase">Izin / Sakit</span>
                        <span class="inline-flex items-center gap-1">
                            <x-status-badge status="Izin" />
                            <x-status-badge status="Sakit" />
                        </span>
                    </div>
                    <p class="mt-3 text-2xl font-bold text-sky-900">{{ $izinSakitHariIni }}</p>
                    <p class="mt-0.5 text-[11px] text-slate-600">Izin: {{ $izinHariIni }} • Sakit: {{ $sakitHariIni }}</p>
                </div>

                <div class="rounded-xl border border-red-200 bg-red-50/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-red-800 uppercase">Alpha</span>
                        <x-status-badge status="Alpha" />
                    </div>
                    <p class="mt-3 text-2xl font-bold text-red-900">{{ $alphaHariIni }}</p>
                </div>
            </div>
        </div>

        <!-- Grid Bawah: Jadwal Hari Ini & Aktivitas Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Jadwal Hari Ini -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Jadwal Perkuliahan Hari Ini ({{ $hariIni }})</h3>
                        <p class="text-xs text-slate-500">{{ $todaySchedules->count() }} kelas terjadwal</p>
                    </div>
                    <a href="{{ route('admin.schedules.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Kelola Jadwal</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($todaySchedules as $schedule)
                        <div class="px-6 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">
                                    {{ $schedule->nama_mk }}
                                    <span class="ml-1 text-xs font-mono text-blue-700">({{ $schedule->kode_mk }})</span>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Kelas {{ $schedule->kelas }} • {{ $schedule->dosen?->name ?? '-' }}
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-xs font-semibold text-blue-900">{{ $schedule->jamMulaiFormatted() }} - {{ $schedule->jamSelesaiFormatted() }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $schedule->attendances_today_count }} tercatat</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            Tidak ada jadwal perkuliahan pada hari {{ $hariIni }}.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Aktivitas Presensi Terbaru -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Aktivitas Presensi Terbaru</h3>
                        <p class="text-xs text-slate-500">8 pencatatan terakhir</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Semua Data</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentAttendances as $att)
                        <div class="px-6 py-3 flex items-center justify-between gap-3 hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $att->user?->name ?? '-' }}</p>
                                <p class="text-xs text-slate-500 truncate">
                                    {{ $att->schedule?->nama_mk ?? '-' }} • {{ $att->tanggal->format('d M Y') }}
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <x-status-badge :status="$att->status" />
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $att->waktuPresensiFormatted() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            Belum ada data presensi tercatat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
