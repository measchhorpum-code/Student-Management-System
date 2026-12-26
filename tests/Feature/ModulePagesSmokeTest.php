<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Examination;
use App\Models\FeeCategory;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulePagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_authentication_pages_render_in_both_locales(): void
    {
        $pages = [
            'login' => route('login'),
            'forgot-password' => route('password.request'),
            'reset-password' => route('password.reset', ['token' => 'smoke-test-token', 'email' => 'user@example.test']),
        ];

        foreach (['km', 'en'] as $locale) {
            $this->withSession(['locale' => $locale]);

            foreach ($pages as $name => $url) {
                $this->get($url)
                    ->assertOk("Guest route [{$name}] failed in locale [{$locale}].")
                    ->assertSee('lang="'.$locale.'"', false);
            }
        }
    }

    public function test_all_authenticated_module_pages_render_in_both_locales(): void
    {
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);

        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);
        $teacher = Teacher::create([
            'teacher_id' => 'T-001',
            'name' => 'Test Teacher',
            'status' => 'active',
        ]);
        $class = SchoolClass::create([
            'name' => 'Grade 1',
            'code' => 'G1',
            'academic_year_id' => $year->id,
            'class_teacher_id' => $teacher->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH-1',
            'teacher_id' => $teacher->id,
            'school_class_id' => $class->id,
            'status' => 'active',
        ]);
        $student = Student::create([
            'student_id' => 'S-001',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'gender' => 'female',
            'school_class_id' => $class->id,
            'academic_year_id' => $year->id,
            'enrollment_date' => '2026-09-01',
            'status' => 'active',
        ]);
        $parent = ParentGuardian::create(['name' => 'Test Guardian']);
        $student->parents()->attach($parent->id, ['relationship' => 'Guardian', 'is_primary' => true]);

        Attendance::create([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'attendance_date' => '2026-12-25',
            'status' => 'present',
        ]);
        $examination = Examination::create([
            'name' => 'Term 1',
            'type' => 'term',
            'exam_date' => '2026-12-20',
            'academic_year_id' => $year->id,
            'school_class_id' => $class->id,
        ]);
        $category = FeeCategory::create([
            'name' => 'Tuition',
            'amount' => 100,
            'frequency' => 'term',
        ]);
        $fee = StudentFee::create([
            'student_id' => $student->id,
            'fee_category_id' => $category->id,
            'academic_year_id' => $year->id,
            'amount' => 100,
        ]);
        Payment::create([
            'reference' => 'PAY-TEST-1',
            'student_fee_id' => $fee->id,
            'amount' => 25,
            'payment_method' => 'cash',
            'status' => 'partial',
        ]);

        $pages = [
            'dashboard' => route('dashboard'),
            'students.index' => route('students.index'),
            'students.create' => route('students.create'),
            'students.show' => route('students.show', $student),
            'students.edit' => route('students.edit', $student),
            'teachers.index' => route('teachers.index'),
            'teachers.create' => route('teachers.create'),
            'teachers.show' => route('teachers.show', $teacher),
            'teachers.edit' => route('teachers.edit', $teacher),
            'classes.index' => route('classes.index'),
            'classes.create' => route('classes.create'),
            'classes.show' => route('classes.show', $class),
            'classes.edit' => route('classes.edit', $class),
            'subjects.index' => route('subjects.index'),
            'subjects.create' => route('subjects.create'),
            'subjects.show' => route('subjects.show', $subject),
            'subjects.edit' => route('subjects.edit', $subject),
            'academic-years.index' => route('academic-years.index'),
            'academic-years.create' => route('academic-years.create'),
            'academic-years.edit' => route('academic-years.edit', $year),
            'parents.index' => route('parents.index'),
            'parents.create' => route('parents.create'),
            'parents.show' => route('parents.show', $parent),
            'parents.edit' => route('parents.edit', $parent),
            'attendance.index' => route('attendance.index', ['class_id' => $class->id]),
            'attendance.history' => route('attendance.history'),
            'examinations.index' => route('examinations.index'),
            'examinations.create' => route('examinations.create'),
            'examinations.show' => route('examinations.show', $examination),
            'examinations.edit' => route('examinations.edit', $examination),
            'examinations.scores' => route('examinations.scores', $examination),
            'grades.scales' => route('grades.scales'),
            'payments.index' => route('payments.index'),
            'fee-categories.index' => route('fee-categories.index'),
            'student-fees.index' => route('student-fees.index'),
            'reports.index' => route('reports.index'),
            'reports.students.print' => route('reports.students.print'),
            'settings.index' => route('settings.index'),
            'users.index' => route('users.index'),
            'profile' => route('profile'),
        ];

        $this->actingAs($admin);

        foreach (['km', 'en'] as $locale) {
            $this->withSession(['locale' => $locale]);

            foreach ($pages as $name => $url) {
                $this->get($url)
                    ->assertOk("Route [{$name}] failed in locale [{$locale}].")
                    ->assertSee('lang="'.$locale.'"', false);
            }

            $this->get(route('reports.students.csv'))
                ->assertOk()
                ->streamedContent();
            $this->get(route('reports.payments.csv'))
                ->assertOk()
                ->streamedContent();
        }
    }
}
