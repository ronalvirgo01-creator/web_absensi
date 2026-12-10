<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Masuk ke Akun Anda</h2>
        <p class="mt-1 text-sm text-slate-500">Gunakan email dan password yang terdaftar untuk mengakses SiPresensi.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="contoh: leonardo@unpam.ac.id"
                   class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan password Anda"
                   class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-600">
                <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
            </label>

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                    Daftar Mahasiswa
                </a>
            @endif
        </div>

        <button type="submit"
                class="w-full mt-2 inline-flex justify-center items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <span>Masuk</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </button>
    </form>

    <!-- Panduan Akun Testing -->
    <div class="mt-6 pt-5 border-t border-slate-200">
        <p class="text-xs font-semibold text-blue-900 uppercase tracking-wider mb-2">Akun Demo Testing (Password: password123)</p>
        <div class="grid grid-cols-1 gap-1.5 text-xs text-slate-600 bg-slate-50 border border-slate-200 rounded-lg p-3">
            <div class="flex justify-between">
                <span class="font-medium text-slate-800">Admin:</span>
                <span class="font-mono text-blue-700">admin@unpam.ac.id</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium text-slate-800">Dosen:</span>
                <span class="font-mono text-blue-700">dosen1@unpam.ac.id</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium text-slate-800">Mahasiswa:</span>
                <span class="font-mono text-blue-700">leonardo@unpam.ac.id</span>
            </div>
        </div>
    </div>
</x-guest-layout>
