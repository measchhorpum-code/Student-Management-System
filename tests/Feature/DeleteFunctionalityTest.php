<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Examination;
use App\Models\FeeCategory;
use App\Models\GradingScale;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudentScore;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_admin_can_delete_another_user(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $user = $this->createUser('staff', 'staff@example.test');

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee(route('users.destroy', $user), false);

        $this->actingAs($admin)
            ->from(route('users.index'))
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success', __('User account deleted successfully.'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_user_cannot_delete_their_own_account(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertForbidden();

        $this->assertModelExists($admin);
    }

    public function test_school_admin_cannot_delete_a_super_admin_account(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $superAdmin = $this->createUser('super_admin', 'super-admin@example.test');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $superAdmin))
            ->assertForbidden();

        $this->assertModelExists($superAdmin);
    }

    public function test_admin_can_delete_an_attendance_record(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        [$class, $student] = $this->createClassWithStudent();
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'attendance_date' => '2026-12-25',
            'status' => 'present',
        ]);

        $this->actingAs($admin)
            ->from(route('attendance.history'))
            ->delete(route('attendance.destroy', $attendance))
            ->assertRedirect(route('attendance.history'))
            ->assertSessionHas('success', __('Attendance record deleted successfully.'));

        $this->assertDatabaseMissing('attendances', ['id' => $attendance->id]);
    }

    public function test_teacher_cannot_delete_attendance_for_an_unassigned_class(): void
    {
        $teacher = $this->createUser('teacher', 'teacher@example.test');
        [$class, $student] = $this->createClassWithStudent();
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'attendance_date' => '2026-12-25',
            'status' => 'present',
        ]);

        $this->actingAs($teacher)
            ->delete(route('attendance.destroy', $attendance))
            ->assertForbidden();

        $this->assertModelExists($attendance);
    }

    public function test_admin_can_delete_a_score_only_through_its_examination(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        [$class, $student, $year] = $this->createClassWithStudent();
        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH-1',
            'school_class_id' => $class->id,
            'status' => 'active',
        ]);
        $examination = Examination::create([
            'name' => 'Term 1',
            'type' => 'term',
            'exam_date' => '2026-12-20',
            'academic_year_id' => $year->id,
            'school_class_id' => $class->id,
        ]);
        $otherExamination = Examination::create([
            'name' => 'Term 2',
            'type' => 'term',
            'exam_date' => '2027-03-20',
            'academic_year_id' => $year->id,
            'school_class_id' => $class->id,
        ]);
        $score = StudentScore::create([
            'examination_id' => $examination->id,
            'subject_id' => $subject->id,
            'student_id' => $student->id,
            'marks' => 80,
            'percentage' => 80,
            'grade' => 'B',
        ]);

        $this->actingAs($admin)
            ->get(route('examinations.scores', $examination))
            ->assertOk()
            ->assertSee('form="delete-score-'.$score->id.'"', false)
            ->assertSee(route('examinations.scores.destroy', [$examination, $score]), false);

        $this->actingAs($admin)
            ->delete(route('examinations.scores.destroy', [$otherExamination, $score]))
            ->assertNotFound();

        $this->assertModelExists($score);

        $this->from(route('examinations.scores', $examination))
            ->delete(route('examinations.scores.destroy', [$examination, $score]))
            ->assertRedirect(route('examinations.scores', $examination))
            ->assertSessionHas('success', __('Student score deleted successfully.'));

        $this->assertDatabaseMissing('student_scores', ['id' => $score->id]);
    }

    public function test_admin_can_delete_a_grading_scale(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $scale = GradingScale::create([
            'name' => 'Excellent',
            'minimum_percentage' => 90,
            'maximum_percentage' => 100,
            'grade' => 'A',
        ]);

        $this->actingAs($admin)
            ->get(route('grades.scales'))
            ->assertOk()
            ->assertSee(route('grades.scales.destroy', $scale), false);

        $this->actingAs($admin)
            ->from(route('grades.scales'))
            ->delete(route('grades.scales.destroy', $scale))
            ->assertRedirect(route('grades.scales'))
            ->assertSessionHas('success', __('Grading scale deleted successfully.'));

        $this->assertDatabaseMissing('grading_scales', ['id' => $scale->id]);
    }

    public function test_accountant_can_delete_a_payment_and_fee_balance_is_recalculated(): void
    {
        $accountant = $this->createUser('accountant', 'accountant@example.test');
        [$class, $student, $year] = $this->createClassWithStudent();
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
        $firstPayment = Payment::create([
            'reference' => 'PAY-FIRST',
            'student_fee_id' => $fee->id,
            'amount' => 40,
            'status' => 'partial',
        ]);
        $lastPayment = Payment::create([
            'reference' => 'PAY-LAST',
            'student_fee_id' => $fee->id,
            'amount' => 60,
            'status' => 'paid',
        ]);

        $this->actingAs($accountant)
            ->from(route('payments.index'))
            ->delete(route('payments.destroy', $lastPayment))
            ->assertRedirect(route('payments.index'))
            ->assertSessionHas('success', __('Payment deleted successfully.'));

        $this->assertDatabaseMissing('payments', ['id' => $lastPayment->id]);
        $this->assertSame(40.0, $fee->fresh()->paidAmount());
        $this->assertSame('partial', $firstPayment->fresh()->status);
    }

    /**
     * @return array{0: SchoolClass, 1: Student, 2: AcademicYear}
     */
    private function createClassWithStudent(): array
    {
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
        $student = Student::create([
            'student_id' => 'STU-001',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'gender' => 'female',
            'school_class_id' => $class->id,
            'academic_year_id' => $year->id,
            'enrollment_date' => '2026-09-01',
            'status' => 'active',
        ]);

        return [$class, $student, $year];
    }

    private function createUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst(str_replace('_', ' ', $role)),
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
            'is_active' => true,
        ]);
    }
}
