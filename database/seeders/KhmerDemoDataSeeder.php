<?php

namespace Database\Seeders;

use App\Models\FeeCategory;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhmerDemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (range(1, 30) as $number) {
                $studentCode = sprintf('DEMO-2026-%04d', $number);
                $parentEmail = sprintf('demo.parent.%02d@example.test', $number);
                $student = Student::where('student_id', $studentCode)->first();
                $parent = ParentGuardian::where('email', $parentEmail)->first();

                if ($student) {
                    $student->update([
                        ...KhmerDemoData::student($number),
                        'address' => KhmerDemoData::address($number),
                    ]);
                }

                if ($parent) {
                    $parent->update([
                        'name' => KhmerDemoData::parentName($number),
                        'occupation' => KhmerDemoData::occupation($number),
                        'address' => KhmerDemoData::address($number),
                    ]);
                }

                if ($student && $parent) {
                    $student->parents()->updateExistingPivot($parent->id, [
                        'relationship' => 'អាណាព្យាបាល',
                        'is_primary' => true,
                    ]);
                }
            }

            Teacher::where('teacher_id', 'DEMO-TCH-001')->update([
                'name' => 'គ្រូបង្រៀនសាកល្បង',
                'qualification' => 'បរិញ្ញាបត្រអប់រំ',
                'specialization' => 'ការសិក្សាទូទៅ',
                'address' => 'អាសយដ្ឋានសាកល្បង រាជធានីភ្នំពេញ',
            ]);

            User::where('email', 'admin@school.test')->update([
                'name' => 'អ្នកគ្រប់គ្រងប្រព័ន្ធ',
            ]);

            foreach (KhmerDemoData::classes() as $code => $data) {
                SchoolClass::where('code', $code)->update($data);
            }

            FeeCategory::where('name', 'Demo Tuition 2026-2027')->orWhere('name', KhmerDemoData::feeCategoryName())->update([
                'name' => KhmerDemoData::feeCategoryName(),
                'description' => KhmerDemoData::feeCategoryDescription(),
            ]);

            Payment::where('reference', 'like', 'DEMO-PAY-2026-%')->update([
                'notes' => 'ប្រតិបត្តិការទូទាត់សាកល្បង',
            ]);
        });
    }
}
