<x-app-layout>
    <x-slot name="title">Monitoring & Input Alpha</x-slot>
    <x-slot name="header">Monitoring Kehadiran & Input Alpha</x-slot>

    <div class="space-y-5">
        <!-- Filter Jadwal & Tanggal -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <form method="GET" action="{{ route('dosen.monitoring.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="md:col-span-2">
                    <label for="schedule_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Pilih Mata Kuliah & Kelas</label>
                    <select id="schedule_id" name="schedule_id"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        @forelse ($schedules as $schedule)
                            <option value="{{ $schedule->id }}" @selected($selectedSchedule && $selectedSchedule->id === $schedule->id)>
                                {{ $schedule->nama_mk }} ({{ $schedule->kelas }}) — {{ $schedule->hari }}, {{ $schedule->jamMulaiFormatted() }}-{{ $schedule->jamSelesaiFormatted() }}
                            </option>
                        @empty
                            <option value="">Belum ada jadwal diampu</option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="tanggal" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Pertemuan</label>
                    <input id="tanggal" type="date" name="tanggal" value="{{ $tanggal }}"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                        Tampilkan Kelas
                    </button>
                </div>
            </form>
        </div>

        @if ($selectedSchedule)
            <!-- Informasi Jadwal Aktif + Tombol Bulk Alpha -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-md bg-blue-900 px-2.5 py-0.5 text-xs font-bold text-white">{{ $selectedSchedule->kode_mk }}</span>
                        <h2 class="text-lg font-bold text-slate-900">{{ $selectedSchedule->nama_mk }}</h2>
                        <span class="rounded-md bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-semibold text-blue-800">
                            Kelas {{ $selectedSchedule->kelas }}
                        </span>
                    </div>
                    <p class="mt-1.5 text-sm text-slate-600">
                        Jadwal: <strong>{{ $selectedSchedule->hari }}</strong>,
                        <strong>{{ $selectedSchedule->jamMulaiFormatted() }} - {{ $selectedSchedule->jamSelesaiFormatted() }} WIB</strong>
                        (Toleransi: {{ $selectedSchedule->toleransi_menit }} menit) • Tanggal pantauan:
                        <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</strong>
                    </p>
                    <p class="mt-1 text-xs {{ $canMarkAlpha ? 'text-green-700' : 'text-amber-700' }} font-medium">
                        @if ($canMarkAlpha)
                            Jadwal telah berakhir. Anda dapat menandai mahasiswa yang belum melakukan presensi sebagai Alpha.
                        @else
                            Jadwal belum berakhir ({{ $selectedSchedule->jamSelesaiFormatted() }} WIB). Tombol "Tandai Alpha" akan aktif otomatis setelah jadwal berakhir.
                        @endif
                    </p>
                </div>

                @if ($belumPresensiCount > 0)
                    <div class="shrink-0">
                        @if ($canMarkAlpha)
                            <form method="POST" action="{{ route('dosen.monitoring.mark-alpha-bulk') }}"
                                  onsubmit="return confirm('Tandai seluruh {{ $belumPresensiCount }} mahasiswa yang belum presensi sebagai Alpha?');">
                                @csrf
                                <input type="hidden" name="schedule_id" value="{{ $selectedSchedule->id }}">
                                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg bg-red-600 hover:bg-red-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    <span>Tandai Semua Alpha ({{ $belumPresensiCount }})</span>
                                </button>
                            </form>
                        @else
                            <button type="button" disabled
                                    class="inline-flex items-center gap-2 rounded-lg bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-500 cursor-not-allowed">
                                <span>Tandai Alpha (Belum Berakhir)</span>
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Statistik Mini -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <div class="bg-white rounded-xl border border-green-200 p-3.5 shadow-sm">
                    <x-status-badge status="Hadir" />
                    <p class="mt-2 text-2xl font-bold text-green-800">{{ $stats['Hadir'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-amber-200 p-3.5 shadow-sm">
                    <x-status-badge status="Terlambat" />
                    <p class="mt-2 text-2xl font-bold text-amber-800">{{ $stats['Terlambat'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-sky-200 p-3.5 shadow-sm">
                    <x-status-badge status="Izin" />
                    <p class="mt-2 text-2xl font-bold text-sky-800">{{ $stats['Izin'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-purple-200 p-3.5 shadow-sm">
                    <x-status-badge status="Sakit" />
                    <p class="mt-2 text-2xl font-bold text-purple-800">{{ $stats['Sakit'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-red-200 p-3.5 shadow-sm">
                    <x-status-badge status="Alpha" />
                    <p class="mt-2 text-2xl font-bold text-red-800">{{ $stats['Alpha'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-sm">
                    <span class="inline-flex items-center rounded-full bg-slate-100 border border-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-700">Belum Absen</span>
                    <p class="mt-2 text-2xl font-bold text-slate-800">{{ $stats['Belum'] }}</p>
                </div>
            </div>

            <!-- Tabel Kehadiran Mahasiswa -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">No</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">NIM</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Nama Mahasiswa</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Waktu Presensi</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Keterangan</th>
                                <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($mahasiswaList as $index => $mhs)
                                @php $att = $attendancesByUser->get($mhs->id); @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-5 py-3.5 text-slate-500">{{ $index + 1 }}</td>
                                    <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-700">{{ $mhs->nim_nidn }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $mhs->name }}</td>
                                    <td class="px-5 py-3.5 font-mono text-xs text-slate-600">
                                        {{ $att ? $att->waktuPresensiFormatted() : '-' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        @if ($att)
                                            <x-status-badge :status="$att->status" />
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 border border-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                                Belum Presensi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-slate-600 max-w-xs">
                                        {{ $att?->keterangan ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        @if (! $att)
                                            @if ($canMarkAlpha)
                                                <form method="POST" action="{{ route('dosen.monitoring.mark-alpha') }}"
                                                      onsubmit="return confirm('Tandai {{ addslashes($mhs->name) }} sebagai Alpha?');">
                                                    @csrf
                                                    <input type="hidden" name="schedule_id" value="{{ $selectedSchedule->id }}">
                                                    <input type="hidden" name="user_id" value="{{ $mhs->id }}">
                                                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                                    <button type="submit"
                                                            class="inline-flex items-center rounded-lg bg-red-600 hover:bg-red-700 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition">
                                                        Tandai Alpha
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button" disabled
                                                        title="Tersedia setelah jadwal berakhir pukul {{ $selectedSchedule->jamSelesaiFormatted() }} WIB"
                                                        class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-400 cursor-not-allowed">
                                                    Tandai Alpha
                                                </button>
                                            @endif
                                        @else
                                            <span class="text-xs text-slate-400 font-medium">Tercatat</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                        Belum ada mahasiswa yang terdaftar pada kelas {{ $selectedSchedule->kelas }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-10 text-center text-sm text-slate-500">
                Belum ada jadwal mata kuliah yang dapat dipantau.
            </div>
        @endif
    </div>
</x-app-layout>
