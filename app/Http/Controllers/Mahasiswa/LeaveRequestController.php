<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreLeaveRequestRequest;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = $request->user();

        $leaveRequests = LeaveRequest::with(['schedule.dosen', 'approver'])
            ->where('user_id', $mahasiswa->id)
            ->latest()
            ->paginate(10);

        return view('mahasiswa.leave-requests.index', compact('leaveRequests'));
    }

    public function create(Request $request): View
    {
        $mahasiswa = $request->user();

        $schedules = Schedule::with('dosen')
            ->where('kelas', $mahasiswa->kelas)
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END")
            ->orderBy('jam_mulai')
            ->get();

        return view('mahasiswa.leave-requests.create', compact('schedules'));
    }

    public function store(StoreLeaveRequestRequest $request): RedirectResponse
    {
        $mahasiswa = $request->user();
        $validated = $request->validated();

        $duplicate = LeaveRequest::where('user_id', $mahasiswa->id)
            ->where('schedule_id', $validated['schedule_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->whereIn('status', ['Pending', 'Disetujui'])
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Anda sudah memiliki pengajuan izin/sakit yang masih diproses atau disetujui untuk jadwal dan tanggal tersebut.');
        }

        $buktiPath = $request->file('bukti_file')->store('bukti_izin', 'public');

        LeaveRequest::create([
            'user_id' => $mahasiswa->id,
            'schedule_id' => $validated['schedule_id'],
            'jenis_izin' => $validated['jenis_izin'],
            'tanggal' => $validated['tanggal'],
            'alasan' => trim($validated['alasan']),
            'bukti_file' => $buktiPath,
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('mahasiswa.leave-requests.index')
            ->with('success', 'Pengajuan ' . $validated['jenis_izin'] . ' berhasil dikirim dan sedang menunggu verifikasi dosen pengampu.');
    }
}
