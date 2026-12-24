<?php

namespace Database\Seeders;

use App\Models\{AcademicYear, FeeCategory, GradingScale, Payment, SchoolClass, Student, StudentFee, Subject, ParentGuardian, Teacher, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD');
        if (!$adminPassword) {
            throw new \RuntimeException('Set SEED_ADMIN_PASSWORD in your environment before running database seeders.');
        }
        User::updateOrCreate(['email'=>'admin@school.test'], [
            'name'=>'System Administrator','password'=>Hash::make($adminPassword),'role'=>'super_admin','is_active'=>true,
        ]);
        $year=AcademicYear::create(['name'=>'2026-2027','start_date'=>'2026-09-01','end_date'=>'2027-06-30','is_current'=>true,'status'=>'active']);
        $teacher=Teacher::create(['teacher_id'=>'TCH-0001','name'=>'Emily Carter','gender'=>'female','phone'=>'555-0101','email'=>'emily@school.test','qualification'=>'M.Ed','specialization'=>'Mathematics','hire_date'=>'2024-01-15','status'=>'active']);
        $class=SchoolClass::create(['name'=>'Grade 10 - A','code'=>'G10A','grade_level'=>'10','academic_year_id'=>$year->id,'class_teacher_id'=>$teacher->id,'room_number'=>'Room 101','capacity'=>40,'status'=>'active']);
        Subject::create(['name'=>'Mathematics','code'=>'MATH10','teacher_id'=>$teacher->id,'school_class_id'=>$class->id,'status'=>'active']);
        Subject::create(['name'=>'English','code'=>'ENG10','school_class_id'=>$class->id,'status'=>'active']);
        $student=Student::create(['student_id'=>'STU-0001','first_name'=>'Noah','last_name'=>'Williams','gender'=>'male','date_of_birth'=>'2011-04-12','place_of_birth'=>'Springfield','phone'=>'555-0201','email'=>'noah@example.test','address'=>'123 School Lane','school_class_id'=>$class->id,'academic_year_id'=>$year->id,'enrollment_date'=>'2026-09-01','status'=>'active']);
        $parent=ParentGuardian::create(['name'=>'Michael Williams','phone'=>'555-0301','email'=>'michael@example.test','occupation'=>'Engineer','address'=>'123 School Lane']);
        $student->parents()->attach($parent->id,['relationship'=>'father','is_primary'=>true]);
        $category=FeeCategory::create(['name'=>'Tuition Fee','amount'=>1200,'frequency'=>'term','description'=>'Annual tuition']);
        $fee=StudentFee::create(['student_id'=>$student->id,'fee_category_id'=>$category->id,'academic_year_id'=>$year->id,'amount'=>1200,'due_date'=>'2026-10-01']);
        Payment::create(['reference'=>'PAY-'.strtoupper(substr(uniqid(),-8)),'student_fee_id'=>$fee->id,'amount'=>500,'payment_method'=>'bank_transfer','status'=>'partial','paid_at'=>now()]);
        foreach([
            ['name'=>'Excellent','minimum_percentage'=>80,'maximum_percentage'=>100,'grade'=>'A','remark'=>'Excellent'],
            ['name'=>'Very Good','minimum_percentage'=>70,'maximum_percentage'=>79.99,'grade'=>'B','remark'=>'Very good'],
            ['name'=>'Good','minimum_percentage'=>60,'maximum_percentage'=>69.99,'grade'=>'C','remark'=>'Good'],
            ['name'=>'Pass','minimum_percentage'=>50,'maximum_percentage'=>59.99,'grade'=>'D','remark'=>'Pass'],
            ['name'=>'Fail','minimum_percentage'=>0,'maximum_percentage'=>49.99,'grade'=>'F','remark'=>'Needs improvement'],
        ] as $scale) {
            GradingScale::updateOrCreate(['name'=>$scale['name']], $scale);
        }
    }
}
