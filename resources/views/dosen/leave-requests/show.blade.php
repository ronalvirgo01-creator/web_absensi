<x-app-layout>
    <x-slot name="title">Detail Pengajuan Izin</x-slot>
    <x-slot name="header">Detail & Verifikasi Pengajuan Izin/Sakit</x-slot>

    <div class="space-y-6">
        <div>
            <a href="{{ route('dosen.leave-requests.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700">
                &larr; Kembali ke Daftar Pengajuan
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informasi Pengajuan -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-200">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Informasi Pengajuan Mahasiswa</h2>
                            <p class="text-xs text-slate-500">Diajukan pada {{ $leaveRequest->created_at->format('d M Y, H:i') }} WIB</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$leaveRequest->jenis_izin" />
                            <x-leave-status-badge :status="$leaveRequest->status" />
                        </div>
                    </div>

                    <dl class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="rounded-lg bg-slate-50 border border-slate-200 p-3.5">
                            <dt class="text-xs font-semibold uppercase text-slate-500">Nama Mahasiswa</dt>
                            <dd class="mt-1 font-bold text-slate-900">{{ $leaveRequest->user?->name ?? '-' }}</dd>
                            <dd class="text-xs font-mono text-slate-500">NIM: {{ $leaveRequest->user?->nim_nidn }} • Kelas {{ $leaveRequest->user?->kelas }}</dd>
                        </div>

                        <div class="rounded-lg bg-slate-50 border border-slate-200 p-3.5">
                            <dt class="text-xs font-semibold uppercase text-slate-500">Mata Kuliah</dt>
                            <dd class="mt-1 font-bold text-slate-900">{{ $leaveRequest->schedule?->nama_mk ?? '-' }}</dd>
                            <dd class="text-xs text-slate-500">
                                {{ $leaveRequest->schedule?->kode_mk }} • {{ $leaveRequest->schedule?->hari }} ({{ $leaveRequest->schedule?->jamMulaiFormatted() }}-{{ $leaveRequest->schedule?->jamSelesaiFormatted() }})
                            </dd>
                        </div>

                        <div class="rounded-lg bg-slate-50 border border-slate-200 p-3.5">
                            <dt class="text-xs font-semibold uppercase text-slate-500">Tanggal Izin/Sakit</dt>
                            <dd class="mt-1 font-bold text-blue-900">{{ $leaveRequest->tanggal->format('d F Y') }}</dd>
                        </div>

                        <div class="rounded-lg bg-slate-50 border border-slate-200 p-3.5">
                            <dt class="text-xs font-semibold uppercase text-slate-500">Status Verifikasi</dt>
                            <dd class="mt-1 font-semibold text-slate-800">
                                {{ $leaveRequest->status }}
                                @if ($leaveRequest->approver)
                                    <span class="block text-xs font-normal text-slate-500">Oleh: {{ $leaveRequest->approver->name }}</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5">
                        <h3 class="text-xs font-semibold uppercase text-slate-500 mb-2">Alasan Pengajuan</h3>
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-800 leading-relaxed">
                            {{ $leaveRequest->alasan }}
                        </div>
                    </div>

                    @if ($leaveRequest->catatan_dosen)
                        <div class="mt-4">
                            <h3 class="text-xs font-semibold uppercase text-slate-500 mb-2">Catatan Dosen</h3>
                            <div class="rounded-lg border border-blue-200 bg-blue-50/70 p-4 text-sm text-blue-900">
                                {{ $leaveRequest->catatan_dosen }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Pratinjau File Bukti -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Lampiran Bukti ({{ strtoupper(pathinfo($leaveRequest->bukti_file, PATHINFO_EXTENSION)) }})</h3>
                            <p class="text-xs text-slate-500">{{ basename($leaveRequest->bukti_file) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('leave-requests.file', $leaveRequest) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition">
                                Buka Tab Baru
                            </a>
                            <a href="{{ route('leave-requests.file', [$leaveRequest, 'download' => 1]) }}"
                               class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 px-3 py-1.5 text-xs font-semibold text-white transition">
                                Unduh Bukti
                            </a>
                        </div>
                    </div>

                    @if ($leaveRequest->isImage())
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 flex justify-center">
                            <img src="{{ route('leave-requests.file', $leaveRequest) }}"
                                 alt="Bukti Pengajuan {{ $leaveRequest->jenis_izin }}"
                                 class="max-h-[460px] rounded-lg object-contain shadow-sm">
                        </div>
                    @elseif ($leaveRequest->isPdf())
                        <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-100">
                            <iframe src="{{ route('leave-requests.file', $leaveRequest) }}"
                                    class="w-full h-[500px]"
                                    title="Pratinjau Dokumen PDF"></iframe>
                        </div>
                    @else
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-6 text-center text-sm text-slate-600">
                            File tersedia untuk diunduh melalui tombol "Unduh Bukti" di atas.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Panel Keputusan Verifikasi -->
            <div class="space-y-5">
                @if ($leaveRequest->status === 'Pending')
                    <!-- Form Setujui -->
                    <div class="bg-white rounded-xl border border-green-200 shadow-sm p-5">
                        <h3 class="text-base font-bold text-green-800">Setujui Pengajuan</h3>
                        <p class="mt-1 text-xs text-slate-600">
                            Menyetujui pengajuan akan <strong>otomatis mencatat/memperbarui</strong> data presensi mahasiswa pada tanggal
                            <strong>{{ $leaveRequest->tanggal->format('d M Y') }}</strong> dengan status
                            <strong>{{ $leaveRequest->jenis_izin }}</strong>.
                        </p>

                        <form method="POST" action="{{ route('dosen.leave-requests.approve', $leaveRequest) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="catatan_setuju" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Dosen (Opsional)</label>
                                <textarea id="catatan_setuju" name="catatan_dosen" rows="3"
                                          placeholder="Contoh: Semoga lekas sembuh, materi silakan pelajari di e-learning."
                                          class="w-full rounded-lg border-slate-300 text-sm focus:border-green-600 focus:ring-green-600">{{ old('catatan_dosen') }}</textarea>
                            </div>
                            <button type="submit"
                                    onclick="return confirm('Setujui pengajuan {{ $leaveRequest->jenis_izin }} ini dan perbarui data presensi otomatis?')"
                                    class="w-full inline-flex justify-center items-center gap-2 rounded-lg bg-green-600 hover:bg-green-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Setujui Pengajuan</span>
                            </button>
                        </form>
                    </div>

                    <!-- Form Tolak -->
                    <div class="bg-white rounded-xl border border-red-200 shadow-sm p-5">
                        <h3 class="text-base font-bold text-red-800">Tolak Pengajuan</h3>
                        <p class="mt-1 text-xs text-slate-600">
                            Berikan catatan penolakan yang jelas agar mahasiswa mengetahui alasan penolakan.
                        </p>

                        <form method="POST" action="{{ route('dosen.leave-requests.reject', $leaveRequest) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="catatan_tolak" class="block text-xs font-semibold text-slate-700 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
                                <textarea id="catatan_tolak" name="catatan_dosen" rows="3" required
                                          placeholder="Contoh: Bukti surat keterangan tidak terbaca / tanggal tidak sesuai."
                                          class="w-full rounded-lg border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">{{ old('catatan_dosen') }}</textarea>
                                @error('catatan_dosen')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit"
                                    onclick="return confirm('Yakin menolak pengajuan ini?')"
                                    class="w-full inline-flex justify-center items-center gap-2 rounded-lg bg-red-600 hover:bg-red-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Tolak Pengajuan</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Akhir Pengajuan</p>
                        <div class="mt-3">
                            <x-leave-status-badge :status="$leaveRequest->status" class="text-sm px-4 py-1" />
                        </div>
                        <p class="mt-3 text-xs text-slate-600">
                            Pengajuan ini sudah diverifikasi oleh <strong>{{ $leaveRequest->approver?->name ?? 'Dosen' }}</strong>.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
