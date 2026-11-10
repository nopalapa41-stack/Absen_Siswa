<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /** "Data Master" index — All Entries tab defaults to students+teachers combined view in the frontend. */
    public function index(Request $request)
    {
        $students = Student::with('schoolClass')
            ->search($request->string('q'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('data-master.index', [
            'students' => $students,
            'classes' => SchoolClass::orderBy('class_code')->get(),
            'activeTab' => 'students',
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        Student::create($request->validated());

        return back()->with('success', 'Siswa baru berhasil ditambahkan.');
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }
}
