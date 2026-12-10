<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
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

        $allSchedules = Schedule::with('dosen')
            ->where('kelas', $mahasiswa->kelas)
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END")
            ->orderBy('jam_mulai')
            ->get();

        return view('mahasiswa.attendance.index', compact(
            'mahasiswa',
            'now',
            'todayDate',
            'hariIni',
            'todaySchedules',
            'todayAttendances',
            'allSchedules'
        ));
    }

    public function checkIn(Request $request, Schedule $schedule): RedirectResponse
    {
        $mahasiswa = $request->user();
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $hariIni = Schedule::hariIni($now);

        if ($schedule->kelas !== $mahasiswa->kelas) {
            abort(403, 'Anda tidak terdaftar pada kelas jadwal mata kuliah ini.');
        }

        if ($schedule->hari !== $hariIni) {
            return redirect()
                ->back()
                ->with('error', 'Presensi hanya dapat dilakukan pada hari jadwal mata kuliah berlangsung (' . $schedule->hari . ').');
        }

        $alreadyAttended = Attendance::where('user_id', $mahasiswa->id)
            ->where('schedule_id', $schedule->id)
            ->whereDate('tanggal', $todayDate)
            ->exists();

        if ($alreadyAttended) {
            return redirect()
                ->back()
                ->with('error', 'Anda sudah melakukan presensi untuk mata kuliah "' . $schedule->nama_mk . '" hari ini.');
        }

        // Logika otomatis: bandingkan waktu server saat ini dengan jam_mulai + toleransi_menit
        $batasToleransi = Carbon::parse($todayDate . ' ' . $schedule->jam_mulai, 'Asia/Jakarta')
            ->addMinutes((int) $schedule->toleransi_menit);

        if ($now->lte($batasToleransi)) {
            $status = 'Hadir';
            $keterangan = 'Presensi masuk tepat waktu pada ' . $now->format('H:i') . ' WIB.';
        } else {
            $status = 'Terlambat';
            $menitTerlambat = (int) $batasToleransi->diffInMinutes($now);
            $keterangan = 'Presensi masuk terlambat ' . $menitTerlambat . ' menit melewati batas toleransi (' . $batasToleransi->format('H:i') . ' WIB).';
        }

        try {
            Attendance::create([
                'user_id' => $mahasiswa->id,
                'schedule_id' => $schedule->id,
                'tanggal' => $todayDate,
                'waktu_presensi' => $now->format('H:i:s'),
                'status' => $status,
                'keterangan' => $keterangan,
            ]);
        } catch (QueryException $e) {
            return redirect()
                ->back()
                ->with('error', 'Presensi gagal disimpan karena Anda sudah tercatat pada jadwal dan tanggal hari ini.');
        }

        return redirect()
            ->back()
            ->with('success', 'Presensi masuk untuk "' . $schedule->nama_mk . '" berhasil dicatat dengan status: ' . $status . ' (' . $now->format('H:i') . ' WIB).');
    }

    public function history(Request $request): View
    {
        $mahasiswa = $request->user();

        $query = Attendance::with(['schedule.dosen'])
            ->where('user_id', $mahasiswa->id);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->input('tanggal_selesai'));
        }

        if ($request->filled('schedule_id')) {
            $query->where('schedule_id', $request->integer('schedule_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $summaryRaw = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'Hadir' => (int) ($summaryRaw['Hadir'] ?? 0),
            'Terlambat' => (int) ($summaryRaw['Terlambat'] ?? 0),
            'Izin' => (int) ($summaryRaw['Izin'] ?? 0),
            'Sakit' => (int) ($summaryRaw['Sakit'] ?? 0),
            'Alpha' => (int) ($summaryRaw['Alpha'] ?? 0),
        ];

        $attendances = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('waktu_presensi')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $schedules = Schedule::where('kelas', $mahasiswa->kelas)
            ->orderBy('nama_mk')
            ->get();

        $statusList = Attendance::STATUS_LIST;

        return view('mahasiswa.attendance.history', compact(
            'attendances',
            'summary',
            'schedules',
            'statusList'
        ));
    }
}
