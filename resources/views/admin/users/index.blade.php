<x-app-layout>
    <x-slot name="title">Kelola Pengguna</x-slot>
    <x-slot name="header">Manajemen Akun Pengguna</x-slot>

    <div class="space-y-5">
        <!-- Action & Filter Bar -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Akun Admin, Dosen, dan Mahasiswa</h2>
                    <p class="text-xs text-slate-500">Kelola data akun pengguna, NIM/NIDN, kelas, dan hak akses sistem.</p>
                </div>
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Pengguna</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, email, NIM/NIDN..."
                       class="rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">

                <select name="role" class="rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="dosen" @selected(request('role') === 'dosen')>Dosen</option>
                    <option value="mahasiswa" @selected(request('role') === 'mahasiswa')>Mahasiswa</option>
                </select>

                <select name="kelas" class="rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasList as $kelas)
                        <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition">
                        Filter
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Nama & Email</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">NIM / NIDN</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Role</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Kelas</th>
                            <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($users as $index => $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 text-slate-500">{{ $users->firstItem() + $index }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->email }}</p>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-700">{{ $item->nim_nidn }}</td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $roleClasses = match ($item->role) {
                                            'admin' => 'bg-blue-900 text-white',
                                            'dosen' => 'bg-blue-100 text-blue-800',
                                            default => 'bg-slate-100 text-slate-800',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleClasses }}">
                                        {{ $item->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 font-medium">{{ $item->kelas ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.users.edit', $item) }}"
                                           class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 transition">
                                            Edit
                                        </a>
                                        @if ($item->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $item) }}"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($item->name) }}? Semua data terkait juga akan dihapus.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 italic px-2">Aktif</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Tidak ditemukan data pengguna yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
