<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeaveFileController extends Controller
{
    /**
     * Menampilkan pratinjau atau mengunduh file bukti izin/sakit secara aman.
     */
    public function show(Request $request, LeaveRequest $leaveRequest): StreamedResponse
    {
        $user = $request->user();
        $leaveRequest->loadMissing('schedule');

        $isAuthorized = $user->isAdmin()
            || ($user->isMahasiswa() && $leaveRequest->user_id === $user->id)
            || ($user->isDosen() && $leaveRequest->schedule && $leaveRequest->schedule->dosen_id === $user->id);

        if (! $isAuthorized) {
            abort(403, 'Anda tidak berwenang mengakses file bukti ini.');
        }

        if (! Storage::disk('public')->exists($leaveRequest->bukti_file)) {
            abort(404, 'File bukti tidak ditemukan di server.');
        }

        $filename = basename($leaveRequest->bukti_file);

        if ($request->boolean('download')) {
            return Storage::disk('public')->download($leaveRequest->bukti_file, $filename);
        }

        return Storage::disk('public')->response($leaveRequest->bukti_file, $filename);
    }
}
