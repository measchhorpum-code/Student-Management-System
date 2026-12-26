<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\FeeCategory;
use App\Models\GradingScale;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinancialRecordEditingTest extends TestCase
{
    use RefreshDatabase;

    public function test_accountant_can_edit_student_fee_amount_and_due_date(): void
    {
        $accountant = $this->createUser('accountant', 'accountant@example.test');
        [$fee] = $this->createStudentFee();

        $this->actingAs($accountant)
            ->get(route('student-fees.index'))
            ->assertOk()
            ->assertSee(route('student-fees.update', $fee), false);

        $this->put(route('student-fees.update', $fee), [
            'amount' => 125,
            'due_date' => '2027-02-01',
        ])->assertRedirect()
            ->assertSessionHas('success', __('Student fee updated successfully.'));

        $this->assertSame(125.0, (float) $fee->fresh()->amount);
        $this->assertSame('2027-02-01', $fee->fresh()->due_date->toDateString());
    }

    public function test_student_fee_cannot_be_reduced_below_payments_already_recorded(): void
    {
        $accountant = $this->createUser('accountant', 'accountant@example.test');
        [$fee] = $this->createStudentFee();
        Payment::create([
            'reference' => 'PAY-EXISTING',
            'student_fee_id' => $fee->id,
            'amount' => 75,
            'payment_method' => 'cash',
            'status' => 'partial',
        ]);

        $this->actingAs($accountant)
            ->from(route('student-fees.index'))
            ->put(route('student-fees.update', $fee), [
                'amount' => 50,
                'due_date' => '2027-02-01',
            ])
            ->assertRedirect(route('student-fees.index'))
            ->assertSessionHasErrors('amount');

        $this->assertSame(100.0, (float) $fee->fresh()->amount);
    }

    public function test_school_admin_can_edit_a_fee_category(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $category = FeeCategory::create([
            'name' => 'Tuition',
            'amount' => 100,
            'frequency' => 'term',
        ]);

        $this->actingAs($admin)
            ->get(route('fee-categories.index'))
            ->assertOk()
            ->assertSee(route('fee-categories.update', $category), false);

        $this->put(route('fee-categories.update', $category), [
            'name' => 'Updated Tuition',
            'amount' => 125,
            'frequency' => 'annual',
            'description' => 'Updated description',
        ])->assertRedirect()
            ->assertSessionHas('success', __('Fee category updated successfully.'));

        $this->assertSame('Updated Tuition', $category->fresh()->name);
        $this->assertSame('annual', $category->fresh()->frequency);
    }

    public function test_school_admin_can_edit_a_grading_scale(): void
    {
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $scale = GradingScale::create([
            'name' => 'Good',
            'minimum_percentage' => 70,
            'maximum_percentage' => 89.99,
            'grade' => 'B',
            'remark' => 'Good',
        ]);

        $this->actingAs($admin)
            ->get(route('grades.scales'))
            ->assertOk()
            ->assertSee(route('grades.scales.update', $scale), false);

        $this->put(route('grades.scales.update', $scale), [
            'name' => 'Excellent',
            'minimum_percentage' => 90,
            'maximum_percentage' => 100,
            'grade' => 'A',
            'remark' => 'Excellent',
        ])->assertRedirect()
            ->assertSessionHas('success', __('Grading scale updated successfully.'));

        $this->assertSame('Excellent', $scale->fresh()->name);
        $this->assertSame('A', $scale->fresh()->grade);
    }

    public function test_accountant_can_edit_payment_amount_and_recalculate_statuses(): void
    {
        $accountant = $this->createUser('accountant', 'accountant@example.test');
        [$fee] = $this->createStudentFee();
        $firstPayment = Payment::create([
            'reference' => 'PAY-FIRST',
            'student_fee_id' => $fee->id,
            'amount' => 40,
            'payment_method' => 'cash',
            'status' => 'partial',
            'paid_at' => '2026-12-01 10:00:00',
        ]);
        $lastPayment = Payment::create([
            'reference' => 'PAY-LAST',
            'student_fee_id' => $fee->id,
            'amount' => 60,
            'payment_method' => 'bank_transfer',
            'status' => 'paid',
            'paid_at' => '2026-12-02 10:00:00',
        ]);

        $this->actingAs($accountant)
            ->get(route('payments.index'))
            ->assertOk()
            ->assertSee(route('payments.update', $lastPayment), false);

        $this->put(route('payments.update', $lastPayment), [
            'amount' => 50,
            'payment_method' => 'card',
            'paid_at' => '2026-12-03T11:30',
            'notes' => 'Corrected amount',
        ])->assertRedirect()
            ->assertSessionHas('success', __('Payment updated successfully.'));

        $this->assertSame(50.0, (float) $lastPayment->fresh()->amount);
        $this->assertSame('partial', $lastPayment->fresh()->status);
        $this->assertSame('card', $lastPayment->fresh()->payment_method);
        $this->assertSame('partial', $firstPayment->fresh()->status);
        $this->assertSame(90.0, $fee->fresh()->paidAmount());
    }

    public function test_payment_edit_cannot_exceed_remaining_balance(): void
    {
        $accountant = $this->createUser('accountant', 'accountant@example.test');
        [$fee] = $this->createStudentFee();
        Payment::create([
            'reference' => 'PAY-FIRST',
            'student_fee_id' => $fee->id,
            'amount' => 40,
            'payment_method' => 'cash',
            'status' => 'partial',
        ]);
        $payment = Payment::create([
            'reference' => 'PAY-LAST',
            'student_fee_id' => $fee->id,
            'amount' => 60,
            'payment_method' => 'cash',
            'status' => 'paid',
        ]);

        $this->actingAs($accountant)
            ->from(route('payments.index'))
            ->put(route('payments.update', $payment), [
                'amount' => 70,
                'payment_method' => 'cash',
            ])
            ->assertRedirect(route('payments.index'))
            ->assertSessionHasErrors('amount');

        $this->assertSame(60.0, (float) $payment->fresh()->amount);
        $this->assertSame(100.0, $fee->fresh()->paidAmount());
    }

    public function test_settings_can_customize_graduation_certificate_template_and_logo(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('school_admin', 'admin@example.test');

        $this->actingAs($admin)
            ->put(route('settings.update'), [
                'school_name' => 'Test School',
                'certificate_eyebrow' => 'Official Achievement',
                'certificate_title' => 'Certificate of Achievement',
                'certificate_intro' => 'This certificate is presented to',
                'certificate_statement' => 'for completing :school_name.',
                'certificate_signatory_title' => 'Director',
                'certificate_issued_date' => '2026-10-03',
                'certificate_logo_file' => UploadedFile::fake()->image('school-logo.png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success', __('System settings saved successfully.'));

        $logoPath = Setting::where('key', 'certificate_logo')->value('value');
        Storage::disk('public')->assertExists($logoPath);

        $this->get(route('certificates.template'))
            ->assertOk()
            ->assertSee('Official Achievement')
            ->assertSee('Certificate of Achievement')
            ->assertSee('for completing Test School.')
            ->assertSee('Director')
            ->assertSee('October 3, 2026')
            ->assertSee('storage/'.$logoPath, false);
    }

    public function test_school_admin_can_remove_certificate_template_logo(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('school_admin', 'admin@example.test');
        $logoPath = 'school/current-logo.png';
        Storage::disk('public')->put($logoPath, 'existing logo');
        Setting::create(['key' => 'certificate_logo', 'value' => $logoPath]);

        $this->actingAs($admin)
            ->put(route('settings.update'), [
                'school_name' => 'Test School',
                'remove_certificate_logo' => true,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', __('System settings saved successfully.'));

        $this->assertNull(Setting::where('key', 'certificate_logo')->value('value'));
        Storage::disk('public')->assertMissing($logoPath);
    }

    /**
     * @return array{0: StudentFee, 1: Student, 2: AcademicYear, 3: FeeCategory}
     */
    private function createStudentFee(): array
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
            'due_date' => '2027-01-15',
        ]);

        return [$fee, $student, $year, $category];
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
