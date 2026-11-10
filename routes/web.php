<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\ClassSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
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
Route::post('/check-in', [CheckInController::class, 'store'])->name('check-in.store');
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

        Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::post('/departments/classes', [DepartmentController::class, 'storeClass'])->name('departments.classes.store');

        Route::get('/passcode-logs', [PasscodeLogController::class, 'index'])->name('passcode-logs.index');

        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';
