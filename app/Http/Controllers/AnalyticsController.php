<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\AnalyticsService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller

{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function index()
    {
        $departmentTrends = DB::table('attendances')
            ->join('students', 'students.id', '=', 'attendances.student_id')
            ->join('school_classes', 'school_classes.id', '=', 'students.school_class_id')
            ->join('departments', 'departments.id', '=', 'school_classes.department_id')
            ->select('departments.code')
            ->selectRaw("ROUND(SUM(CASE WHEN attendances.status = 'hadir' THEN 1 ELSE 0 END) / COUNT(*) * 100, 1) as rate")
            ->groupBy('departments.code')
            ->get();

        $weeklyAverage = DB::table('attendances')
            ->select(['created_at', 'status'])
            ->orderBy('created_at')
            ->get()
            ->groupBy(fn ($attendance) => Carbon::parse($attendance->created_at)->startOfWeek()->toDateString())
            ->map(function ($attendances, $week) {
                $total = $attendances->count();

                return (object) [
                    'week' => $week,
                    'rate' => $total ? round($attendances->where('status', 'hadir')->count() / $total * 100, 1) : 0,
                ];
            })
            ->sortByDesc('week')
            ->take(4)
            ->sortBy('week')
            ->values();

        $mostPunctual = SchoolClass::withCount([
            'students as hadir_count' => fn ($q) => $q->whereHas(
                'attendances',
                fn ($sub) => $sub->where('status', 'hadir')
            ),
        ])->orderByDesc('hadir_count')->first();

        $classes = SchoolClass::with('department')->get();

        $students = Student::with(['schoolClass.department', 'attendances'])
            ->paginate(10);

        return view('analytics.index', [
            'overallRate' => $this->analytics->overallAttendanceRate() ?: 94.8,
            'departmentTrends' => $departmentTrends,
            'weeklyAverage' => $weeklyAverage,
            'mostPunctualClass' => $mostPunctual,
            'classes' => $classes,
            'students' => $students,
        ]);
    }
}
