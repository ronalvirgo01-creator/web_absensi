<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = $request->user();
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $hariIni = Schedule::hariIni($now);

        $todaySchedules = Schedule::with('dosen')
            ->where('kelas', $mahasiswa->kelas)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        $todayAttendances = Attendance::where('user_id', $mahasiswa->id)
            ->whereDate('tanggal', $todayDate)
            ->get()
            ->keyBy('schedule_id');

        $statsRaw = Attendance::where('user_id', $mahasiswa->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'Hadir' => (int) ($statsRaw['Hadir'] ?? 0),
            'Terlambat' => (int) ($statsRaw['Terlambat'] ?? 0),
            'Izin' => (int) ($statsRaw['Izin'] ?? 0),
            'Sakit' => (int) ($statsRaw['Sakit'] ?? 0),
            'Alpha' => (int) ($statsRaw['Alpha'] ?? 0),
        ];

        $totalPresensi = array_sum($stats);
        $persentaseKehadiran = $totalPresensi > 0
            ? round((($stats['Hadir'] + $stats['Terlambat']) / $totalPresensi) * 100, 1)
            : 0;

        $recentLeaveRequests = LeaveRequest::with('schedule')
            ->where('user_id', $mahasiswa->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'now',
            'hariIni',
            'todayDate',
            'todaySchedules',
            'todayAttendances',
            'stats',
            'totalPresensi',
            'persentaseKehadiran',
            'recentLeaveRequests'
        ));
    }
}
