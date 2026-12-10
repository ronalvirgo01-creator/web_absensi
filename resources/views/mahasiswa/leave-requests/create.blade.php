<x-app-layout>
    <x-slot name="title">Ajukan Izin / Sakit</x-slot>
    <x-slot name="header">Formulir Pengajuan Izin / Sakit</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="mb-6 pb-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Ajukan Izin atau Sakit</h2>
                    <p class="text-xs text-slate-500">Unggah surat dokter atau surat keterangan izin resmi (format JPG, PNG, atau PDF, maks. 2 MB).</p>
                </div>
                <a href="{{ route('mahasiswa.leave-requests.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali</a>
            </div>

            <form method="POST" action="{{ route('mahasiswa.leave-requests.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="schedule_id" class="block text-sm font-medium text-slate-700 mb-1">Pilih Jadwal Mata Kuliah <span class="text-red-500">*</span></label>
                    <select id="schedule_id" name="schedule_id" required
                            class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach ($schedules as $schedule)
                            <option value="{{ $schedule->id }}" @selected((string) old('schedule_id') === (string) $schedule->id)>
                                {{ $schedule->nama_mk }} ({{ $schedule->kode_mk }}) — {{ $schedule->hari }}, {{ $schedule->jamMulaiFormatted() }} ({{ $schedule->dosen?->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('schedule_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_izin" class="block text-sm font-medium text-slate-700 mb-1">Jenis Pengajuan <span class="text-red-500">*</span></label>
                        <select id="jenis_izin" name="jenis_izin" required
                                class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Izin" @selected(old('jenis_izin') === 'Izin')>Izin</option>
                            <option value="Sakit" @selected(old('jenis_izin') === 'Sakit')>Sakit</option>
                        </select>
                        @error('jenis_izin')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Perkuliahan <span class="text-red-500">*</span></label>
                        <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::now('Asia/Jakarta')->toDateString()) }}" required
                               class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                        @error('tanggal')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="alasan" class="block text-sm font-medium text-slate-700 mb-1">Alasan Lengkap <span class="text-red-500">*</span></label>
                    <textarea id="alasan" name="alasan" rows="4" required
                              placeholder="Jelaskan alasan ketidakhadiran Anda secara singkat dan jelas..."
                              class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">{{ old('alasan') }}</textarea>
                    @error('alasan')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="bukti_file" class="block text-sm font-medium text-slate-700 mb-1">Upload File Bukti <span class="text-red-500">*</span></label>
                    <input id="bukti_file" type="file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" required
                           class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-300 rounded-lg cursor-pointer">
                    <p class="mt-1.5 text-xs text-slate-500">Format didukung: JPG, JPEG, PNG, atau PDF. Ukuran maksimal 2 MB.</p>
                    @error('bukti_file')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200">
                    <a href="{{ route('mahasiswa.leave-requests.index') }}"
                       class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white shadow-sm transition">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
