<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardGenderDistributionTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_gender_counts_and_percentages(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $this->createStudent('STU-F1', 'female');
        $this->createStudent('STU-F2', 'female');
        $this->createStudent('STU-M1', 'male');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalStudents', 3)
            ->assertViewHas('genderDistribution', function ($distribution) {
                $counts = collect($distribution)->keyBy('gender');

                return $counts['female']['count'] === 2
                    && $counts['female']['percentage'] === 66.7
                    && $counts['male']['count'] === 1
                    && $counts['male']['percentage'] === 33.3;
            })
            ->assertSee('66.7%')
            ->assertSee('33.3%');
    }

    public function test_teacher_dashboard_only_counts_students_in_assigned_classes(): void
    {
        $teacher = Teacher::create([
            'teacher_id' => 'TCH-GENDER',
            'name' => 'Dashboard Teacher',
            'email' => 'teacher@example.test',
            'status' => 'active',
        ]);
        $user = $this->createUser('teacher', 'teacher@example.test');
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'is_current' => true,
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
        $this->createStudent('STU-ASSIGNED-F', 'female', $assignedClass->id);
        $this->createStudent('STU-ASSIGNED-M', 'male', $assignedClass->id);
        $this->createStudent('STU-OTHER-F', 'female', $otherClass->id);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalStudents', 2)
            ->assertViewHas('genderDistribution', function ($distribution) {
                $counts = collect($distribution)->keyBy('gender');

                return $counts['female']['count'] === 1
                    && $counts['male']['count'] === 1;
            });
    }

    private function createStudent(string $studentId, string $gender, ?int $classId = null): Student
    {
        return Student::create([
            'student_id' => $studentId,
            'first_name' => 'Test',
            'last_name' => 'Student',
            'gender' => $gender,
            'school_class_id' => $classId,
            'enrollment_date' => '2026-09-01',
            'status' => 'active',
        ]);
    }

    private function createUser(string $role, string $email): User
    {
        return User::create([
            'name' => 'Dashboard User',
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
            'is_active' => true,
        ]);
    }
}
