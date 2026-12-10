<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\LeaveRequestController as DosenLeaveRequestController;
use App\Http\Controllers\Dosen\MonitoringController as DosenMonitoringController;
use App\Http\Controllers\Dosen\ReportController as DosenReportController;
use App\Http\Controllers\LeaveFileController;
use App\Http\Controllers\Mahasiswa\AttendanceController as MahasiswaAttendanceController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\LeaveRequestController as MahasiswaLeaveRequestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->dashboardRoute());
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->dashboardRoute());
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pratinjau & unduh file bukti izin/sakit dengan otorisasi role
    Route::get('/bukti-izin/{leaveRequest}', [LeaveFileController::class, 'show'])->name('leave-requests.file');
});

// =========================================================================
// ROUTE ROLE: ADMIN
// =========================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('schedules', AdminScheduleController::class)->except(['show']);

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [AdminReportController::class, 'exportPdf'])->name('reports.pdf');
    });

// =========================================================================
// ROUTE ROLE: DOSEN
// =========================================================================
Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');

        Route::get('/monitoring', [DosenMonitoringController::class, 'index'])->name('monitoring.index');
        Route::post('/monitoring/mark-alpha', [DosenMonitoringController::class, 'markAlpha'])->name('monitoring.mark-alpha');
        Route::post('/monitoring/mark-alpha-bulk', [DosenMonitoringController::class, 'markAlphaBulk'])->name('monitoring.mark-alpha-bulk');

        Route::get('/leave-requests', [DosenLeaveRequestController::class, 'index'])->name('leave-requests.index');
        Route::get('/leave-requests/{leaveRequest}', [DosenLeaveRequestController::class, 'show'])->name('leave-requests.show');
        Route::patch('/leave-requests/{leaveRequest}/approve', [DosenLeaveRequestController::class, 'approve'])->name('leave-requests.approve');
        Route::patch('/leave-requests/{leaveRequest}/reject', [DosenLeaveRequestController::class, 'reject'])->name('leave-requests.reject');

        Route::get('/reports', [DosenReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [DosenReportController::class, 'exportPdf'])->name('reports.pdf');
    });

// =========================================================================
// ROUTE ROLE: MAHASISWA
// =========================================================================
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');

        Route::get('/attendance', [MahasiswaAttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance/{schedule}/check-in', [MahasiswaAttendanceController::class, 'checkIn'])->name('attendance.check-in');
        Route::get('/history', [MahasiswaAttendanceController::class, 'history'])->name('attendance.history');

        Route::get('/leave-requests', [MahasiswaLeaveRequestController::class, 'index'])->name('leave-requests.index');
        Route::get('/leave-requests/create', [MahasiswaLeaveRequestController::class, 'create'])->name('leave-requests.create');
        Route::post('/leave-requests', [MahasiswaLeaveRequestController::class, 'store'])->name('leave-requests.store');
    });

require __DIR__.'/auth.php';
