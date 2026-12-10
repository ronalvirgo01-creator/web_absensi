<x-app-layout>
    <x-slot name="title">Riwayat Presensi</x-slot>
    <x-slot name="header">Riwayat Presensi Pribadi</x-slot>

    <div class="space-y-5">
        <!-- Filter Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <form method="GET" action="{{ route('mahasiswa.attendance.history') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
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
                    <label class="block text-xs font-medium text-slate-600 mb-1">Mata Kuliah</label>
                    <select name="schedule_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach ($schedules as $schedule)
                            <option value="{{ $schedule->id }}" @selected((string) request('schedule_id') === (string) $schedule->id)>
                                {{ $schedule->nama_mk }}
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
                        Filter
                    </button>
                    <a href="{{ route('mahasiswa.attendance.history') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Ringkasan Filter -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <div class="bg-white rounded-xl border border-green-200 shadow-sm p-3.5">
                <x-status-badge status="Hadir" />
                <p class="mt-2 text-xl font-bold text-green-800">{{ $summary['Hadir'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-amber-200 shadow-sm p-3.5">
                <x-status-badge status="Terlambat" />
                <p class="mt-2 text-xl font-bold text-amber-800">{{ $summary['Terlambat'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-sky-200 shadow-sm p-3.5">
                <x-status-badge status="Izin" />
                <p class="mt-2 text-xl font-bold text-sky-800">{{ $summary['Izin'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-purple-200 shadow-sm p-3.5">
                <x-status-badge status="Sakit" />
                <p class="mt-2 text-xl font-bold text-purple-800">{{ $summary['Sakit'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-red-200 shadow-sm p-3.5 col-span-2 sm:col-span-1">
                <x-status-badge status="Alpha" />
                <p class="mt-2 text-xl font-bold text-red-800">{{ $summary['Alpha'] }}</p>
            </div>
        </div>

        <!-- Tabel Riwayat -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Tanggal</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Mata Kuliah</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Dosen</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Waktu Presensi</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($attendances as $index => $att)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 text-slate-500">{{ $attendances->firstItem() + $index }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-800">{{ $att->tanggal->format('d M Y') }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $att->schedule?->nama_mk ?? '-' }}</p>
                                    <p class="text-xs font-mono text-blue-700">{{ $att->schedule?->kode_mk ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $att->schedule?->dosen?->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs text-slate-700">{{ $att->waktuPresensiFormatted() }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap"><x-status-badge :status="$att->status" /></td>
                                <td class="px-5 py-3.5 text-xs text-slate-600 max-w-xs">{{ $att->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Belum ada riwayat presensi yang tercatat.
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
