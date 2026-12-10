<x-app-layout>
    <x-slot name="title">Tambah Jadwal</x-slot>
    <x-slot name="header">Tambah Jadwal Mata Kuliah</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="mb-6 pb-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Formulir Jadwal Baru</h2>
                    <p class="text-xs text-slate-500">Tentukan mata kuliah, kelas, dosen pengampu, waktu kuliah, dan toleransi keterlambatan.</p>
                </div>
                <a href="{{ route('admin.schedules.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali</a>
            </div>

            <form method="POST" action="{{ route('admin.schedules.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kode_mk" class="block text-sm font-medium text-slate-700 mb-1">Kode Mata Kuliah <span class="text-red-500">*</span></label>
                        <input id="kode_mk" type="text" name="kode_mk" value="{{ old('kode_mk') }}" required
                               placeholder="Contoh: 22TIF0433"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600 uppercase">
                        @error('kode_mk')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kelas" class="block text-sm font-medium text-slate-700 mb-1">Kelas <span class="text-red-500">*</span></label>
                        <input id="kelas" type="text" name="kelas" value="{{ old('kelas', '07TPLP023') }}" required
                               placeholder="Contoh: 07TPLP023"
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600 uppercase">
                        @error('kelas')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="nama_mk" class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Kuliah <span class="text-red-500">*</span></label>
                    <input id="nama_mk" type="text" name="nama_mk" value="{{ old('nama_mk') }}" required
                           placeholder="Contoh: Pemrograman Web 2"
                           class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                    @error('nama_mk')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="dosen_id" class="block text-sm font-medium text-slate-700 mb-1">Dosen Pengampu <span class="text-red-500">*</span></label>
                    <select id="dosen_id" name="dosen_id" required
                            class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">-- Pilih Dosen Pengampu --</option>
                        @foreach ($dosenList as $dosen)
                            <option value="{{ $dosen->id }}" @selected((string) old('dosen_id') === (string) $dosen->id)>
                                {{ $dosen->name }} ({{ $dosen->nim_nidn }})
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="hari" class="block text-sm font-medium text-slate-700 mb-1">Hari <span class="text-red-500">*</span></label>
                        <select id="hari" name="hari" required
                                class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                            <option value="">-- Pilih Hari --</option>
                            @foreach ($hariList as $hari)
                                <option value="{{ $hari }}" @selected(old('hari') === $hari)>{{ $hari }}</option>
                            @endforeach
                        </select>
                        @error('hari')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="toleransi_menit" class="block text-sm font-medium text-slate-700 mb-1">Toleransi Keterlambatan (Menit) <span class="text-red-500">*</span></label>
                        <input id="toleransi_menit" type="number" name="toleransi_menit" min="0" max="120"
                               value="{{ old('toleransi_menit', 15) }}" required
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('toleransi_menit')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="jam_mulai" class="block text-sm font-medium text-slate-700 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
                        <input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai', '08:00') }}" required
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('jam_mulai')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_selesai" class="block text-sm font-medium text-slate-700 mb-1">Jam Selesai <span class="text-red-500">*</span></label>
                        <input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai', '09:40') }}" required
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('jam_selesai')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200">
                    <a href="{{ route('admin.schedules.index') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white shadow-sm transition">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
