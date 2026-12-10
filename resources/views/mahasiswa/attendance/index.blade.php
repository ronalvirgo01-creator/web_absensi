<x-app-layout>
    <x-slot name="title">Presensi Harian</x-slot>
    <x-slot name="header">Presensi Harian Mahasiswa</x-slot>

    <div class="space-y-6">
        <!-- Info Waktu Server -->
        <div class="bg-white rounded-xl border border-blue-200 shadow-sm p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="h-12 w-12 rounded-xl bg-blue-900 text-white flex items-center justify-center shrink-0">
                    <svg class="h-6 w-6 text-sky-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Waktu Server (WIB)</p>
                    <p class="text-lg font-bold text-slate-900">
                        {{ $hariIni }}, {{ $now->format('d F Y') }} •
                        <span x-data="{ time: '{{ $now->format('H:i:s') }}' }"
                              x-init="setInterval(() => { const d = new Date(); time = d.toLocaleTimeString('id-ID', { hour12: false, timeZone: 'Asia/Jakarta' }).replaceAll('.', ':'); }, 1000)"
                              x-text="time"
                              class="font-mono text-blue-700"></span> WIB
                    </p>
                </div>
            </div>
            <div class="text-xs text-slate-600 bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5">
                <p class="font-semibold text-slate-800">Ketentuan Status Otomatis:</p>
                <p class="mt-0.5">&le; Jam Mulai + Toleransi &rarr; <strong class="text-green-700">Hadir</strong> | Melewati Toleransi &rarr; <strong class="text-amber-700">Terlambat</strong></p>
            </div>
        </div>

        <!-- Daftar Presensi Jadwal Hari Ini -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Jadwal Hari Ini ({{ $hariIni }}) — Kelas {{ $mahasiswa->kelas }}</h2>
                <p class="text-xs text-slate-500">Presensi hanya dapat dilakukan sekali per mata kuliah pada hari yang sama.</p>
            </div>

            <div class="p-6">
                @if ($todaySchedules->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($todaySchedules as $schedule)
                            @php
                                $attendance = $todayAttendances->get($schedule->id);
                                $batas = $schedule->batasToleransi($todayDate);
                                $isLateNow = $now->gt($batas);
                            @endphp
                            <div class="rounded-xl border {{ $attendance ? 'border-slate-200 bg-slate-50/70' : 'border-blue-200 bg-white' }} p-5 shadow-sm flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <span class="inline-block rounded bg-blue-900 px-2 py-0.5 text-[11px] font-mono font-bold text-white">
                                                {{ $schedule->kode_mk }}
                                            </span>
                                            <h3 class="mt-2 text-base font-bold text-slate-900">{{ $schedule->nama_mk }}</h3>
                                        </div>
                                        @if ($attendance)
                                            <x-status-badge :status="$attendance->status" />
                                        @elseif ($isLateNow)
                                            <span class="rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">
                                                Lewat Toleransi
                                            </span>
                                        @else
                                            <span class="rounded-full bg-green-50 border border-green-200 px-2.5 py-0.5 text-[11px] font-semibold text-green-800">
                                                Dalam Toleransi
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-3 space-y-1.5 text-xs text-slate-600">
                                        <p><strong class="text-slate-800">Dosen:</strong> {{ $schedule->dosen?->name ?? '-' }}</p>
                                        <p><strong class="text-slate-800">Jam Kuliah:</strong> {{ $schedule->jamMulaiFormatted() }} - {{ $schedule->jamSelesaiFormatted() }} WIB</p>
                                        <p><strong class="text-slate-800">Batas Tepat Waktu:</strong> {{ $batas->format('H:i') }} WIB (toleransi {{ $schedule->toleransi_menit }} menit)</p>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-3">
                                    @if ($attendance)
                                        <div class="w-full flex items-center justify-between">
                                            <span class="text-xs text-slate-500">
                                                {{ $attendance->waktu_presensi ? 'Absen pukul ' . $attendance->waktuPresensiFormatted() : ($attendance->keterangan ?? 'Tercatat') }}
                                            </span>
                                            <button type="button" disabled
                                                    class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-xs font-semibold cursor-not-allowed {{ \App\Models\Attendance::badgeClass($attendance->status) }}">
                                                Sudah Absen ({{ $attendance->status }})
                                            </button>
                                        </div>
                                    @else
                                        <a href="{{ route('mahasiswa.leave-requests.create') }}"
                                           class="text-xs font-medium text-blue-600 hover:text-blue-700">
                                            Berhalangan? Ajukan Izin
                                        </a>
                                        <form method="POST" action="{{ route('mahasiswa.attendance.check-in', $schedule) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>Absen Masuk</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center text-sm text-slate-500">
                        Tidak ada jadwal perkuliahan pada hari {{ $hariIni }} untuk kelas {{ $mahasiswa->kelas }}.
                    </div>
                @endif
            </div>
        </div>

        <!-- Seluruh Jadwal Mingguan Kelas -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Jadwal Kuliah Mingguan — Kelas {{ $mahasiswa->kelas }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Hari</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Kode & Mata Kuliah</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Dosen Pengampu</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Jam</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Toleransi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($allSchedules as $schedule)
                            <tr class="{{ $schedule->hari === $hariIni ? 'bg-blue-50/50' : '' }} hover:bg-slate-50">
                                <td class="px-5 py-3 font-semibold text-slate-900">
                                    {{ $schedule->hari }}
                                    @if ($schedule->hari === $hariIni)
                                        <span class="ml-1.5 rounded bg-blue-600 px-1.5 py-0.5 text-[10px] font-bold text-white">Hari Ini</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-slate-900">{{ $schedule->nama_mk }}</p>
                                    <p class="text-xs font-mono text-blue-700">{{ $schedule->kode_mk }}</p>
                                </td>
                                <td class="px-5 py-3 text-slate-700">{{ $schedule->dosen?->name ?? '-' }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-slate-700">{{ $schedule->jamMulaiFormatted() }} - {{ $schedule->jamSelesaiFormatted() }} WIB</td>
                                <td class="px-5 py-3 whitespace-nowrap text-xs text-slate-600">{{ $schedule->toleransi_menit }} menit</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">
                                    Belum ada jadwal kuliah terdaftar untuk kelas Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
