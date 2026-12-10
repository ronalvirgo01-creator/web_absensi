<x-app-layout>
    <x-slot name="title">Verifikasi Izin & Sakit</x-slot>
    <x-slot name="header">Verifikasi Pengajuan Izin & Sakit</x-slot>

    <div class="space-y-5">
        <!-- Tab Status & Filter Mata Kuliah -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $tabs = [
                        '' => ['label' => 'Semua', 'count' => $statusCounts['Semua']],
                        'Pending' => ['label' => 'Pending', 'count' => $statusCounts['Pending']],
                        'Disetujui' => ['label' => 'Disetujui', 'count' => $statusCounts['Disetujui']],
                        'Ditolak' => ['label' => 'Ditolak', 'count' => $statusCounts['Ditolak']],
                    ];
                    $activeStatus = (string) request('status', '');
                @endphp

                @foreach ($tabs as $key => $tab)
                    <a href="{{ route('dosen.leave-requests.index', array_filter(['status' => $key, 'schedule_id' => request('schedule_id')])) }}"
                       class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ $activeStatus === $key ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[11px] {{ $activeStatus === $key ? 'bg-blue-800 text-white' : 'bg-white text-slate-700' }}">
                            {{ $tab['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('dosen.leave-requests.index') }}" class="flex flex-col sm:flex-row gap-3">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <select name="schedule_id" class="sm:max-w-sm rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Mata Kuliah Diampu</option>
                    @foreach ($schedules as $schedule)
                        <option value="{{ $schedule->id }}" @selected((string) request('schedule_id') === (string) $schedule->id)>
                            {{ $schedule->nama_mk }} ({{ $schedule->kelas }})
                        </option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit"
                            class="rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition">
                        Filter
                    </button>
                    <a href="{{ route('dosen.leave-requests.index') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Pengajuan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Mahasiswa</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Mata Kuliah</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Tanggal</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Jenis</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Bukti</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                            <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($leaveRequests as $leave)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $leave->user?->name ?? '-' }}</p>
                                    <p class="text-xs font-mono text-slate-500">{{ $leave->user?->nim_nidn }} • {{ $leave->user?->kelas }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-slate-900">{{ $leave->schedule?->nama_mk ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $leave->schedule?->hari }} ({{ $leave->schedule?->jamMulaiFormatted() }})</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-700">
                                    {{ $leave->tanggal->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$leave->jenis_izin" />
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <a href="{{ route('leave-requests.file', $leave) }}" target="_blank"
                                       class="text-xs font-semibold text-blue-600 hover:text-blue-800 underline">
                                        Lihat Bukti
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-leave-status-badge :status="$leave->status" />
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('dosen.leave-requests.show', $leave) }}"
                                       class="inline-flex items-center rounded-lg {{ $leave->status === 'Pending' ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'border border-slate-300 bg-white hover:bg-slate-50 text-slate-700' }} px-3.5 py-1.5 text-xs font-semibold shadow-sm transition">
                                        {{ $leave->status === 'Pending' ? 'Verifikasi' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Tidak ada data pengajuan izin/sakit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($leaveRequests->hasPages())
                <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $leaveRequests->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
