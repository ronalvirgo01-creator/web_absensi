<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    public const STATUS_LIST = [
        'Hadir',
        'Terlambat',
        'Izin',
        'Sakit',
        'Alpha',
    ];

    protected $fillable = [
        'user_id',
        'schedule_id',
        'tanggal',
        'waktu_presensi',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * Mahasiswa pemilik data presensi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Jadwal mata kuliah terkait presensi.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    /**
     * Kelas Tailwind untuk badge status kehadiran.
     */
    public static function badgeClass(string $status): string
    {
        return match ($status) {
            'Hadir' => 'bg-green-100 text-green-800',
            'Terlambat' => 'bg-amber-100 text-amber-800',
            'Izin' => 'bg-sky-100 text-sky-800',
            'Sakit' => 'bg-purple-100 text-purple-800',
            'Alpha' => 'bg-red-100 text-red-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    /**
     * Inline style CSS untuk konsistensi warna badge pada ekspor PDF.
     */
    public static function pdfBadgeStyle(string $status): string
    {
        return match ($status) {
            'Hadir' => 'background-color: #dcfce7; color: #166534;',
            'Terlambat' => 'background-color: #fef3c7; color: #92400e;',
            'Izin' => 'background-color: #e0f2fe; color: #075985;',
            'Sakit' => 'background-color: #f3e8ff; color: #6b21a8;',
            'Alpha' => 'background-color: #fee2e2; color: #991b1b;',
            default => 'background-color: #f1f5f9; color: #334155;',
        };
    }

    public function waktuPresensiFormatted(): string
    {
        if (! $this->waktu_presensi) {
            return '-';
        }

        return substr((string) $this->waktu_presensi, 0, 5) . ' WIB';
    }
}
