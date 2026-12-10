<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $hariIni = Schedule::hariIni($now);

        $totalMahasiswa = User::mahasiswa()->count();
        $totalDosen = User::dosen()->count();
        $totalMataKuliah = Schedule::count();
        $pendingLeaveRequests = LeaveRequest::where('status', 'Pending')->count();

        $todayStatsRaw = Attendance::whereDate('tanggal', $todayDate)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hadirHariIni = (int) ($todayStatsRaw['Hadir'] ?? 0);
        $terlambatHariIni = (int) ($todayStatsRaw['Terlambat'] ?? 0);
        $izinHariIni = (int) ($todayStatsRaw['Izin'] ?? 0);
        $sakitHariIni = (int) ($todayStatsRaw['Sakit'] ?? 0);
        $izinSakitHariIni = $izinHariIni + $sakitHariIni;
        $alphaHariIni = (int) ($todayStatsRaw['Alpha'] ?? 0);

        $todaySchedules = Schedule::with('dosen')
            ->withCount([
                'attendances as attendances_today_count' => fn ($q) => $q->whereDate('tanggal', $todayDate),
            ])
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        $recentAttendances = Attendance::with(['user', 'schedule'])
            ->latest('tanggal')
            ->latest('id')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'now',
            'hariIni',
            'totalMahasiswa',
            'totalDosen',
            'totalMataKuliah',
            'pendingLeaveRequests',
            'hadirHariIni',
            'terlambatHariIni',
            'izinHariIni',
            'sakitHariIni',
            'izinSakitHariIni',
            'alphaHariIni',
            'todaySchedules',
            'recentAttendances'
        ));
    }
}
