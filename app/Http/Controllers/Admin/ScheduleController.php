<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScheduleRequest;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Schedule::with('dosen');

        if ($request->filled('hari')) {
            $query->where('hari', $request->string('hari'));
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->string('kelas'));
        }

        if ($request->filled('dosen_id')) {
            $query->where('dosen_id', $request->integer('dosen_id'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('kode_mk', 'like', "%{$search}%")
                    ->orWhere('nama_mk', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        $schedules = $query
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END")
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        $dosenList = User::dosen()->orderBy('name')->get();
        $kelasList = Schedule::distinct()->orderBy('kelas')->pluck('kelas');
        $hariList = Schedule::HARI_LIST;

        return view('admin.schedules.index', compact('schedules', 'dosenList', 'kelasList', 'hariList'));
    }

    public function create(): View
    {
        $dosenList = User::dosen()->orderBy('name')->get();
        $hariList = Schedule::HARI_LIST;

        return view('admin.schedules.create', compact('dosenList', 'hariList'));
    }

    public function store(ScheduleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Schedule::create([
            'kode_mk' => strtoupper(trim($validated['kode_mk'])),
            'nama_mk' => trim($validated['nama_mk']),
            'kelas' => strtoupper(trim($validated['kelas'])),
            'dosen_id' => $validated['dosen_id'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'] . ':00',
            'jam_selesai' => $validated['jam_selesai'] . ':00',
            'toleransi_menit' => (int) $validated['toleransi_menit'],
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal mata kuliah "' . $validated['nama_mk'] . '" berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule): View
    {
        $dosenList = User::dosen()->orderBy('name')->get();
        $hariList = Schedule::HARI_LIST;

        return view('admin.schedules.edit', compact('schedule', 'dosenList', 'hariList'));
    }

    public function update(ScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validated();

        $schedule->update([
            'kode_mk' => strtoupper(trim($validated['kode_mk'])),
            'nama_mk' => trim($validated['nama_mk']),
            'kelas' => strtoupper(trim($validated['kelas'])),
            'dosen_id' => $validated['dosen_id'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'] . ':00',
            'jam_selesai' => $validated['jam_selesai'] . ':00',
            'toleransi_menit' => (int) $validated['toleransi_menit'],
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal mata kuliah "' . $schedule->nama_mk . '" berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $namaMk = $schedule->nama_mk;
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal mata kuliah "' . $namaMk . '" berhasil dihapus.');
    }
}
