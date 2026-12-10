<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = $request->user();
        $now = Carbon::now('Asia/Jakarta');
        $hariIni = Schedule::hariIni($now);

        $schedules = Schedule::where('dosen_id', $dosen->id)
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END")
            ->orderBy('jam_mulai')
            ->get();

        $tanggal = $request->input('tanggal', $now->toDateString());
        $selectedSchedule = null;

        if ($request->filled('schedule_id')) {
            $selectedSchedule = Schedule::findOrFail($request->integer('schedule_id'));
            if ($selectedSchedule->dosen_id !== $dosen->id) {
                abort(403, 'Anda tidak berwenang memantau jadwal mata kuliah dosen lain.');
            }
        } elseif ($schedules->isNotEmpty()) {
            $selectedSchedule = $schedules->firstWhere('hari', $hariIni) ?? $schedules->first();
        }

        $mahasiswaList = collect();
        $attendancesByUser = collect();
        $canMarkAlpha = false;
        $belumPresensiCount = 0;
        $stats = [
            'Hadir' => 0,
            'Terlambat' => 0,
            'Izin' => 0,
            'Sakit' => 0,
            'Alpha' => 0,
            'Belum' => 0,
        ];

        if ($selectedSchedule) {
            $mahasiswaList = User::mahasiswa()
                ->where('kelas', $selectedSchedule->kelas)
                ->orderBy('nim_nidn')
                ->get();

            $attendancesByUser = Attendance::where('schedule_id', $selectedSchedule->id)
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('user_id');

            $canMarkAlpha = $selectedSchedule->sudahBerakhir($tanggal);

            foreach ($mahasiswaList as $mhs) {
                $att = $attendancesByUser->get($mhs->id);
                if ($att) {
                    $stats[$att->status] = ($stats[$att->status] ?? 0) + 1;
                } else {
                    $stats['Belum']++;
                }
            }

            $belumPresensiCount = $stats['Belum'];
        }

        return view('dosen.monitoring.index', compact(
            'now',
            'schedules',
            'selectedSchedule',
            'tanggal',
            'mahasiswaList',
            'attendancesByUser',
            'canMarkAlpha',
            'belumPresensiCount',
            'stats'
        ));
    }

    public function markAlpha(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'user_id' => ['required', 'exists:users,id'],
            'tanggal' => ['required', 'date'],
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        if ($schedule->dosen_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang mengubah data presensi mata kuliah ini.');
        }

        $mahasiswa = User::findOrFail($validated['user_id']);
        if (! $mahasiswa->isMahasiswa() || $mahasiswa->kelas !== $schedule->kelas) {
            return redirect()->back()->with('error', 'Mahasiswa tidak terdaftar pada kelas mata kuliah ini.');
        }

        if (! $schedule->sudahBerakhir($validated['tanggal'])) {
            return redirect()
                ->back()
                ->with('error', 'Status Alpha hanya dapat diberikan setelah jadwal perkuliahan berakhir (' . $schedule->jamSelesaiFormatted() . ' WIB).');
        }

        $alreadyExists = Attendance::where('user_id', $mahasiswa->id)
            ->where('schedule_id', $schedule->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if ($alreadyExists) {
            return redirect()
                ->back()
                ->with('error', 'Mahasiswa "' . $mahasiswa->name . '" sudah memiliki catatan presensi pada tanggal tersebut.');
        }

        Attendance::create([
            'user_id' => $mahasiswa->id,
            'schedule_id' => $schedule->id,
            'tanggal' => $validated['tanggal'],
            'waktu_presensi' => null,
            'status' => 'Alpha',
            'keterangan' => 'Ditandai Alpha oleh dosen karena tidak melakukan presensi setelah jadwal berakhir.',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Mahasiswa "' . $mahasiswa->name . '" berhasil ditandai Alpha.');
    }

    public function markAlphaBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'tanggal' => ['required', 'date'],
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        if ($schedule->dosen_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang mengubah data presensi mata kuliah ini.');
        }

        if (! $schedule->sudahBerakhir($validated['tanggal'])) {
            return redirect()
                ->back()
                ->with('error', 'Penandaan Alpha massal hanya tersedia setelah jadwal perkuliahan berakhir (' . $schedule->jamSelesaiFormatted() . ' WIB).');
        }

        $existingUserIds = Attendance::where('schedule_id', $schedule->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->pluck('user_id');

        $missingStudents = User::mahasiswa()
            ->where('kelas', $schedule->kelas)
            ->whereNotIn('id', $existingUserIds)
            ->get();

        if ($missingStudents->isEmpty()) {
            return redirect()
                ->back()
                ->with('error', 'Seluruh mahasiswa pada kelas ini sudah memiliki catatan presensi.');
        }

        DB::transaction(function () use ($missingStudents, $schedule, $validated) {
            foreach ($missingStudents as $student) {
                Attendance::create([
                    'user_id' => $student->id,
                    'schedule_id' => $schedule->id,
                    'tanggal' => $validated['tanggal'],
                    'waktu_presensi' => null,
                    'status' => 'Alpha',
                    'keterangan' => 'Ditandai Alpha oleh dosen karena tidak melakukan presensi setelah jadwal berakhir.',
                ]);
            }
        });

        return redirect()
            ->back()
            ->with('success', $missingStudents->count() . ' mahasiswa yang belum melakukan presensi berhasil ditandai Alpha.');
    }
}
