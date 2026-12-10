<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = $request->user();
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $hariIni = Schedule::hariIni($now);

        $schedules = Schedule::where('dosen_id', $dosen->id)
            ->withCount([
                'attendances as attendances_today_count' => fn ($q) => $q->whereDate('tanggal', $todayDate),
            ])
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END")
            ->orderBy('jam_mulai')
            ->get();

        $todaySchedules = $schedules->where('hari', $hariIni)->values();

        $scheduleIds = $schedules->pluck('id');
        $kelasList = $schedules->pluck('kelas')->unique()->values();

        $pendingLeaveCount = LeaveRequest::whereIn('schedule_id', $scheduleIds)
            ->where('status', 'Pending')
            ->count();

        $recentPendingLeaves = LeaveRequest::with(['user', 'schedule'])
            ->whereIn('schedule_id', $scheduleIds)
            ->where('status', 'Pending')
            ->latest()
            ->limit(5)
            ->get();

        $totalAttendancesToday = Attendance::whereIn('schedule_id', $scheduleIds)
            ->whereDate('tanggal', $todayDate)
            ->count();

        $totalMahasiswaDiampu = $kelasList->isNotEmpty()
            ? User::mahasiswa()->whereIn('kelas', $kelasList)->count()
            : 0;

        return view('dosen.dashboard', compact(
            'now',
            'hariIni',
            'todayDate',
            'schedules',
            'todaySchedules',
            'pendingLeaveCount',
            'recentPendingLeaves',
            'totalAttendancesToday',
            'totalMahasiswaDiampu'
        ));
    }
}
