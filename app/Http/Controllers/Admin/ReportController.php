<?php

namespace App\Http\Controllers\Admin;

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
        $query = $this->filteredQuery($request);

        $summary = $this->calculateSummary(clone $query);
        $attendances = $query->paginate(15)->withQueryString();

        $schedules = Schedule::with('dosen')->orderBy('nama_mk')->get();
        $kelasList = Schedule::distinct()->orderBy('kelas')->pluck('kelas');
        $statusList = Attendance::STATUS_LIST;

        return view('admin.reports.index', compact(
            'attendances',
            'summary',
            'schedules',
            'kelasList',
            'statusList'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        $query = $this->filteredQuery($request);
        $summary = $this->calculateSummary(clone $query);
        $attendances = $query->get();

        $selectedSchedule = $request->filled('schedule_id')
            ? Schedule::with('dosen')->find($request->integer('schedule_id'))
            : null;

        $filters = [
            'tanggal_mulai' => $request->input('tanggal_mulai'),
            'tanggal_selesai' => $request->input('tanggal_selesai'),
            'kelas' => $request->input('kelas'),
            'mata_kuliah' => $selectedSchedule
                ? $selectedSchedule->kode_mk . ' - ' . $selectedSchedule->nama_mk . ' (' . $selectedSchedule->kelas . ')'
                : 'Semua Mata Kuliah',
            'status' => $request->input('status') ?: 'Semua Status',
        ];

        $pdf = Pdf::loadView('pdf.attendance-report', [
            'title' => 'Laporan Rekapitulasi Presensi Mahasiswa',
            'subtitle' => 'Dicetak oleh Administrator Sistem',
            'printedBy' => $request->user(),
            'printedAt' => Carbon::now('Asia/Jakarta'),
            'filters' => $filters,
            'summary' => $summary,
            'attendances' => $attendances,
        ])->setPaper('a4', 'landscape');

        $filename = 'rekap-presensi-admin-' . Carbon::now('Asia/Jakarta')->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Attendance::with(['user', 'schedule.dosen']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->input('tanggal_selesai'));
        }

        if ($request->filled('kelas')) {
            $kelas = (string) $request->input('kelas');
            $query->whereHas('schedule', fn (Builder $q) => $q->where('kelas', $kelas));
        }

        if ($request->filled('schedule_id')) {
            $query->where('schedule_id', $request->integer('schedule_id'));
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
