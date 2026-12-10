<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    public const HARI_LIST = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
    ];

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'kelas',
        'dosen_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'toleransi_menit',
    ];

    protected function casts(): array
    {
        return [
            'toleransi_menit' => 'integer',
        ];
    }

    /**
     * Dosen pengampu mata kuliah.
     */
    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /**
     * Data presensi mahasiswa untuk jadwal ini.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'schedule_id');
    }

    /**
     * Data pengajuan izin/sakit untuk jadwal ini.
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class, 'schedule_id');
    }

    /**
     * Nama hari saat ini dalam Bahasa Indonesia.
     */
    public static function hariIni(?Carbon $date = null): string
    {
        $carbon = $date ?? Carbon::now('Asia/Jakarta');

        return match ($carbon->dayOfWeek) {
            Carbon::MONDAY => 'Senin',
            Carbon::TUESDAY => 'Selasa',
            Carbon::WEDNESDAY => 'Rabu',
            Carbon::THURSDAY => 'Kamis',
            Carbon::FRIDAY => 'Jumat',
            Carbon::SATURDAY => 'Sabtu',
            default => 'Minggu',
        };
    }

    public function jamMulaiFormatted(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function jamSelesaiFormatted(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }

    public function batasToleransi(?string $tanggal = null): Carbon
    {
        $date = $tanggal ?? Carbon::now('Asia/Jakarta')->toDateString();

        return Carbon::parse($date . ' ' . $this->jam_mulai, 'Asia/Jakarta')
            ->addMinutes((int) $this->toleransi_menit);
    }

    public function batasToleransiFormatted(): string
    {
        return $this->batasToleransi()->format('H:i');
    }

    /**
     * Mengecek apakah jadwal pada tanggal tertentu sudah berakhir.
     */
    public function sudahBerakhir(?string $tanggal = null): bool
    {
        $now = Carbon::now('Asia/Jakarta');
        $date = $tanggal ?? $now->toDateString();

        if ($date < $now->toDateString()) {
            return true;
        }

        if ($date > $now->toDateString()) {
            return false;
        }

        $waktuSelesai = Carbon::parse($date . ' ' . $this->jam_selesai, 'Asia/Jakarta');

        return $now->gt($waktuSelesai);
    }
}
