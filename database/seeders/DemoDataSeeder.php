<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\FeeCategory;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Teacher;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_US');
        $faker->seed(20261225);

        $academicYear = AcademicYear::where('is_current', true)->first();
        if (! $academicYear) {
            $academicYear = AcademicYear::firstOrCreate(
                ['name' => '2026-2027'],
                [
                    'start_date' => '2026-09-01',
                    'end_date' => '2027-06-30',
                    'is_current' => true,
                    'status' => 'active',
                ]
            );
        }

        $teacher = Teacher::firstOrCreate(
            ['teacher_id' => 'DEMO-TCH-001'],
            [
                'name' => 'គ្រូបង្រៀនសាកល្បង',
                'gender' => 'female',
                'email' => 'demo.teacher@example.test',
                'qualification' => 'បរិញ្ញាបត្រអប់រំ',
                'specialization' => 'ការសិក្សាទូទៅ',
                'hire_date' => '2024-09-01',
                'status' => 'active',
            ]
        );

        $classes = collect(KhmerDemoData::classes())->map(fn (array $data, string $code) => SchoolClass::firstOrCreate(
            ['code' => $code],
            [
                'name' => $data['name'],
                'grade_level' => $data['grade_level'],
                'academic_year_id' => $academicYear->id,
                'class_teacher_id' => $teacher->id,
                'room_number' => $data['room_number'],
                'capacity' => 30,
                'status' => 'active',
            ]
        ))->values();

        $feeCategory = FeeCategory::whereIn('name', ['Demo Tuition 2026-2027', KhmerDemoData::feeCategoryName()])->first();
        if (! $feeCategory) {
            $feeCategory = FeeCategory::create([
                'name' => KhmerDemoData::feeCategoryName(),
                'description' => KhmerDemoData::feeCategoryDescription(),
                'amount' => 1200,
                'frequency' => 'term',
            ]);
        } else {
            $feeCategory->update([
                'name' => KhmerDemoData::feeCategoryName(),
                'description' => KhmerDemoData::feeCategoryDescription(),
            ]);
        }
        $attendanceDate = Carbon::now('Asia/Phnom_Penh')->toDateString();

        for ($number = 1; $number <= 30; $number++) {
            $studentCode = sprintf('DEMO-2026-%04d', $number);
            $parentEmail = sprintf('demo.parent.%02d@example.test', $number);
            $studentEmail = sprintf('demo.student.%02d@example.test', $number);
            $studentClass = $classes[($number - 1) % $classes->count()];
            $localizedStudent = KhmerDemoData::student($number);
            $localizedAddress = KhmerDemoData::address($number);

            $parent = ParentGuardian::firstOrCreate(
                ['email' => $parentEmail],
                [
                    'name' => KhmerDemoData::parentName($number),
                    'phone' => '+855 12 '.$faker->numerify('### ###'),
                    'occupation' => KhmerDemoData::occupation($number),
                    'address' => $localizedAddress,
                ]
            );

            $student = Student::firstOrCreate(
                ['student_id' => $studentCode],
                [
                    ...$localizedStudent,
                    'gender' => $faker->randomElement(['male', 'female']),
                    'date_of_birth' => $faker->dateTimeBetween('-16 years', '-8 years')->format('Y-m-d'),
                    'phone' => '+855 10 '.$faker->numerify('### ###'),
                    'email' => $studentEmail,
                    'address' => $localizedAddress,
                    'school_class_id' => $studentClass->id,
                    'academic_year_id' => $academicYear->id,
                    'enrollment_date' => '2026-09-01',
                    'status' => 'active',
                ]
            );

            $student->parents()->syncWithoutDetaching([
                $parent->id => ['relationship' => 'អាណាព្យាបាល', 'is_primary' => true],
            ]);

            $attendance = Attendance::where('student_id', $student->id)
                ->whereDate('attendance_date', $attendanceDate)
                ->first();
            $attendanceData = [
                'school_class_id' => $studentClass->id,
                'attendance_date' => $attendanceDate,
                'status' => $faker->randomElement(['present', 'present', 'present', 'late', 'absent']),
            ];
            if ($attendance) {
                $attendance->update($attendanceData);
            } else {
                Attendance::create(['student_id' => $student->id, ...$attendanceData]);
            }

            $studentFee = StudentFee::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'fee_category_id' => $feeCategory->id,
                    'academic_year_id' => $academicYear->id,
                ],
                [
                    'amount' => 1200,
                    'due_date' => '2027-01-15',
                ]
            );

            Payment::updateOrCreate(
                ['reference' => sprintf('DEMO-PAY-2026-%04d', $number)],
                [
                    'student_fee_id' => $studentFee->id,
                    'amount' => 300 + (($number % 4) * 100),
                    'payment_method' => $number % 2 === 0 ? 'cash' : 'bank_transfer',
                    'status' => 'partial',
                    'paid_at' => Carbon::now('Asia/Phnom_Penh'),
                    'notes' => 'ប្រតិបត្តិការទូទាត់សាកល្បង',
                ]
            );
        }

        $this->call(KhmerDemoDataSeeder::class);
    }
}
