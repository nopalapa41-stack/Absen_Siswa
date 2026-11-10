<?php

namespace Database\Seeders;

use App\Models\ClassSession;
use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate([], [
            'school_name' => 'Sekolah Menengah Atas 1',
            'school_start_time' => '07:00:00',
            'late_cutoff_minutes' => 15,
            'passcode_expiration_seconds' => 30,
        ]);

        // --- Admin & TU account ---
        $admin = User::factory()->create([
            'employee_id' => 'ADM-991',
            'name' => 'Dina Marlina',
            'email' => 'admin@passhadir.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department' => 'Administration',
        ]);

        // --- Department heads / teachers (Hanya 2 Guru) ---
        $teacherNames = [
            ['EMP-0042', 'Budi Santoso', 'Mathematics'],
            ['EMP-0101', 'Anita R.', 'RPL'],
        ];

        $teachers = collect($teacherNames)->map(fn ($t) => User::factory()->create([
            'employee_id' => $t[0],
            'name' => $t[1],
            'email' => strtolower(str_replace([' ', '.'], ['.', ''], $t[1])).'@passhadir.test',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'department' => $t[2],
        ]));

        // --- Departments (2 Jurusan) ---
        $departments = collect([
            ['RPL', 'Rekayasa Perangkat Lunak', 'Anita R.'],
            ['TKJ', 'Teknik Komputer Jaringan', 'Budi Santoso'],
        ])->map(function ($d) use ($teachers) {
            return Department::create([
                'code' => $d[0],
                'name' => $d[1],
                'department_head_id' => $teachers->firstWhere('name', $d[2])?->id,
            ]);
        })->keyBy('code');

        // --- School classes per department (2 Kelas) ---
        $classDefinitions = [
            ['XII RPL 1', 'RPL', 12, 'Anita R.'],
            ['XI TKJ 1', 'TKJ', 11, 'Budi Santoso'],
        ];

        $classes = collect($classDefinitions)->map(function ($c) use ($departments, $teachers) {
            return SchoolClass::create([
                'class_code' => $c[0],
                'department_id' => $departments[$c[1]]->id,
                'grade_level' => $c[2],
                'homeroom_teacher_id' => $teachers->firstWhere('name', $c[3])?->id ?? $teachers->first()->id,
            ]);
        });

        // --- Students: hanya 5 siswa per kelas (total 10 siswa) ---
        $sampleStudents = [
            'XII RPL 1' => [
                ['0082341001', 'Aditya Pratama'],
                ['0082341002', 'Bunga Citra Lestari'],
                ['0082341003', 'Dimas Arya Saputra'],
                ['0082341004', 'Eka Nanda Putri'],
                ['0082341005', 'Fajar Ramadhan'],
            ],
            'XI TKJ 1' => [
                ['0093452001', 'Gita Gutawa'],
                ['0093452002', 'Hendra Setiawan'],
                ['0093452003', 'Indah Permatasari'],
                ['0093452004', 'Joko Anwar'],
                ['0093452005', 'Kiki Fatmala'],
            ],
        ];

        foreach ($classes as $class) {
            $list = $sampleStudents[$class->class_code] ?? [];
            foreach ($list as $s) {
                Student::create([
                    'nis' => $s[0],
                    'name' => $s[1],
                    'school_class_id' => $class->id,
                    'status' => 'active',
                ]);
            }
        }

        // --- A sample active session on "XII RPL 1" ---
        $rpl1 = $classes->firstWhere('class_code', 'XII RPL 1');
        $session = ClassSession::create([
            'school_class_id' => $rpl1->id,
            'teacher_id' => $teachers->firstWhere('name', 'Anita R.')->id,
            'passcode' => '8492',
            'status' => 'active',
            'passcode_duration_seconds' => 30,
            'opened_at' => now()->subMinutes(5),
            'passcode_expires_at' => now()->addSeconds(30),
        ]);

        $rpl1->students->each(function (Student $student, int $i) use ($session) {
            $status = match ($i) {
                0, 1, 2 => 'hadir',
                3 => 'sakit',
                default => 'alpa',
            };

            $session->attendances()->create([
                'student_id' => $student->id,
                'status' => $status,
                'checked_in_at' => $status === 'hadir' ? now()->subMinutes(random_int(1, 4)) : null,
            ]);
        });

        // --- Sedikit leave request (2 saja) ---
        $leaveStudent = Student::first();
        if ($leaveStudent) {
            LeaveRequest::create([
                'student_id' => $leaveStudent->id,
                'leave_date' => today(),
                'type' => 'sakit',
                'reason' => 'Demam dan flu ringan',
                'status' => 'pending',
            ]);
        }
    }
}
