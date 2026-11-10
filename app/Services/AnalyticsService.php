<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\PasscodeAttempt;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Support\Carbon;

class AnalyticsService
{
    public function dailyOverview(?Carbon $date = null): array
    {
        $date ??= today();

        $totalStudents = Student::active()->count();

        $todayAttendances = Attendance::whereDate('created_at', $date)->get();
        $rate = $todayAttendances->count()
            ? round($todayAttendances->where('status', 'hadir')->count() / $todayAttendances->count() * 100, 1)
            : 0.0;

        return [
            'total_enrolled_students' => $totalStudents,
            'campus_attendance_rate' => $rate,
            'pending_leave_requests' => LeaveRequest::pending()->count(),
        ];
    }

    public function liveClassMonitoring()
    {
        return SchoolClass::with(['department', 'homeroomTeacher'])
            ->get()
            ->map(function (SchoolClass $class) {
                $session = $class->activeSession();

                return [
                    'class' => $class,
                    'session' => $session,
                    'present' => $session?->countByStatus('hadir') ?? 0,
                    'total' => $class->students()->active()->count(),
                    'status' => $session ? $session->status : 'waiting',
                ];
            });
    }

    public function overallAttendanceRate(): float
    {
        $total = Attendance::count();

        return $total ? round(Attendance::where('status', 'hadir')->count() / $total * 100, 1) : 0.0;
    }

    public function passcodeAuditSummary(): array
    {
        return [
            'valid_redemptions' => PasscodeAttempt::valid()->thisWeek()->count(),
            'flagged_attempts' => PasscodeAttempt::flagged()->thisWeek()->count(),
        ];
    }
}
