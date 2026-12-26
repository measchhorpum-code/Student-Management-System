<?php

namespace Tests\Feature;

use App\Models\ParentGuardian;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentFileUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_photo_is_stored_and_removed_when_student_is_deleted(): void
    {
        Storage::fake('public');
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('students.store'), [
                'first_name' => 'Photo',
                'last_name' => 'Student',
                'gender' => 'female',
                'enrollment_date' => '2026-09-01',
                'status' => 'active',
                'photo' => UploadedFile::fake()->image('student.jpg'),
            ])
            ->assertRedirect(route('students.index'));

        $student = Student::firstOrFail();
        Storage::disk('public')->assertExists($student->photo);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('storage/'.$student->photo, false);
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('storage/'.$student->photo, false);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect();

        Storage::disk('public')->assertMissing($student->photo);
    }

    public function test_teacher_photo_is_stored_and_visible_on_profile_and_edit_form(): void
    {
        Storage::fake('public');
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('teachers.store'), [
                'teacher_id' => 'T-PHOTO',
                'name' => 'Photo Teacher',
                'status' => 'active',
                'photo' => UploadedFile::fake()->image('teacher.jpg'),
            ])
            ->assertRedirect(route('teachers.index'));

        $teacher = Teacher::firstOrFail();
        Storage::disk('public')->assertExists($teacher->photo);

        $this->get(route('teachers.show', $teacher))
            ->assertOk()
            ->assertSee('storage/'.$teacher->photo, false);
        $this->get(route('teachers.edit', $teacher))
            ->assertOk()
            ->assertSee('storage/'.$teacher->photo, false);
        $this->get(route('teachers.index'))
            ->assertOk()
            ->assertSee('storage/'.$teacher->photo, false);
    }

    public function test_parent_photo_can_be_uploaded_replaced_and_removed(): void
    {
        Storage::fake('public');
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('parents.store'), [
                'name' => 'Photo Parent',
                'photo' => UploadedFile::fake()->image('parent.jpg'),
            ])
            ->assertRedirect(route('parents.index'));

        $parent = ParentGuardian::firstOrFail();
        $oldPhoto = $parent->photo;
        Storage::disk('public')->assertExists($oldPhoto);

        $this->get(route('parents.index'))
            ->assertOk()
            ->assertSee('storage/'.$oldPhoto, false);
        $this->get(route('parents.show', $parent))
            ->assertOk()
            ->assertSee('storage/'.$oldPhoto, false);
        $this->get(route('parents.edit', $parent))
            ->assertOk()
            ->assertSee('storage/'.$oldPhoto, false);

        $this->put(route('parents.update', $parent), [
            'name' => 'Photo Parent',
            'photo' => UploadedFile::fake()->image('replacement.png'),
        ])->assertRedirect(route('parents.index'));

        $newPhoto = $parent->fresh()->photo;
        $this->assertNotSame($oldPhoto, $newPhoto);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($newPhoto);

        $this->delete(route('parents.destroy', $parent))->assertRedirect();
        Storage::disk('public')->assertMissing($newPhoto);
    }
}
