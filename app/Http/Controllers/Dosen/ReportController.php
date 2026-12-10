<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = $request->user();

        $schedules = Schedule::where('dosen_id', $dosen->id)
            ->orderBy('nama_mk')
            ->get();

        $query = $this->filteredQuery($request, $dosen->id);
        $summary = $this->calculateSummary(clone $query);
        $attendances = $query->paginate(15)->withQueryString();

        $kelasList = $schedules->pluck('kelas')->unique()->sort()->values();
        $statusList = Attendance::STATUS_LIST;

        return view('dosen.reports.index', compact(
            'attendances',
            'summary',
            'schedules',
            'kelasList',
            'statusList'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        $dosen = $request->user();

        $query = $this->filteredQuery($request, $dosen->id);
        $summary = $this->calculateSummary(clone $query);
        $attendances = $query->get();

        $selectedSchedule = null;
        if ($request->filled('schedule_id')) {
            $selectedSchedule = Schedule::where('dosen_id', $dosen->id)
                ->findOrFail($request->integer('schedule_id'));
        }

        $filters = [
            'tanggal_mulai' => $request->input('tanggal_mulai'),
            'tanggal_selesai' => $request->input('tanggal_selesai'),
            'kelas' => $request->input('kelas'),
            'mata_kuliah' => $selectedSchedule
                ? $selectedSchedule->kode_mk . ' - ' . $selectedSchedule->nama_mk . ' (' . $selectedSchedule->kelas . ')'
                : 'Semua Mata Kuliah Diampu',
            'status' => $request->input('status') ?: 'Semua Status',
        ];

        $pdf = Pdf::loadView('pdf.attendance-report', [
            'title' => 'Laporan Rekapitulasi Kehadiran Mahasiswa',
            'subtitle' => 'Dosen Pengampu: ' . $dosen->name . ' (NIDN: ' . $dosen->nim_nidn . ')',
            'printedBy' => $dosen,
            'printedAt' => Carbon::now('Asia/Jakarta'),
            'filters' => $filters,
            'summary' => $summary,
            'attendances' => $attendances,
        ])->setPaper('a4', 'landscape');

        $filename = 'rekap-presensi-dosen-' . Carbon::now('Asia/Jakarta')->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    private function filteredQuery(Request $request, int $dosenId): Builder
    {
        $query = Attendance::with(['user', 'schedule.dosen'])
            ->whereHas('schedule', fn (Builder $q) => $q->where('dosen_id', $dosenId));

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->input('tanggal_selesai'));
        }

        if ($request->filled('kelas')) {
            $kelas = (string) $request->input('kelas');
            $query->whereHas('schedule', fn (Builder $q) => $q->where('dosen_id', $dosenId)->where('kelas', $kelas));
        }

        if ($request->filled('schedule_id')) {
            $scheduleId = $request->integer('schedule_id');
            $owned = Schedule::where('id', $scheduleId)->where('dosen_id', $dosenId)->exists();
            if (! $owned) {
                abort(403, 'Anda tidak berwenang mengakses laporan mata kuliah dosen lain.');
            }
            $query->where('schedule_id', $scheduleId);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return $query->orderByDesc('tanggal')->orderByDesc('waktu_presensi')->orderByDesc('id');
    }

    /**
     * @return array<string, int>
     */
    private function calculateSummary(Builder $query): array
    {
        $counts = $query->reorder()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hadir = (int) ($counts['Hadir'] ?? 0);
        $terlambat = (int) ($counts['Terlambat'] ?? 0);
        $izin = (int) ($counts['Izin'] ?? 0);
        $sakit = (int) ($counts['Sakit'] ?? 0);
        $alpha = (int) ($counts['Alpha'] ?? 0);

        return [
            'Hadir' => $hadir,
            'Terlambat' => $terlambat,
            'Izin' => $izin,
            'Sakit' => $sakit,
            'Alpha' => $alpha,
            'Total' => $hadir + $terlambat + $izin + $sakit + $alpha,
        ];
    }
}
