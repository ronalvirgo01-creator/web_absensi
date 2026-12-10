<x-app-layout>
    <x-slot name="title">Jadwal Mata Kuliah</x-slot>
    <x-slot name="header">Manajemen Jadwal Mata Kuliah</x-slot>

    <div class="space-y-5">
        <!-- Action & Filter Bar -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Jadwal Perkuliahan</h2>
                    <p class="text-xs text-slate-500">Atur mata kuliah, kelas, dosen pengampu, jam kuliah, dan toleransi keterlambatan.</p>
                </div>
                <a href="{{ route('admin.schedules.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Jadwal</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.schedules.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari kode / nama MK..."
                       class="rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">

                <select name="hari" class="rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Hari</option>
                    @foreach ($hariList as $hari)
                        <option value="{{ $hari }}" @selected(request('hari') === $hari)>{{ $hari }}</option>
                    @endforeach
                </select>

                <select name="kelas" class="rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasList as $kelas)
                        <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                    @endforeach
                </select>

                <select name="dosen_id" class="rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Dosen</option>
                    @foreach ($dosenList as $dosen)
                        <option value="{{ $dosen->id }}" @selected((string) request('dosen_id') === (string) $dosen->id)>
                            {{ $dosen->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition">
                        Filter
                    </button>
                    <a href="{{ route('admin.schedules.index') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Schedules Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Mata Kuliah</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Kelas</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Dosen Pengampu</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Hari & Jam</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Toleransi</th>
                            <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($schedules as $index => $schedule)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 text-slate-500">{{ $schedules->firstItem() + $index }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $schedule->nama_mk }}</p>
                                    <p class="text-xs font-mono text-blue-700">{{ $schedule->kode_mk }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center rounded-md bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-semibold text-blue-800">
                                        {{ $schedule->kelas }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-slate-800">{{ $schedule->dosen?->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ $schedule->dosen?->nim_nidn ?? '' }}</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <p class="font-semibold text-slate-900">{{ $schedule->hari }}</p>
                                    <p class="text-xs text-slate-500">{{ $schedule->jamMulaiFormatted() }} - {{ $schedule->jamSelesaiFormatted() }} WIB</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                        {{ $schedule->toleransi_menit }} menit
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.schedules.edit', $schedule) }}"
                                           class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}"
                                              onsubmit="return confirm('Hapus jadwal {{ addslashes($schedule->nama_mk) }} ({{ $schedule->kelas }})? Data presensi terkait jadwal ini akan ikut terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Belum ada jadwal mata kuliah yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($schedules->hasPages())
                <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $schedules->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
