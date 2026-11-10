<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function index(Request $request)
    {
        $date = $request->date('ledger_date') ?? today();

        $todayAttendances = Attendance::whereDate('created_at', $date)->get();

        $stats = [
            'total_students' => Student::active()->count(),
            'hadir' => $todayAttendances->where('status', 'hadir')->count(),
            'terlambat' => $todayAttendances->where('status', 'terlambat')->count(),
            'izin_sakit' => $todayAttendances->whereIn('status', ['izin', 'sakit'])->count(),
            'alpa' => $todayAttendances->where('status', 'alpa')->count(),
            'attendance_rate' => $this->analytics->dailyOverview($date)['campus_attendance_rate'] ?? 0,
            'pending_leaves' => LeaveRequest::pending()->count(),
        ];

        $recentAttendances = Attendance::with(['student.schoolClass', 'classSession.schoolClass'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        $availableClasses = SchoolClass::with('department')->orderBy('class_code')->get();

        return view('dashboard.index', [
            'overview' => $this->analytics->dailyOverview($date),
            'liveClasses' => $this->analytics->liveClassMonitoring(),
            'ledgerDate' => $date,
            'stats' => $stats,
            'recentAttendances' => $recentAttendances,
            'availableClasses' => $availableClasses,
        ]);
    }
}
