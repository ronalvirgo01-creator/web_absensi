<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    public const JENIS_LIST = ['Izin', 'Sakit'];

    public const STATUS_LIST = ['Pending', 'Disetujui', 'Ditolak'];

    protected $fillable = [
        'user_id',
        'schedule_id',
        'jenis_izin',
        'tanggal',
        'alasan',
        'bukti_file',
        'status',
        'approved_by',
        'catatan_dosen',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * Mahasiswa yang mengajukan izin/sakit.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Jadwal mata kuliah yang diajukan izin/sakit.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    /**
     * Dosen yang menyetujui atau menolak pengajuan.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Kelas Tailwind untuk badge status pengajuan.
     */
    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'Pending' => 'bg-yellow-100 text-yellow-800',
            'Disetujui' => 'bg-green-100 text-green-800',
            'Ditolak' => 'bg-red-100 text-red-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    /**
     * Kelas Tailwind untuk badge jenis izin/sakit.
     */
    public static function jenisBadgeClass(string $jenis): string
    {
        return match ($jenis) {
            'Izin' => 'bg-sky-100 text-sky-800',
            'Sakit' => 'bg-purple-100 text-purple-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function isImage(): bool
    {
        $extension = strtolower(pathinfo((string) $this->bukti_file, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png'], true);
    }

    public function isPdf(): bool
    {
        return strtolower(pathinfo((string) $this->bukti_file, PATHINFO_EXTENSION)) === 'pdf';
    }
}
