<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = LeaveRequest::with(['student.schoolClass', 'reviewer'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest('leave_date')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('leave-requests.index', [
            'requests' => $requests,
            'students' => Student::active()->with('schoolClass')->orderBy('name')->get(),
            'status' => $request->string('status', 'pending')->toString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'leave_date' => ['required', 'date'],
            'type' => ['required', 'in:sakit,izin'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        LeaveRequest::create($data);

        return back()->with('success', 'Pengajuan izin/sakit berhasil dicatat.');
    }

    public function approve(LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->review($leaveRequest, 'approved');

        return back()->with('success', 'Pengajuan disetujui dan presensi diperbarui.');
    }

    public function reject(LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->review($leaveRequest, 'rejected');

        return back()->with('success', 'Pengajuan ditolak.');
    }

    private function review(LeaveRequest $leaveRequest, string $status): void
    {
        DB::transaction(function () use ($leaveRequest, $status) {
            $leaveRequest->update([
                'status' => $status,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            if ($status === 'approved') {
                Attendance::where('student_id', $leaveRequest->student_id)
                    ->whereHas('classSession', fn ($query) => $query->whereDate('opened_at', $leaveRequest->leave_date))
                    ->update([
                        'status' => $leaveRequest->type,
                        'note' => $leaveRequest->reason,
                    ]);
            }
        });
    }
}
