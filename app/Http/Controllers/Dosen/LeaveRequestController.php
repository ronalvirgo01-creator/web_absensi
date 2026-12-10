<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $dosenId = $request->user()->id;

        $schedules = Schedule::where('dosen_id', $dosenId)
            ->orderBy('nama_mk')
            ->get();

        $scheduleIds = $schedules->pluck('id');

        $baseQuery = LeaveRequest::whereIn('schedule_id', $scheduleIds);

        $statusCounts = [
            'Semua' => (clone $baseQuery)->count(),
            'Pending' => (clone $baseQuery)->where('status', 'Pending')->count(),
            'Disetujui' => (clone $baseQuery)->where('status', 'Disetujui')->count(),
            'Ditolak' => (clone $baseQuery)->where('status', 'Ditolak')->count(),
        ];

        $query = LeaveRequest::with(['user', 'schedule', 'approver'])
            ->whereIn('schedule_id', $scheduleIds);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('schedule_id')) {
            $query->where('schedule_id', $request->integer('schedule_id'));
        }

        $leaveRequests = $query
            ->orderByRaw("CASE status WHEN 'Pending' THEN 1 WHEN 'Disetujui' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dosen.leave-requests.index', compact(
            'leaveRequests',
            'schedules',
            'statusCounts'
        ));
    }

    public function show(Request $request, LeaveRequest $leaveRequest): View
    {
        $leaveRequest->load(['user', 'schedule.dosen', 'approver']);

        if (! $leaveRequest->schedule || $leaveRequest->schedule->dosen_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang memverifikasi pengajuan izin/sakit mata kuliah dosen lain.');
        }

        return view('dosen.leave-requests.show', compact('leaveRequest'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $leaveRequest->load('schedule', 'user');

        if (! $leaveRequest->schedule || $leaveRequest->schedule->dosen_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang menyetujui pengajuan izin/sakit ini.');
        }

        if ($leaveRequest->status !== 'Pending') {
            return redirect()
                ->route('dosen.leave-requests.show', $leaveRequest)
                ->with('error', 'Pengajuan ini sudah diverifikasi sebelumnya dengan status "' . $leaveRequest->status . '".');
        }

        $validated = $request->validate([
            'catatan_dosen' => ['nullable', 'string', 'max:500'],
        ], [
            'catatan_dosen.max' => 'Catatan dosen maksimal 500 karakter.',
        ]);

        $catatan = trim((string) ($validated['catatan_dosen'] ?? ''));

        DB::transaction(function () use ($leaveRequest, $request, $catatan) {
            $leaveRequest->update([
                'status' => 'Disetujui',
                'approved_by' => $request->user()->id,
                'catatan_dosen' => $catatan !== '' ? $catatan : 'Pengajuan disetujui oleh dosen pengampu.',
            ]);

            // Logika otomatis: buat atau perbarui data presensi dengan status Izin / Sakit
            Attendance::updateOrCreate(
                [
                    'user_id' => $leaveRequest->user_id,
                    'schedule_id' => $leaveRequest->schedule_id,
                    'tanggal' => $leaveRequest->tanggal->toDateString(),
                ],
                [
                    'waktu_presensi' => null,
                    'status' => $leaveRequest->jenis_izin,
                    'keterangan' => $leaveRequest->jenis_izin . ' disetujui dosen: ' . $leaveRequest->alasan,
                ]
            );
        });

        return redirect()
            ->route('dosen.leave-requests.index')
            ->with('success', 'Pengajuan ' . $leaveRequest->jenis_izin . ' atas nama "' . $leaveRequest->user->name . '" disetujui dan status presensi otomatis diperbarui.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $leaveRequest->load('schedule', 'user');

        if (! $leaveRequest->schedule || $leaveRequest->schedule->dosen_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang menolak pengajuan izin/sakit ini.');
        }

        if ($leaveRequest->status !== 'Pending') {
            return redirect()
                ->route('dosen.leave-requests.show', $leaveRequest)
                ->with('error', 'Pengajuan ini sudah diverifikasi sebelumnya dengan status "' . $leaveRequest->status . '".');
        }

        $validated = $request->validate([
            'catatan_dosen' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'catatan_dosen.required' => 'Alasan penolakan wajib diisi agar mahasiswa mengetahui penyebabnya.',
            'catatan_dosen.min' => 'Catatan penolakan minimal 5 karakter.',
            'catatan_dosen.max' => 'Catatan penolakan maksimal 500 karakter.',
        ]);

        $leaveRequest->update([
            'status' => 'Ditolak',
            'approved_by' => $request->user()->id,
            'catatan_dosen' => trim($validated['catatan_dosen']),
        ]);

        return redirect()
            ->route('dosen.leave-requests.index')
            ->with('success', 'Pengajuan ' . $leaveRequest->jenis_izin . ' atas nama "' . $leaveRequest->user->name . '" telah ditolak.');
    }
}
