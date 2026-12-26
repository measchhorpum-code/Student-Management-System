<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Examination;
use App\Models\ExamSubject;
use App\Models\FeeCategory;
use App\Models\GradingScale;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudentScore;
use App\Models\Subject;
use App\Models\Teacher;
use Database\Seeders\EnsureMinimumSchoolDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnsureMinimumSchoolDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_ensures_five_school_records_per_module_and_is_repeat_safe(): void
    {
        $this->seed(EnsureMinimumSchoolDataSeeder::class);
        $counts = $this->recordCounts();

        foreach ($counts as $module => $count) {
            $this->assertGreaterThanOrEqual(5, $count, $module);
        }
        $this->assertSame(1, AcademicYear::where('is_current', true)->count());
        $this->assertSame(5, Examination::count());
        $this->assertSame(5, StudentScore::count());

        $this->seed(EnsureMinimumSchoolDataSeeder::class);

        $this->assertSame($counts, $this->recordCounts());
    }

    private function recordCounts(): array
    {
        return [
            'academic_years' => AcademicYear::count(),
            'parents' => ParentGuardian::count(),
            'teachers' => Teacher::count(),
            'classes' => SchoolClass::count(),
            'subjects' => Subject::count(),
            'students' => Student::count(),
            'attendance' => Attendance::count(),
            'examinations' => Examination::count(),
            'exam_subjects' => ExamSubject::count(),
            'grading_scales' => GradingScale::count(),
            'scores' => StudentScore::count(),
            'fee_categories' => FeeCategory::count(),
            'student_fees' => StudentFee::count(),
            'payments' => Payment::count(),
        ];
    }
}
