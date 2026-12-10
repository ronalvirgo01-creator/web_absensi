<?php

namespace App\Http\Requests\Admin;

use App\Models\Schedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kode_mk' => ['required', 'string', 'max:30'],
            'nama_mk' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:30'],
            'dosen_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'dosen'),
            ],
            'hari' => ['required', Rule::in(Schedule::HARI_LIST)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'toleransi_menit' => ['required', 'integer', 'min:0', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_mk.required' => 'Kode mata kuliah wajib diisi.',
            'nama_mk.required' => 'Nama mata kuliah wajib diisi.',
            'kelas.required' => 'Nama kelas wajib diisi.',
            'dosen_id.required' => 'Dosen pengampu wajib dipilih.',
            'dosen_id.exists' => 'Dosen pengampu yang dipilih tidak valid.',
            'hari.required' => 'Hari perkuliahan wajib dipilih.',
            'hari.in' => 'Hari perkuliahan harus antara Senin hingga Sabtu.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai harus JJ:MM.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai harus JJ:MM.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
            'toleransi_menit.required' => 'Batas toleransi keterlambatan wajib diisi.',
            'toleransi_menit.integer' => 'Toleransi keterlambatan harus berupa angka.',
            'toleransi_menit.min' => 'Toleransi keterlambatan minimal 0 menit.',
            'toleransi_menit.max' => 'Toleransi keterlambatan maksimal 120 menit.',
        ];
    }
}
