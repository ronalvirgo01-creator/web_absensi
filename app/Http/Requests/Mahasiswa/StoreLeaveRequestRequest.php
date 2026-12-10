<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\LeaveRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeaveRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMahasiswa() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $kelas = $this->user()?->kelas;

        return [
            'schedule_id' => [
                'required',
                Rule::exists('schedules', 'id')->where('kelas', $kelas),
            ],
            'jenis_izin' => ['required', Rule::in(LeaveRequest::JENIS_LIST)],
            'tanggal' => ['required', 'date'],
            'alasan' => ['required', 'string', 'min:10', 'max:1000'],
            'bukti_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'schedule_id.required' => 'Jadwal mata kuliah wajib dipilih.',
            'schedule_id.exists' => 'Jadwal mata kuliah tidak ditemukan untuk kelas Anda.',
            'jenis_izin.required' => 'Jenis pengajuan (Izin/Sakit) wajib dipilih.',
            'jenis_izin.in' => 'Jenis pengajuan harus berupa Izin atau Sakit.',
            'tanggal.required' => 'Tanggal izin/sakit wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'alasan.required' => 'Alasan pengajuan wajib diisi.',
            'alasan.min' => 'Alasan pengajuan minimal 10 karakter agar jelas bagi dosen.',
            'alasan.max' => 'Alasan pengajuan maksimal 1000 karakter.',
            'bukti_file.required' => 'File bukti (surat dokter/surat izin) wajib diunggah.',
            'bukti_file.file' => 'Bukti harus berupa file yang valid.',
            'bukti_file.mimes' => 'Format file bukti hanya diperbolehkan JPG, JPEG, PNG, atau PDF.',
            'bukti_file.max' => 'Ukuran file bukti maksimal 2 MB.',
        ];
    }
}
