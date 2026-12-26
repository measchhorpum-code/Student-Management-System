<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\FeeCategory;
use App\Models\Payment;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_exports_neutralize_spreadsheet_formula_prefixes(): void
    {
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);
        $student = Student::create([
            'student_id' => '=1+1',
            'first_name' => '@SUM(1,1)',
            'last_name' => 'Student',
            'gender' => 'female',
            'enrollment_date' => '2026-09-01',
            'status' => 'active',
        ]);
        $academicYear = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);
        $category = FeeCategory::create([
            'name' => 'Tuition',
            'amount' => 100,
            'frequency' => 'term',
        ]);
        $fee = StudentFee::create([
            'student_id' => $student->id,
            'fee_category_id' => $category->id,
            'academic_year_id' => $academicYear->id,
            'amount' => 100,
        ]);
        Payment::create([
            'reference' => '+SUM(1,1)',
            'student_fee_id' => $fee->id,
            'amount' => 10,
            'payment_method' => 'cash',
            'status' => 'partial',
        ]);

        $studentCsv = $this->actingAs($admin)
            ->get(route('reports.students.csv'))
            ->assertOk()
            ->streamedContent();
        $paymentCsv = $this->get(route('reports.payments.csv'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString("'=1+1", $studentCsv);
        $this->assertStringContainsString("\"'@SUM(1,1)", $studentCsv);
        $this->assertStringContainsString("\"'+SUM(1,1)", $paymentCsv);
    }
}
