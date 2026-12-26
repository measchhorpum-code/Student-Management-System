<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Examination;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AuthorizationAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_is_logged_out_from_auth_only_routes(): void
    {
        $inactive = User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@example.test',
            'password' => 'password123',
            'role' => 'staff',
            'is_active' => false,
        ]);

        $this->actingAs($inactive)
            ->get('/dashboard')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_school_admin_cannot_assign_or_modify_super_admin_accounts(): void
    {
        $schoolAdmin = User::create([
            'name' => 'School Admin',
            'email' => 'school-admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super-admin@example.test',
            'password' => 'password123',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->actingAs($schoolAdmin)
            ->post('/settings/users', [
                'name' => 'Escalated User',
                'email' => 'escalated@example.test',
                'password' => 'password123',
                'role' => 'super_admin',
                'is_active' => true,
            ])
            ->assertSessionHasErrors('role');

        $this->put(route('users.update', $superAdmin), [
            'name' => 'Changed Admin',
            'email' => $superAdmin->email,
            'role' => 'school_admin',
            'is_active' => true,
        ])->assertForbidden();

        $this->assertSame('super_admin', $superAdmin->fresh()->role);
    }

    public function test_staff_cannot_read_or_mutate_academic_records(): void
    {
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.test',
            'password' => 'password123',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->actingAs($staff)
            ->get(route('students.index'))
            ->assertForbidden();

        $this->get(route('dashboard'))
            ->assertViewHas('canViewFinance', false)
            ->assertDontSee(__('Revenue'));

        $this->post(route('students.store'), [])
            ->assertForbidden();
    }

    public function test_teacher_can_only_read_and_mark_records_for_assigned_classes(): void
    {
        $teacherUser = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.test',
            'password' => 'password123',
            'role' => 'teacher',
            'is_active' => true,
        ]);
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);
        $teacher = Teacher::create([
            'teacher_id' => 'T-ASSIGNED',
            'name' => 'Assigned Teacher',
            'email' => $teacherUser->email,
            'status' => 'active',
        ]);
        $assignedClass = SchoolClass::create([
            'name' => 'Assigned Class',
            'code' => 'ASSIGNED',
            'academic_year_id' => $year->id,
            'class_teacher_id' => $teacher->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $otherClass = SchoolClass::create([
            'name' => 'Other Class',
            'code' => 'OTHER',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $assignedStudent = $this->createStudent($assignedClass, 'STU-ASSIGNED');
        $otherStudent = $this->createStudent($otherClass, 'STU-OTHER');

        $this->actingAs($teacherUser)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee($assignedStudent->student_id)
            ->assertDontSee($otherStudent->student_id);

        $this->get(route('students.show', $otherStudent))->assertForbidden();
        $this->get(route('attendance.index', ['class_id' => $otherClass->id]))->assertForbidden();
        $this->post(route('students.store'), [])->assertForbidden();

        $this->from(route('attendance.index', ['class_id' => $assignedClass->id]))
            ->post(route('attendance.store'), [
                'class_id' => $assignedClass->id,
                'date' => '2026-12-25',
                'attendance' => [$otherStudent->id => 'present'],
            ])
            ->assertSessionHasErrors('attendance');

        $this->get(route('dashboard'))
            ->assertViewHas('totalStudents', 1)
            ->assertViewHas('totalRevenue', 0)
            ->assertViewHas('recentStudents', fn ($students) => $students->contains('id', $assignedStudent->id)
                && ! $students->contains('id', $otherStudent->id));

        $studentCsv = $this->get(route('reports.students.csv'))
            ->assertOk()
            ->streamedContent();
        $this->assertStringContainsString($assignedStudent->student_id, $studentCsv);
        $this->assertStringNotContainsString($otherStudent->student_id, $studentCsv);

        $this->get(route('reports.students.print'))
            ->assertOk()
            ->assertSee($assignedStudent->student_id)
            ->assertDontSee($otherStudent->student_id);
        $this->get(route('reports.index'))
            ->assertViewHas('studentCount', 1)
            ->assertViewHas('canViewFinance', false)
            ->assertDontSee(route('reports.payments.csv'));
        $this->get(route('reports.payments.csv'))->assertForbidden();

        $this->assertSame(0, Attendance::count());
    }

    public function test_attendance_rejects_invalid_statuses_and_students_from_other_classes(): void
    {
        $admin = $this->createAdmin();
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);
        $class = SchoolClass::create([
            'name' => 'Grade 1',
            'code' => 'G1',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $otherClass = SchoolClass::create([
            'name' => 'Grade 2',
            'code' => 'G2',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $student = $this->createStudent($class, 'STU-VALID');
        $otherStudent = $this->createStudent($otherClass, 'STU-OUTSIDE');

        $this->actingAs($admin)->from('/attendance')
            ->post(route('attendance.store'), [
                'class_id' => $class->id,
                'date' => '2026-12-25',
                'attendance' => [$student->id => 'unknown'],
            ])
            ->assertSessionHasErrors();

        $this->from('/attendance')->post(route('attendance.store'), [
            'class_id' => $class->id,
            'date' => '2026-12-25',
            'attendance' => [$otherStudent->id => 'present'],
        ])->assertSessionHasErrors('attendance');

        $this->from('/attendance')->post(route('attendance.store'), [
            'class_id' => $class->id,
            'date' => '2026-12-25',
            'attendance' => [$student->id => 'present'],
        ])->assertRedirect('/attendance')->assertSessionHas('success');

        $this->assertSame(1, Attendance::count());
        $this->assertSame($class->id, Attendance::first()->school_class_id);
    }

    public function test_scores_reject_students_and_subjects_outside_the_examination_class(): void
    {
        $admin = $this->createAdmin();
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);
        $class = SchoolClass::create([
            'name' => 'Grade 1',
            'code' => 'G1',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $otherClass = SchoolClass::create([
            'name' => 'Grade 2',
            'code' => 'G2',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $subject = Subject::create(['name' => 'Math', 'code' => 'MATH', 'school_class_id' => $class->id, 'status' => 'active']);
        $otherSubject = Subject::create(['name' => 'Science', 'code' => 'SCI', 'school_class_id' => $otherClass->id, 'status' => 'active']);
        $student = $this->createStudent($class, 'STU-VALID');
        $otherStudent = $this->createStudent($otherClass, 'STU-OUTSIDE');
        $examination = Examination::create([
            'name' => 'Term 1',
            'type' => 'term',
            'exam_date' => '2026-12-20',
            'academic_year_id' => $year->id,
            'school_class_id' => $class->id,
        ]);

        $this->actingAs($admin)->from(route('examinations.scores', $examination))
            ->post(route('examinations.scores.store', $examination), [
                'max_marks' => 100,
                'scores' => [$otherStudent->id => [$subject->id => 80]],
            ])
            ->assertSessionHasErrors('scores');

        $this->from(route('examinations.scores', $examination))
            ->post(route('examinations.scores.store', $examination), [
                'max_marks' => 100,
                'scores' => [$student->id => [$otherSubject->id => 80]],
            ])
            ->assertSessionHasErrors('scores');

        $this->from(route('examinations.scores', $examination))
            ->post(route('examinations.scores.store', $examination), [
                'max_marks' => 100,
                'scores' => [$student->id => [$subject->id => 80]],
            ])
            ->assertRedirect(route('examinations.scores', $examination));

        $this->assertSame(1, StudentScore::count());
    }

    public function test_dashboard_attendance_uses_configured_school_timezone(): void
    {
        $admin = $this->createAdmin();
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);
        $class = SchoolClass::create([
            'name' => 'Grade 1',
            'code' => 'G1',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $student = $this->createStudent($class, 'STU-TODAY');
        Setting::create(['key' => 'timezone', 'value' => 'Asia/Phnom_Penh']);
        Attendance::create([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'attendance_date' => '2026-12-25',
            'status' => 'present',
        ]);

        Carbon::setTestNow('2026-12-24 18:30:00 UTC');
        try {
            $this->actingAs($admin)->get('/dashboard')->assertViewHas('presentToday', 1);
        } finally {
            Carbon::setTestNow();
        }
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);
    }

    private function createStudent(SchoolClass $class, string $studentId): Student
    {
        return Student::create([
            'student_id' => $studentId,
            'first_name' => 'Test',
            'last_name' => 'Student',
            'gender' => 'female',
            'school_class_id' => $class->id,
            'academic_year_id' => $class->academic_year_id,
            'enrollment_date' => '2026-09-01',
            'status' => 'active',
        ]);
    }
}
