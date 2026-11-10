<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use Illuminate\Http\JsonResponse;

class ClassSessionStatusController extends Controller
{
    public function show(ClassSession $classSession): JsonResponse
    {
        return response()->json([
            'status' => $classSession->status,
            'passcode' => $classSession->passcode,
            'remaining_seconds' => $classSession->remainingSeconds(),
            'total_siswa' => $classSession->attendances()->count(),
            'hadir' => $classSession->countByStatus('hadir'),
            'sakit_izin' => $classSession->countByStatus('sakit') + $classSession->countByStatus('izin'),
            'alpa' => $classSession->countByStatus('alpa'),
        ]);
    }
}
