<x-app-layout>
    <x-slot name="title">Tambah Pengguna</x-slot>
    <x-slot name="header">Tambah Akun Pengguna Baru</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="mb-6 pb-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Formulir Tambah Pengguna</h2>
                    <p class="text-xs text-slate-500">Lengkapi data akun Admin, Dosen, atau Mahasiswa.</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali</a>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}"
                  x-data="{ role: '{{ old('role', 'mahasiswa') }}' }"
                  class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Masukkan nama lengkap"
                           class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               placeholder="nama@unpam.ac.id"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Role Akses <span class="text-red-500">*</span></label>
                        <select id="role" name="role" x-model="role" required
                                class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                            <option value="admin">Admin</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nim_nidn" class="block text-sm font-medium text-slate-700 mb-1">
                            <span x-text="role === 'mahasiswa' ? 'NIM' : (role === 'dosen' ? 'NIDN' : 'Kode Admin')">NIM / NIDN</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input id="nim_nidn" type="text" name="nim_nidn" value="{{ old('nim_nidn') }}" required
                               placeholder="Contoh: 231011402704"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('nim_nidn')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="role === 'mahasiswa'" x-transition>
                        <label for="kelas" class="block text-sm font-medium text-slate-700 mb-1">Kelas <span class="text-red-500">*</span></label>
                        <input id="kelas" type="text" name="kelas" value="{{ old('kelas', '07TPLP023') }}"
                               :required="role === 'mahasiswa'"
                               placeholder="Contoh: 07TPLP023"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600 uppercase">
                        @error('kelas')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password <span class="text-red-500">*</span></label>
                        <input id="password" type="password" name="password" required
                               placeholder="Minimal 8 karakter"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                               placeholder="Ulangi password"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200">
                    <a href="{{ route('admin.users.index') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white shadow-sm transition">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
