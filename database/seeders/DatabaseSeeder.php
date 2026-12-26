<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\FeeCategory;
use App\Models\GradingScale;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD');
        if (! $adminPassword) {
            throw new \RuntimeException('Set SEED_ADMIN_PASSWORD in your environment before running database seeders.');
        }
        User::updateOrCreate(['email' => 'admin@school.test'], [
            'name' => 'អ្នកគ្រប់គ្រងប្រព័ន្ធ', 'password' => Hash::make($adminPassword), 'role' => 'super_admin', 'is_active' => true,
        ]);
        $year = AcademicYear::create(['name' => '2026-2027', 'start_date' => '2026-09-01', 'end_date' => '2027-06-30', 'is_current' => true, 'status' => 'active']);
        $teacher = Teacher::create(['teacher_id' => 'TCH-0001', 'name' => 'គ្រូបង្រៀនគំរូ', 'gender' => 'female', 'phone' => '555-0101', 'email' => 'emily@school.test', 'qualification' => 'បរិញ្ញាបត្រអប់រំ', 'specialization' => 'គណិតវិទ្យា', 'hire_date' => '2024-01-15', 'status' => 'active']);
        $class = SchoolClass::create(['name' => 'ថ្នាក់ទី១០ ក', 'code' => 'G10A', 'grade_level' => '10', 'academic_year_id' => $year->id, 'class_teacher_id' => $teacher->id, 'room_number' => 'បន្ទប់១០១', 'capacity' => 40, 'status' => 'active']);
        Subject::create(['name' => 'គណិតវិទ្យា', 'code' => 'MATH10', 'teacher_id' => $teacher->id, 'school_class_id' => $class->id, 'status' => 'active']);
        Subject::create(['name' => 'ភាសាអង់គ្លេស', 'code' => 'ENG10', 'school_class_id' => $class->id, 'status' => 'active']);
        $student = Student::create(['student_id' => 'STU-0001', 'first_name' => 'ដារ៉ា', 'last_name' => 'សុខ', 'gender' => 'male', 'date_of_birth' => '2011-04-12', 'place_of_birth' => 'ភ្នំពេញ', 'phone' => '555-0201', 'email' => 'noah@example.test', 'address' => 'អាសយដ្ឋានសាកល្បង រាជធានីភ្នំពេញ', 'school_class_id' => $class->id, 'academic_year_id' => $year->id, 'enrollment_date' => '2026-09-01', 'status' => 'active']);
        $parent = ParentGuardian::create(['name' => 'សុខ វិសាល', 'phone' => '555-0301', 'email' => 'michael@example.test', 'occupation' => 'វិស្វករ', 'address' => 'អាសយដ្ឋានសាកល្បង រាជធានីភ្នំពេញ']);
        $student->parents()->attach($parent->id, ['relationship' => 'ឪពុក', 'is_primary' => true]);
        $category = FeeCategory::create(['name' => 'ថ្លៃសិក្សា', 'amount' => 1200, 'frequency' => 'term', 'description' => 'ថ្លៃសិក្សាប្រចាំឆ្នាំ']);
        $fee = StudentFee::create(['student_id' => $student->id, 'fee_category_id' => $category->id, 'academic_year_id' => $year->id, 'amount' => 1200, 'due_date' => '2026-10-01']);
        Payment::create(['reference' => 'PAY-'.strtoupper(substr(uniqid(), -8)), 'student_fee_id' => $fee->id, 'amount' => 500, 'payment_method' => 'bank_transfer', 'status' => 'partial', 'paid_at' => now()]);
        foreach ([
            ['name' => 'ល្អប្រសើរ', 'minimum_percentage' => 80, 'maximum_percentage' => 100, 'grade' => 'A', 'remark' => 'ល្អប្រសើរ'],
            ['name' => 'ល្អណាស់', 'minimum_percentage' => 70, 'maximum_percentage' => 79.99, 'grade' => 'B', 'remark' => 'ល្អណាស់'],
            ['name' => 'ល្អ', 'minimum_percentage' => 60, 'maximum_percentage' => 69.99, 'grade' => 'C', 'remark' => 'ល្អ'],
            ['name' => 'ជាប់', 'minimum_percentage' => 50, 'maximum_percentage' => 59.99, 'grade' => 'D', 'remark' => 'ជាប់'],
            ['name' => 'ធ្លាក់', 'minimum_percentage' => 0, 'maximum_percentage' => 49.99, 'grade' => 'F', 'remark' => 'ត្រូវការកែលម្អ'],
        ] as $scale) {
            GradingScale::updateOrCreate(['name' => $scale['name']], $scale);
        }
    }
}
