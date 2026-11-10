<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckInRequest;
use App\Models\ClassSession;
use App\Models\Student;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CheckInController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService)
    {
    }

    /** Public kiosk landing page — no auth required. */
    public function create()
    {
        $activeSessions = ClassSession::active()
            ->with(['schoolClass.department'])
            ->latest('opened_at')
            ->get();

        return view('check-in.index', compact('activeSessions'));
    }

    public function store(CheckInRequest $request): RedirectResponse
    {
        $student = Student::with('schoolClass')->findOrFail($request->validated('student_id'));
        $inputPasscode = $request->validated('passcode');

        // Cari sesi aktif untuk kelas siswa yang bersangkutan
        $session = ClassSession::where('school_class_id', $student->school_class_id)
            ->where('status', 'active')
            ->latest('opened_at')
            ->first();

        // Fallback: cari sesi aktif yang kodenya cocok jika kelas belum terpetakan
        if (! $session) {
            $session = ClassSession::active()
                ->where('passcode', $inputPasscode)
                ->latest('opened_at')
                ->first();
        }

        if (! $session) {
            $anyActive = ClassSession::active()->exists();

            throw ValidationException::withMessages([
                'passcode' => $anyActive
                    ? "Sesi absensi untuk kelas {$student->schoolClass?->class_code} belum dibuka atau sudah ditutup."
                    : 'Tidak ada sesi absensi yang sedang dibuka. Tunggu guru membuka sesi kelas.',
            ]);
        }

        $this->attendanceService->checkIn($session, $student, $inputPasscode, $request->ip());

        return redirect()
            ->route('check-in.create')
            ->with('success', "Absensi berhasil! {$student->name} ({$student->schoolClass?->class_code}) tercatat Hadir pada ".now()->format('H:i')." WIB.");
    }

    /** Lightweight endpoint powering the name/NIS autocomplete field. */
    public function searchStudents(Request $request): JsonResponse
    {
        $term = $request->string('q');

        $students = Student::active()
            ->with('schoolClass:id,class_code')
            ->search((string) $term)
            ->limit(10)
            ->get(['id', 'nis', 'name', 'school_class_id'])
            ->map(fn ($s) => [
                'id' => $s->id,
                'nis' => $s->nis,
                'name' => $s->name,
                'class' => $s->schoolClass?->class_code ?? '—',
            ]);

        return response()->json($students);
    }
}
