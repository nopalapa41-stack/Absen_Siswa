<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\StoreSchoolClassRequest;
use App\Models\Department;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withLedgerCounts()->with('head')->get();

        $classes = SchoolClass::with(['department', 'homeroomTeacher'])
            ->orderBy('grade_level')
            ->orderBy('class_code')
            ->paginate(10);

        return view('departments.index', [
            'departments' => $departments,
            'classes' => $classes,
            'teachers' => User::teachers()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        Department::create($request->validated());

        return back()->with('success', 'Departemen baru berhasil dibuat.');
    }

    public function storeClass(StoreSchoolClassRequest $request): RedirectResponse
    {
        SchoolClass::create($request->validated());

        return back()->with('success', 'Kelas baru berhasil ditambahkan.');
    }
}
