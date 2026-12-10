<x-app-layout>
    <x-slot name="title">Dashboard Mahasiswa</x-slot>
    <x-slot name="header">Dashboard Mahasiswa</x-slot>

    <div class="space-y-6">
        <!-- Banner Identitas Mahasiswa -->
        <div class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 text-white p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-sky-200">Selamat Datang di SiPresensi</p>
                    <h2 class="mt-1 text-2xl font-bold">{{ $mahasiswa->name }}</h2>
                    <p class="mt-1 text-sm text-blue-100">
                        NIM: <span class="font-mono font-semibold text-white">{{ $mahasiswa->nim_nidn }}</span>
                        • Kelas: <span class="font-semibold text-white">{{ $mahasiswa->kelas ?? '-' }}</span>
                    </p>
                </div>
                <div class="rounded-xl bg-white/10 border border-white/20 px-4 py-3 text-left md:text-right">
                    <p class="text-xs text-blue-200">Persentase Kehadiran</p>
                    <p class="text-2xl font-bold text-white">{{ $persentaseKehadiran }}%</p>
                    <p class="text-[11px] text-blue-200">Dari {{ $totalPresensi }} total pertemuan</p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Statistik Kehadiran Pribadi -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            <div class="bg-white rounded-xl border border-green-200 shadow-sm p-4">
                <x-status-badge status="Hadir" />
                <p class="mt-2 text-2xl font-bold text-green-800">{{ $stats['Hadir'] }}</p>
                <p class="text-xs text-slate-500">Tepat waktu</p>
            </div>
            <div class="bg-white rounded-xl border border-amber-200 shadow-sm p-4">
                <x-status-badge status="Terlambat" />
                <p class="mt-2 text-2xl font-bold text-amber-800">{{ $stats['Terlambat'] }}</p>
                <p class="text-xs text-slate-500">Lewat toleransi</p>
            </div>
            <div class="bg-white rounded-xl border border-sky-200 shadow-sm p-4">
                <x-status-badge status="Izin" />
                <p class="mt-2 text-2xl font-bold text-sky-800">{{ $stats['Izin'] }}</p>
                <p class="text-xs text-slate-500">Izin disetujui</p>
            </div>
            <div class="bg-white rounded-xl border border-purple-200 shadow-sm p-4">
                <x-status-badge status="Sakit" />
                <p class="mt-2 text-2xl font-bold text-purple-800">{{ $stats['Sakit'] }}</p>
                <p class="text-xs text-slate-500">Sakit disetujui</p>
            </div>
            <div class="bg-white rounded-xl border border-red-200 shadow-sm p-4 col-span-2 sm:col-span-1">
                <x-status-badge status="Alpha" />
                <p class="mt-2 text-2xl font-bold text-red-800">{{ $stats['Alpha'] }}</p>
                <p class="text-xs text-slate-500">Tanpa keterangan</p>
            </div>
        </div>

        <!-- Jadwal Kuliah Hari Ini -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Jadwal Kuliah Hari Ini ({{ $hariIni }}, {{ $now->format('d M Y') }})</h3>
                    <p class="text-xs text-slate-500">Klik tombol "Absen Masuk" untuk mencatat kehadiran Anda hari ini.</p>
                </div>
                <a href="{{ route('mahasiswa.attendance.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Buka Halaman Presensi &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($todaySchedules as $schedule)
                    @php
                        $attendance = $todayAttendances->get($schedule->id);
                        $batas = $schedule->batasToleransi($todayDate);
                    @endphp
                    <div class="px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50/80 transition">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded bg-blue-900 px-2 py-0.5 text-[11px] font-mono font-bold text-white">{{ $schedule->kode_mk }}</span>
                                <h4 class="text-sm font-bold text-slate-900">{{ $schedule->nama_mk }}</h4>
                            </div>
                            <p class="text-xs text-slate-600">
                                Dosen: <strong>{{ $schedule->dosen?->name ?? '-' }}</strong>
                            </p>
                            <p class="text-xs text-slate-500">
                                Jam Kuliah: <strong>{{ $schedule->jamMulaiFormatted() }} - {{ $schedule->jamSelesaiFormatted() }} WIB</strong>
                                • Batas Tepat Waktu: <strong class="text-blue-700">{{ $batas->format('H:i') }} WIB</strong>
                                (Toleransi {{ $schedule->toleransi_menit }} menit)
                            </p>
                        </div>

                        <div class="shrink-0 flex items-center gap-3">
                            @if ($attendance)
                                <div class="text-right">
                                    <x-status-badge :status="$attendance->status" class="px-3 py-1 text-xs" />
                                    <p class="mt-1 text-[11px] text-slate-500">
                                        @if ($attendance->waktu_presensi)
                                            Tercatat {{ $attendance->waktuPresensiFormatted() }}
                                        @else
                                            Status sudah tercatat
                                        @endif
                                    </p>
                                </div>
                            @else
                                <form method="POST" action="{{ route('mahasiswa.attendance.check-in', $schedule) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Absen Masuk</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-slate-500">
                        Tidak ada jadwal perkuliahan hari ini ({{ $hariIni }}) untuk kelas <strong>{{ $mahasiswa->kelas }}</strong>.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Riwayat Pengajuan Izin/Sakit Terbaru -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Pengajuan Izin/Sakit Terbaru</h3>
                    <p class="text-xs text-slate-500">Pantau status persetujuan dosen pengampu</p>
                </div>
                <a href="{{ route('mahasiswa.leave-requests.create') }}"
                   class="inline-flex items-center rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition">
                    + Ajukan Izin/Sakit
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentLeaveRequests as $leave)
                    <div class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900">{{ $leave->schedule?->nama_mk ?? '-' }}</span>
                                <x-status-badge :status="$leave->jenis_izin" />
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Tanggal: {{ $leave->tanggal->format('d M Y') }}</p>
                            @if ($leave->catatan_dosen)
                                <p class="text-xs text-blue-800 mt-1">Catatan Dosen: {{ $leave->catatan_dosen }}</p>
                            @endif
                        </div>
                        <x-leave-status-badge :status="$leave->status" />
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">
                        Belum ada pengajuan izin atau sakit.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
