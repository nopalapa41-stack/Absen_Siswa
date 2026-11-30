<?php

use App\Http\Controllers\CheckInController;
use App\Http\Controllers\ClassSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PasscodeLogController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes (student kiosk — no login required)
|--------------------------------------------------------------------------
*/
Route::get('/', [CheckInController::class, 'create'])->name('check-in.create');
Route::post('/check-in', [CheckInController::class, 'store'])->middleware('throttle:10,1')->name('check-in.store');
Route::get('/check-in/students', [CheckInController::class, 'searchStudents'])->name('check-in.students');

/*
|--------------------------------------------------------------------------
| Authenticated routes — Institutional Portal (admin + teacher)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Teacher live session screen (teacher who owns the class OR any admin)
    Route::get('/sessions/class/{schoolClass}', [ClassSessionController::class, 'show'])->name('class-sessions.show');
    Route::post('/sessions', [ClassSessionController::class, 'store'])->name('class-sessions.store');
    Route::patch('/sessions/{classSession}/regenerate', [ClassSessionController::class, 'regenerate'])->name('class-sessions.regenerate');
    Route::patch('/sessions/{classSession}/pause', [ClassSessionController::class, 'pause'])->name('class-sessions.pause');
    Route::patch('/sessions/{classSession}/close', [ClassSessionController::class, 'close'])->name('class-sessions.close');
    Route::get('/sessions/{classSession}/poll', [\App\Http\Controllers\Api\ClassSessionStatusController::class, 'show'])->name('sessions.poll');
    Route::get('/sessions/{classSession}/export', [ClassSessionController::class, 'export'])->name('class-sessions.export');

    // Admin-only management area
    Route::middleware('role:admin')->group(function () {
        Route::get('/data-master', [StudentController::class, 'index'])->name('data-master.index');
        Route::post('/data-master/students', [StudentController::class, 'store'])->name('students.store');
        Route::put('/data-master/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/data-master/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        Route::get('/data-master/staff', [TeacherController::class, 'index'])->name('data-master.staff');
        Route::post('/data-master/staff', [TeacherController::class, 'store'])->name('staff.store');
        Route::delete('/data-master/staff/{user}', [TeacherController::class, 'destroy'])->name('staff.destroy');

        Route::get('/passcode-logs', [PasscodeLogController::class, 'index'])->name('passcode-logs.index');

        Route::get('/leave-requests', [LeaveRequestController::class, 'index'])->name('leave-requests.index');
        Route::post('/leave-requests', [LeaveRequestController::class, 'store'])->name('leave-requests.store');
        Route::patch('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
        Route::patch('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';
