<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\FeeCategory;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Database\Seeders\KhmerDemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_adds_thirty_students_and_is_repeat_safe(): void
    {
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(30, Student::where('student_id', 'like', 'DEMO-2026-%')->count());
        $this->assertSame(30, ParentGuardian::where('email', 'like', 'demo.parent.%@example.test')->count());
        $this->assertSame(30, Attendance::count());
        $this->assertSame(30, StudentFee::count());
        $this->assertSame(30, Payment::count());
        $this->assertSame(3, SchoolClass::where('code', 'like', 'DEMO-%')->count());
        $this->assertSame(1, Teacher::where('teacher_id', 'DEMO-TCH-001')->count());
        $this->assertSame(1, AcademicYear::where('name', '2026-2027')->count());
        $this->assertSame(1, FeeCategory::where('name', 'ថ្លៃសិក្សាគំរូ ២០២៦-២០២៧')->count());
        $student = Student::where('student_id', 'DEMO-2026-0001')->firstOrFail();
        $this->assertSame('ដារ៉ា', $student->first_name);
        $this->assertSame('ភ្នំពេញ', $student->place_of_birth);
        $this->assertSame('អាណាព្យាបាល', $student->parents()->firstOrFail()->pivot->relationship);
        $this->assertSame('គ្រូបង្រៀនសាកល្បង', Teacher::where('teacher_id', 'DEMO-TCH-001')->value('name'));
        $this->assertSame('8', SchoolClass::where('code', 'DEMO-G8A')->value('grade_level'));
    }

    public function test_khmer_localizer_only_renames_the_known_seeded_admin_account(): void
    {
        $admin = User::factory()->create([
            'name' => 'System Administrator',
            'email' => 'admin@school.test',
        ]);
        $otherUser = User::factory()->create();

        $this->seed(KhmerDemoDataSeeder::class);

        $this->assertSame('អ្នកគ្រប់គ្រងប្រព័ន្ធ', $admin->fresh()->name);
        $this->assertSame($otherUser->name, $otherUser->fresh()->name);
    }
}
