<?php

use App\Http\Controllers\Api\ClassSessionStatusController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes — consumed by the live session page (polling passcode timer,
| present-count) and any future mobile check-in app.
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Poll every few seconds from class-sessions/show.blade.php to refresh
    // the "Total/Hadir/Sakit-Izin/Alpa" counters and remaining passcode time.
    Route::get('/sessions/{classSession}/status', [ClassSessionStatusController::class, 'show'])
        ->name('api.sessions.status');
});
