<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraduationCertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_print_certificates_only_for_graduated_students(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'is_current' => true,
            'status' => 'active',
        ]);
        $class = SchoolClass::create([
            'name' => 'Grade 12 - A',
            'code' => 'G12A',
            'grade_level' => '12',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $graduate = $this->createStudent('STU-GRAD', 'graduated', $year, $class);
        $activeStudent = $this->createStudent('STU-ACTIVE', 'active', $year, $class);
        $this->actingAs($admin)
            ->put(route('settings.update'), [
                'school_name' => 'Test School',
                'principal_name' => 'Principal Test',
            ])
            ->assertSessionHas('success');

        $this
            ->get(route('certificates.index'))
            ->assertOk()
            ->assertSee('STU-GRAD')
            ->assertDontSee('STU-ACTIVE');

        $this->get(route('certificates.graduation', $graduate))
            ->assertOk()
            ->assertSee('Certificate of Graduation')
            ->assertSee('Test School')
            ->assertSee($graduate->full_name)
            ->assertSee('Principal Test')
            ->assertSee(now()->format('F j, Y'))
            ->assertSee('2026-2027');

        $this->get(route('certificates.graduation', $activeStudent))
            ->assertNotFound();
    }

    public function test_only_school_administrators_can_access_graduation_certificates(): void
    {
        $teacher = $this->createUser('teacher', 'teacher@example.test');

        $this->actingAs($teacher)
            ->get(route('certificates.index'))
            ->assertForbidden();
    }

    public function test_admin_can_preview_a_watermarked_template_without_issuing_a_certificate(): void
    {
        $admin = $this->createUser('school_admin', 'template-admin@example.test');

        $this->actingAs($admin)
            ->get(route('certificates.template'))
            ->assertOk()
            ->assertSee('SAMPLE TEMPLATE')
            ->assertSee('Student Name')
            ->assertSee('Student ID')
            ->assertSee('Class Name')
            ->assertSee('Academic Year')
            ->assertSee('Principal Name')
            ->assertSee(now()->format('F j, Y'));

        $this->assertSame(0, Student::count());
    }

    public function test_admin_can_preview_template_with_an_existing_student_name_without_changing_status(): void
    {
        $admin = $this->createUser('school_admin', 'named-template-admin@example.test');
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'is_current' => true,
            'status' => 'active',
        ]);
        $class = SchoolClass::create([
            'name' => 'Grade 12 - B',
            'code' => 'G12B',
            'grade_level' => '12',
            'academic_year_id' => $year->id,
            'capacity' => 30,
            'status' => 'active',
        ]);
        $student = $this->createStudent('STU-SAMPLE', 'active', $year, $class);

        $this->actingAs($admin)
            ->get(route('certificates.template', ['student_id' => $student->id]))
            ->assertOk()
            ->assertSee('SAMPLE TEMPLATE')
            ->assertSee($student->full_name)
            ->assertSee($student->student_id)
            ->assertSee($class->name)
            ->assertSee($year->name);

        $this->assertSame('active', $student->fresh()->status);
        $this->assertSame(1, Student::count());
    }

    private function createStudent(string $studentId, string $status, AcademicYear $year, SchoolClass $class): Student
    {
        return Student::create([
            'student_id' => $studentId,
            'first_name' => 'Graduation',
            'last_name' => 'Candidate',
            'gender' => 'female',
            'school_class_id' => $class->id,
            'academic_year_id' => $year->id,
            'enrollment_date' => '2026-09-01',
            'status' => $status,
        ]);
    }

    private function createUser(string $role, string $email): User
    {
        return User::create([
            'name' => 'Certificate User',
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
            'is_active' => true,
        ]);
    }
}
