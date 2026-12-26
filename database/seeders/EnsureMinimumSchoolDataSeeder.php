<?php

namespace Database\Seeders;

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
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EnsureMinimumSchoolDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KhmerDemoDataSeeder::class);

        DB::transaction(function (): void {
            $academicYear = $this->ensureCurrentAcademicYear();
            $this->ensureAcademicYears();
            $this->ensureTeachers();
            $teachers = Teacher::where('teacher_id', 'like', 'DEMO-TCH-%')->orderBy('id')->get();
            $this->ensureClasses($academicYear, $teachers);
            $classes = SchoolClass::orderBy('id')->get();
            $scoreClass = SchoolClass::withCount('students')
                ->orderByDesc('students_count')
                ->orderBy('id')
                ->firstOrFail();

            $this->ensureParents();
            $this->ensureStudents($academicYear, $scoreClass);
            $this->ensureAttendance($scoreClass);
            $this->ensureSubjects($classes, $teachers);
            $scoreSubject = $this->ensureSubjectForClass($scoreClass, $teachers->first());
            $this->ensureFeeCategories();
            $this->ensureStudentFees($academicYear);
            $this->ensurePayments();
            $this->ensureGradingScales();
            $this->ensureExaminations($academicYear, $scoreClass);
            $this->ensureExamSubjects($scoreSubject);
            $this->ensureScores($academicYear, $scoreClass, $scoreSubject);
        });
    }

    private function ensureCurrentAcademicYear(): AcademicYear
    {
        $academicYear = AcademicYear::where('is_current', true)->first();
        if ($academicYear) {
            return $academicYear;
        }

        $academicYear = AcademicYear::where('name', '2026-2027')->first();
        if ($academicYear) {
            $academicYear->update(['is_current' => true, 'status' => 'active']);

            return $academicYear;
        }

        return AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'is_current' => true,
            'status' => 'active',
        ]);
    }

    private function ensureAcademicYears(): void
    {
        for ($year = 2025; AcademicYear::count() < 5; $year--) {
            $name = $year.'-'.($year + 1);
            AcademicYear::firstOrCreate(
                ['name' => $name],
                [
                    'start_date' => $year.'-09-01',
                    'end_date' => ($year + 1).'-06-30',
                    'is_current' => false,
                    'status' => 'inactive',
                ]
            );
        }
    }

    private function ensureTeachers(): void
    {
        $profiles = [
            ['name' => 'គ្រូ សុភា', 'gender' => 'female', 'specialization' => 'គណិតវិទ្យា'],
            ['name' => 'គ្រូ វិសាល', 'gender' => 'male', 'specialization' => 'វិទ្យាសាស្ត្រ'],
            ['name' => 'គ្រូ ស្រីនាង', 'gender' => 'female', 'specialization' => 'ភាសាខ្មែរ'],
            ['name' => 'គ្រូ រតនា', 'gender' => 'male', 'specialization' => 'ភាសាអង់គ្លេស'],
            ['name' => 'គ្រូ មាលា', 'gender' => 'female', 'specialization' => 'ប្រវត្តិសាស្ត្រ'],
        ];

        foreach ($profiles as $index => $profile) {
            if (Teacher::count() >= 5) {
                break;
            }

            $number = $index + 1;
            $teacherId = sprintf('DEMO-TCH-%03d', $number);
            if (Teacher::where('teacher_id', $teacherId)->exists()) {
                continue;
            }

            Teacher::create([
                'teacher_id' => $teacherId,
                ...$profile,
                'phone' => sprintf('+855 12 000 %03d', $number),
                'email' => sprintf('demo.teacher.%02d@example.test', $number),
                'address' => KhmerDemoData::address($number),
                'qualification' => 'បរិញ្ញាបត្រអប់រំ',
                'hire_date' => '2024-09-01',
                'status' => 'active',
            ]);
        }
    }

    private function ensureClasses(AcademicYear $academicYear, $teachers): void
    {
        $classProfiles = KhmerDemoData::classes() + [
            'DEMO-G8B' => ['name' => 'ថ្នាក់ទី៨ ខ', 'grade_level' => '8', 'room_number' => 'បន្ទប់សាកល្បង ៨ខ'],
            'DEMO-G9A' => ['name' => 'ថ្នាក់ទី៩ ក', 'grade_level' => '9', 'room_number' => 'បន្ទប់សាកល្បង ៩ក'],
        ];

        $position = 0;
        foreach ($classProfiles as $code => $data) {
            if (SchoolClass::count() >= 5) {
                break;
            }

            if (SchoolClass::where('code', $code)->exists()) {
                $position++;

                continue;
            }

            SchoolClass::create([
                'name' => $data['name'],
                'code' => $code,
                'grade_level' => $data['grade_level'],
                'academic_year_id' => $academicYear->id,
                'class_teacher_id' => $teachers->isNotEmpty()
                    ? $teachers[$position % $teachers->count()]->id
                    : null,
                'room_number' => $data['room_number'],
                'capacity' => 30,
                'description' => 'ថ្នាក់សម្រាប់ទិន្នន័យសាកល្បង',
                'status' => 'active',
            ]);
            $position++;
        }
    }

    private function ensureParents(): void
    {
        for ($number = 1; ParentGuardian::count() < 5; $number++) {
            $email = sprintf('demo.parent.%02d@example.test', $number);
            if (ParentGuardian::where('email', $email)->exists()) {
                continue;
            }

            ParentGuardian::create([
                'name' => KhmerDemoData::parentName($number),
                'phone' => sprintf('+855 12 000 %03d', $number),
                'email' => $email,
                'occupation' => KhmerDemoData::occupation($number),
                'address' => KhmerDemoData::address($number),
            ]);
        }
    }

    private function ensureStudents(AcademicYear $academicYear, SchoolClass $schoolClass): void
    {
        for ($number = 1; Student::count() < 5; $number++) {
            $studentCode = sprintf('DEMO-2026-%04d', $number);
            $student = Student::where('student_id', $studentCode)->first();
            if (! $student) {
                $localizedStudent = KhmerDemoData::student($number);
                $student = Student::create([
                    'student_id' => $studentCode,
                    ...$localizedStudent,
                    'gender' => $number % 2 === 0 ? 'female' : 'male',
                    'date_of_birth' => sprintf('2012-01-%02d', $number),
                    'phone' => sprintf('+855 10 000 %03d', $number),
                    'email' => sprintf('demo.student.%02d@example.test', $number),
                    'address' => KhmerDemoData::address($number),
                    'school_class_id' => $schoolClass->id,
                    'academic_year_id' => $academicYear->id,
                    'enrollment_date' => '2026-09-01',
                    'status' => 'active',
                ]);
            }

            $parent = ParentGuardian::firstOrCreate(
                ['email' => sprintf('demo.parent.%02d@example.test', $number)],
                [
                    'name' => KhmerDemoData::parentName($number),
                    'phone' => sprintf('+855 12 000 %03d', $number),
                    'occupation' => KhmerDemoData::occupation($number),
                    'address' => KhmerDemoData::address($number),
                ]
            );
            $student->parents()->syncWithoutDetaching([
                $parent->id => ['relationship' => 'អាណាព្យាបាល', 'is_primary' => true],
            ]);
        }
    }

    private function ensureAttendance(SchoolClass $schoolClass): void
    {
        $students = Student::orderBy('id')->get();
        $dayOffset = 0;

        while (Attendance::count() < 5) {
            foreach ($students as $student) {
                if (Attendance::count() >= 5) {
                    break;
                }

                $date = Carbon::now('Asia/Phnom_Penh')->subDays($dayOffset)->toDateString();
                Attendance::firstOrCreate(
                    ['student_id' => $student->id, 'attendance_date' => $date],
                    [
                        'school_class_id' => $student->school_class_id ?? $schoolClass->id,
                        'status' => 'present',
                        'notes' => 'វត្តមានសាកល្បង',
                    ]
                );
            }
            $dayOffset++;
        }
    }

    private function ensureSubjects($classes, $teachers): void
    {
        $profiles = [
            ['name' => 'គណិតវិទ្យា', 'code' => 'DEMO-SUB-001'],
            ['name' => 'វិទ្យាសាស្ត្រ', 'code' => 'DEMO-SUB-002'],
            ['name' => 'ភាសាខ្មែរ', 'code' => 'DEMO-SUB-003'],
            ['name' => 'ភាសាអង់គ្លេស', 'code' => 'DEMO-SUB-004'],
            ['name' => 'ប្រវត្តិសាស្ត្រ', 'code' => 'DEMO-SUB-005'],
        ];

        foreach ($profiles as $index => $profile) {
            if (Subject::count() >= 5) {
                break;
            }
            if (Subject::where('code', $profile['code'])->exists()) {
                continue;
            }

            Subject::create([
                ...$profile,
                'description' => 'មុខវិជ្ជាសម្រាប់ទិន្នន័យសាកល្បង',
                'teacher_id' => $teachers->isNotEmpty()
                    ? $teachers[$index % $teachers->count()]->id
                    : null,
                'school_class_id' => $classes[$index % $classes->count()]->id,
                'status' => 'active',
            ]);
        }
    }

    private function ensureSubjectForClass(SchoolClass $schoolClass, ?Teacher $teacher): Subject
    {
        $subject = Subject::where('school_class_id', $schoolClass->id)->first();
        if ($subject) {
            return $subject;
        }

        $code = 'DEMO-SCORE-SUBJECT';
        $suffix = 1;
        while (Subject::where('code', $code)->exists()) {
            $code = 'DEMO-SCORE-SUBJECT-'.$suffix++;
        }

        return Subject::create([
            'name' => 'មុខវិជ្ជាសម្រាប់ពិន្ទុសាកល្បង',
            'code' => $code,
            'description' => 'មុខវិជ្ជាសម្រាប់ទិន្នន័យសាកល្បង',
            'teacher_id' => $teacher?->id,
            'school_class_id' => $schoolClass->id,
            'status' => 'active',
        ]);
    }

    private function ensureFeeCategories(): void
    {
        FeeCategory::firstOrCreate(
            ['name' => KhmerDemoData::feeCategoryName()],
            [
                'description' => KhmerDemoData::feeCategoryDescription(),
                'amount' => 1200,
                'frequency' => 'term',
            ]
        );

        $categories = [
            ['name' => 'ថ្លៃសម្ភារៈសិក្សាគំរូ', 'amount' => 400, 'frequency' => 'term'],
            ['name' => 'ថ្លៃសកម្មភាពសាលាគំរូ', 'amount' => 100, 'frequency' => 'annual'],
            ['name' => 'ថ្លៃបណ្ណាល័យគំរូ', 'amount' => 75, 'frequency' => 'one_time'],
            ['name' => 'ថ្លៃសេវាបច្ចេកវិទ្យាគំរូ', 'amount' => 50, 'frequency' => 'monthly'],
        ];

        foreach ($categories as $category) {
            if (FeeCategory::count() >= 5) {
                break;
            }
            FeeCategory::firstOrCreate(
                ['name' => $category['name']],
                [
                    'description' => 'ប្រភេទថ្លៃសម្រាប់ទិន្នន័យសាកល្បង',
                    'amount' => $category['amount'],
                    'frequency' => $category['frequency'],
                ]
            );
        }
    }

    private function ensureStudentFees(AcademicYear $academicYear): void
    {
        $category = FeeCategory::orderBy('id')->firstOrFail();
        foreach (Student::orderBy('id')->get() as $student) {
            if (StudentFee::count() >= 5) {
                break;
            }

            $exists = StudentFee::where('student_id', $student->id)
                ->where('fee_category_id', $category->id)
                ->where('academic_year_id', $academicYear->id)
                ->exists();
            if (! $exists) {
                StudentFee::create([
                    'student_id' => $student->id,
                    'fee_category_id' => $category->id,
                    'academic_year_id' => $academicYear->id,
                    'amount' => $category->amount,
                    'due_date' => '2027-01-15',
                ]);
            }
        }
    }

    private function ensurePayments(): void
    {
        foreach (StudentFee::orderBy('id')->get() as $studentFee) {
            if (Payment::count() >= 5) {
                break;
            }
            if ($studentFee->payments()->exists()) {
                continue;
            }

            $amount = min((float) $studentFee->amount, 100);
            if ($amount <= 0) {
                continue;
            }

            Payment::firstOrCreate(
                ['reference' => sprintf('DEMO-MIN-PAY-%06d', $studentFee->id)],
                [
                    'student_fee_id' => $studentFee->id,
                    'amount' => $amount,
                    'payment_method' => 'cash',
                    'status' => 'paid',
                    'paid_at' => Carbon::now('Asia/Phnom_Penh'),
                    'notes' => 'ការទូទាត់សាកល្បង',
                ]
            );
        }
    }

    private function ensureGradingScales(): void
    {
        $scales = [
            ['name' => 'ល្អប្រសើរ', 'minimum_percentage' => 80, 'maximum_percentage' => 100, 'grade' => 'A', 'remark' => 'ល្អប្រសើរ'],
            ['name' => 'ល្អណាស់', 'minimum_percentage' => 70, 'maximum_percentage' => 79.99, 'grade' => 'B', 'remark' => 'ល្អណាស់'],
            ['name' => 'ល្អ', 'minimum_percentage' => 60, 'maximum_percentage' => 69.99, 'grade' => 'C', 'remark' => 'ល្អ'],
            ['name' => 'ជាប់', 'minimum_percentage' => 50, 'maximum_percentage' => 59.99, 'grade' => 'D', 'remark' => 'ជាប់'],
            ['name' => 'ធ្លាក់', 'minimum_percentage' => 0, 'maximum_percentage' => 49.99, 'grade' => 'F', 'remark' => 'ត្រូវការកែលម្អ'],
        ];

        foreach ($scales as $scale) {
            if (GradingScale::count() >= 5) {
                break;
            }
            if (! GradingScale::where('grade', $scale['grade'])->exists()) {
                GradingScale::create($scale);
            }
        }
    }

    private function ensureExaminations(AcademicYear $academicYear, SchoolClass $schoolClass): void
    {
        for ($number = 1; Examination::count() < 5; $number++) {
            $name = 'ការប្រឡងសាកល្បង លើកទី'.$this->khmerNumber($number);
            Examination::firstOrCreate(
                ['name' => $name, 'academic_year_id' => $academicYear->id, 'school_class_id' => $schoolClass->id],
                [
                    'type' => 'ប្រឡងប្រចាំឆមាស',
                    'exam_date' => Carbon::parse($academicYear->start_date)->addMonths($number)->toDateString(),
                ]
            );
        }

        $scoreExamExists = Examination::where('academic_year_id', $academicYear->id)
            ->where('school_class_id', $schoolClass->id)
            ->exists();
        if (! $scoreExamExists) {
            Examination::create([
                'name' => 'ការប្រឡងសាកល្បងសម្រាប់កត់ត្រាពិន្ទុ',
                'type' => 'ប្រឡងប្រចាំឆមាស',
                'exam_date' => Carbon::parse($academicYear->start_date)->addMonth()->toDateString(),
                'academic_year_id' => $academicYear->id,
                'school_class_id' => $schoolClass->id,
            ]);
        }
    }

    private function ensureExamSubjects(Subject $scoreSubject): void
    {
        foreach (Examination::orderBy('id')->get() as $examination) {
            if (ExamSubject::count() >= 5) {
                break;
            }

            $subject = $examination->school_class_id
                ? Subject::where('school_class_id', $examination->school_class_id)->first()
                : $scoreSubject;
            $subject ??= $scoreSubject;

            ExamSubject::firstOrCreate(
                ['examination_id' => $examination->id, 'subject_id' => $subject->id],
                ['max_marks' => 100]
            );
        }
    }

    private function ensureScores(AcademicYear $academicYear, SchoolClass $schoolClass, Subject $subject): void
    {
        $examination = Examination::where('academic_year_id', $academicYear->id)
            ->where('school_class_id', $schoolClass->id)
            ->orderBy('id')
            ->first();

        if (! $examination) {
            throw new RuntimeException('A sample examination is required before creating sample scores.');
        }

        $examples = [
            ['marks' => 95, 'grade' => 'A'],
            ['marks' => 85, 'grade' => 'A'],
            ['marks' => 75, 'grade' => 'B'],
            ['marks' => 65, 'grade' => 'C'],
            ['marks' => 55, 'grade' => 'D'],
            ['marks' => 45, 'grade' => 'F'],
        ];

        foreach (Student::where('school_class_id', $schoolClass->id)->orderBy('id')->get() as $index => $student) {
            if (StudentScore::count() >= 5) {
                break;
            }

            $example = $examples[$index % count($examples)];
            StudentScore::firstOrCreate(
                [
                    'examination_id' => $examination->id,
                    'subject_id' => $subject->id,
                    'student_id' => $student->id,
                ],
                [
                    'marks' => $example['marks'],
                    'percentage' => $example['marks'],
                    'grade' => $example['grade'],
                ]
            );
        }
    }

    private function khmerNumber(int $number): string
    {
        return strtr((string) $number, [
            '0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤',
            '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩',
        ]);
    }
}
