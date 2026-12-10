<x-app-layout>
    <x-slot name="title">Profil Akun</x-slot>
    <x-slot name="header">Profil & Pengaturan Akun</x-slot>

    <div class="space-y-6">
        <!-- Ringkasan Identitas Akun -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Informasi Identitas Akademik</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-lg bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs font-medium text-slate-500 uppercase">Role Akses</p>
                    <p class="mt-1 text-sm font-bold text-blue-900">{{ $user->roleLabel() }}</p>
                </div>
                <div class="rounded-lg bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs font-medium text-slate-500 uppercase">NIM / NIDN</p>
                    <p class="mt-1 text-sm font-bold text-slate-900 font-mono">{{ $user->nim_nidn }}</p>
                </div>
                <div class="rounded-lg bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs font-medium text-slate-500 uppercase">Kelas</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $user->kelas ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Edit Informasi Profil -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="max-w-xl">
                <h2 class="text-base font-bold text-slate-900">Perbarui Informasi Profil</h2>
                <p class="mt-1 text-sm text-slate-500">Perbarui nama lengkap dan alamat email akun Anda.</p>

                <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit"
                                class="inline-flex items-center rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition">
                            Simpan Perubahan
                        </button>
                        @if (session('status') === 'profile-updated')
                            <span class="text-sm font-medium text-green-700">Profil berhasil disimpan.</span>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Ubah Password -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="max-w-xl">
                <h2 class="text-base font-bold text-slate-900">Ubah Password</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan password yang kuat dan tidak mudah ditebak untuk menjaga keamanan akun.</p>

                <form method="post" action="{{ route('password.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <label for="update_password_current_password" class="block text-sm font-medium text-slate-700 mb-1">Password Saat Ini</label>
                        <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('current_password', 'updatePassword')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="update_password_password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                        <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('password', 'updatePassword')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="update_password_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('password_confirmation', 'updatePassword')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit"
                                class="inline-flex items-center rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition">
                            Perbarui Password
                        </button>
                        @if (session('status') === 'password-updated')
                            <span class="text-sm font-medium text-green-700">Password berhasil diperbarui.</span>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
