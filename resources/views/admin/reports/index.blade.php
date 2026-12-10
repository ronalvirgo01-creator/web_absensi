<x-app-layout>
    <x-slot name="title">Rekap & Laporan Presensi</x-slot>
    <x-slot name="header">Rekapitulasi & Laporan Presensi Mahasiswa</x-slot>

    <div class="space-y-5">
        <!-- Filter & Export Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Filter Laporan Kehadiran</h2>
                    <p class="text-xs text-slate-500">Saring data presensi berdasarkan periode tanggal, kelas, mata kuliah, atau status kehadiran.</p>
                </div>
                <a href="{{ route('admin.reports.pdf', request()->query()) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Export PDF</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kelas</label>
                    <select name="kelas" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Mata Kuliah</label>
                    <select name="schedule_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach ($schedules as $schedule)
                            <option value="{{ $schedule->id }}" @selected((string) request('schedule_id') === (string) $schedule->id)>
                                {{ $schedule->nama_mk }} ({{ $schedule->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Status</option>
                        @foreach ($statusList as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition">
                        Terapkan
                    </button>
                    <a href="{{ route('admin.reports.index') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Ringkasan Statistik Filter -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Data</p>
                <p class="mt-1 text-2xl font-bold text-blue-900">{{ $summary['Total'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-green-200 shadow-sm p-4">
                <x-status-badge status="Hadir" />
                <p class="mt-2 text-2xl font-bold text-green-800">{{ $summary['Hadir'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-amber-200 shadow-sm p-4">
                <x-status-badge status="Terlambat" />
                <p class="mt-2 text-2xl font-bold text-amber-800">{{ $summary['Terlambat'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-sky-200 shadow-sm p-4">
                <x-status-badge status="Izin" />
                <p class="mt-2 text-2xl font-bold text-sky-800">{{ $summary['Izin'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-purple-200 shadow-sm p-4">
                <x-status-badge status="Sakit" />
                <p class="mt-2 text-2xl font-bold text-purple-800">{{ $summary['Sakit'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-red-200 shadow-sm p-4">
                <x-status-badge status="Alpha" />
                <p class="mt-2 text-2xl font-bold text-red-800">{{ $summary['Alpha'] }}</p>
            </div>
        </div>

        <!-- Tabel Rekap Presensi -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">No</th>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Tanggal</th>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Mahasiswa</th>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Kelas</th>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Mata Kuliah</th>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Waktu</th>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                            <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($attendances as $index => $att)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3.5 text-slate-500">{{ $attendances->firstItem() + $index }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap font-medium text-slate-800">
                                    {{ $att->tanggal->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $att->user?->name ?? '-' }}</p>
                                    <p class="text-xs font-mono text-slate-500">{{ $att->user?->nim_nidn ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-slate-700 font-medium">
                                    {{ $att->schedule?->kelas ?? '-' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-slate-900">{{ $att->schedule?->nama_mk ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $att->schedule?->dosen?->name ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs font-mono text-slate-700">
                                    {{ $att->waktuPresensiFormatted() }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$att->status" />
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 max-w-xs">
                                    {{ $att->keterangan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Tidak ada data presensi yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($attendances->hasPages())
                <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
