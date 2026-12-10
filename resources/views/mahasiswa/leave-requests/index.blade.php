<x-app-layout>
    <x-slot name="title">Pengajuan Izin & Sakit</x-slot>
    <x-slot name="header">Riwayat Pengajuan Izin & Sakit</x-slot>

    <div class="space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Pengajuan Izin / Sakit Anda</h2>
                <p class="text-xs text-slate-500">Jika pengajuan disetujui dosen, data kehadiran Anda akan otomatis diperbarui di sistem.</p>
            </div>
            <a href="{{ route('mahasiswa.leave-requests.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Ajukan Izin / Sakit</span>
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Tanggal</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Mata Kuliah</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Jenis</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Alasan & Bukti</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Catatan Dosen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($leaveRequests as $index => $leave)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 text-slate-500">{{ $leaveRequests->firstItem() + $index }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-800">{{ $leave->tanggal->format('d M Y') }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $leave->schedule?->nama_mk ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $leave->schedule?->dosen?->name ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$leave->jenis_izin" />
                                </td>
                                <td class="px-5 py-3.5 max-w-xs">
                                    <p class="text-xs text-slate-700">{{ $leave->alasan }}</p>
                                    <div class="mt-1.5 flex items-center gap-3">
                                        <a href="{{ route('leave-requests.file', $leave) }}" target="_blank"
                                           class="text-xs font-semibold text-blue-600 hover:text-blue-800 underline">
                                            Lihat Bukti
                                        </a>
                                        <a href="{{ route('leave-requests.file', [$leave, 'download' => 1]) }}"
                                           class="text-xs font-medium text-slate-600 hover:text-slate-900 underline">
                                            Unduh
                                        </a>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-leave-status-badge :status="$leave->status" />
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600 max-w-xs">
                                    @if ($leave->catatan_dosen)
                                        <p class="text-slate-800">{{ $leave->catatan_dosen }}</p>
                                        @if ($leave->approver)
                                            <p class="mt-0.5 text-[11px] text-slate-400">— {{ $leave->approver->name }}</p>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic">Menunggu verifikasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Anda belum pernah mengajukan izin atau sakit.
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
