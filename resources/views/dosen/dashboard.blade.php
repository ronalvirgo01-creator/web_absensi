<x-app-layout>
    <x-slot name="title">Dashboard Dosen</x-slot>
    <x-slot name="header">Dashboard Dosen Pengampu</x-slot>

    <div class="space-y-6">
        <!-- Ringkasan Statistik Dosen -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jadwal Diampu</p>
                    <p class="mt-2 text-3xl font-bold text-blue-900">{{ $schedules->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $todaySchedules->count() }} jadwal hari ini ({{ $hariIni }})</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Izin/Sakit Pending</p>
                    <p class="mt-2 text-3xl font-bold text-amber-600">{{ $pendingLeaveCount }}</p>
                    <p class="mt-1 text-xs text-slate-500">Perlu segera diverifikasi</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-yellow-100 text-yellow-800 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Presensi Hari Ini</p>
                    <p class="mt-2 text-3xl font-bold text-green-700">{{ $totalAttendancesToday }}</p>
                    <p class="mt-1 text-xs text-slate-500">Total catatan masuk hari ini</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Mahasiswa Diampu</p>
                    <p class="mt-2 text-3xl font-bold text-blue-900">{{ $totalMahasiswaDiampu }}</p>
                    <p class="mt-1 text-xs text-slate-500">Total mahasiswa pada kelas</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Daftar Jadwal Mengajar Dosen -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Jadwal Mengajar Anda</h2>
                    <p class="text-xs text-slate-500">Klik tombol Monitoring untuk melihat kehadiran mahasiswa atau menandai Alpha setelah jam kuliah berakhir.</p>
                </div>
                <a href="{{ route('dosen.reports.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700">
                    <span>Cetak Laporan PDF &rarr;</span>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Kode & Mata Kuliah</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Kelas</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Hari & Jam</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Toleransi</th>
                            <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($schedules as $schedule)
                            @php $isToday = $schedule->hari === $hariIni; @endphp
                            <tr class="{{ $isToday ? 'bg-blue-50/40' : '' }} hover:bg-slate-50 transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-slate-900">{{ $schedule->nama_mk }}</p>
                                        @if ($isToday)
                                            <span class="rounded-full bg-blue-600 px-2 py-0.5 text-[10px] font-bold uppercase text-white">Hari Ini</span>
                                        @endif
                                    </div>
                                    <p class="text-xs font-mono text-blue-700">{{ $schedule->kode_mk }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center rounded-md bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-semibold text-blue-800">
                                        {{ $schedule->kelas }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <p class="font-semibold text-slate-900">{{ $schedule->hari }}</p>
                                    <p class="text-xs text-slate-500">{{ $schedule->jamMulaiFormatted() }} - {{ $schedule->jamSelesaiFormatted() }} WIB</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                    {{ $schedule->toleransi_menit }} menit
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('dosen.monitoring.index', ['schedule_id' => $schedule->id, 'tanggal' => $todayDate]) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm transition">
                                        <span>Monitoring Kelas</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Belum ada jadwal mata kuliah yang ditugaskan kepada Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pengajuan Izin/Sakit Pending -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pengajuan Izin/Sakit Menunggu Verifikasi</h2>
                    <p class="text-xs text-slate-500">Pengajuan terbaru yang berstatus Pending</p>
                </div>
                <a href="{{ route('dosen.leave-requests.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Lihat Semua &rarr;
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentPendingLeaves as $leave)
                    <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-slate-900">{{ $leave->user?->name ?? '-' }}</p>
                                <span class="text-xs font-mono text-slate-500">({{ $leave->user?->nim_nidn }})</span>
                                <x-status-badge :status="$leave->jenis_izin" />
                                <x-leave-status-badge :status="$leave->status" />
                            </div>
                            <p class="mt-1 text-xs text-slate-600">
                                <strong>{{ $leave->schedule?->nama_mk }}</strong> • Tanggal: {{ $leave->tanggal->format('d M Y') }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500 line-clamp-1">{{ $leave->alasan }}</p>
                        </div>
                        <a href="{{ route('dosen.leave-requests.show', $leave) }}"
                           class="shrink-0 inline-flex items-center justify-center rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-2 text-xs font-semibold text-white transition">
                            Periksa & Verifikasi
                        </a>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">
                        Tidak ada pengajuan izin/sakit yang menunggu verifikasi saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
