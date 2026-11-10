<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClassSessionRequest;
use App\Models\ClassSession;
use App\Models\SchoolClass;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClassSessionController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService)
    {
    }

    /** Show (or lazily open) the live session screen for a class. */
    public function show(SchoolClass $schoolClass)
    {
        $session = $schoolClass->activeSession()
            ?? $this->attendanceService->openSession($schoolClass, auth()->id());

        $students = $schoolClass->students()
            ->active()
            ->with(['attendances' => fn ($q) => $q->where('class_session_id', $session->id)])
            ->orderBy('name')
            ->paginate(5);

        return view('class-sessions.show', [
            'schoolClass' => $schoolClass,
            'session' => $session,
            'students' => $students,
        ]);
    }

    public function store(StoreClassSessionRequest $request): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($request->validated('school_class_id'));
        $this->attendanceService->openSession($schoolClass, $request->user()->id);

        return redirect()->route('class-sessions.show', $schoolClass);
    }

    public function regenerate(ClassSession $classSession): RedirectResponse
    {
        $this->authorizeTeacherOwnsSession($classSession);
        $this->attendanceService->regeneratePasscode($classSession);

        return back();
    }

    public function pause(ClassSession $classSession): RedirectResponse
    {
        $this->authorizeTeacherOwnsSession($classSession);
        $this->attendanceService->pauseSession($classSession);

        return back();
    }

    public function close(ClassSession $classSession): RedirectResponse
    {
        $this->authorizeTeacherOwnsSession($classSession);
        $this->attendanceService->closeSession($classSession);

        return redirect()->route('dashboard');
    }

    /** Export laporan kehadiran sesi sebagai file CSV. */
    public function export(ClassSession $classSession): StreamedResponse
    {
        $this->authorizeTeacherOwnsSession($classSession);

        $classSession->load(['schoolClass', 'attendances.student.schoolClass']);

        $filename = sprintf(
            'laporan-kehadiran-%s-%s.csv',
            $classSession->schoolClass?->class_code ?? 'kelas',
            $classSession->opened_at?->format('Y-m-d_H-i') ?? now()->format('Y-m-d_H-i')
        );

        return response()->streamDownload(function () use ($classSession) {
            $handle = fopen('php://output', 'w');

            // BOM untuk Excel agar baca UTF-8 dengan benar
            fputs($handle, "\xEF\xBB\xBF");

            // Header kolom
            fputcsv($handle, ['No', 'NIS', 'Nama Siswa', 'Kelas', 'Status', 'Waktu Check-In', 'Sesi Dibuka', 'Sesi Ditutup']);

            $no = 1;
            foreach ($classSession->attendances->sortBy('student.name') as $att) {
                fputcsv($handle, [
                    $no++,
                    $att->student?->nis ?? '-',
                    $att->student?->name ?? '-',
                    $att->student?->schoolClass?->class_code ?? '-',
                    ucfirst($att->status ?? 'alpa'),
                    $att->checked_in_at?->format('H:i:s') ?? '-',
                    $classSession->opened_at?->format('d/m/Y H:i') ?? '-',
                    $classSession->closed_at?->format('d/m/Y H:i') ?? 'Masih Buka',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function authorizeTeacherOwnsSession(ClassSession $session): void
    {
        abort_unless(
            auth()->user()->isAdmin() || auth()->id() === $session->teacher_id,
            403,
            'Anda tidak memiliki akses ke sesi ini.'
        );
    }
}
