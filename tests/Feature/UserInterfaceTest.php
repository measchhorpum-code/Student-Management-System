<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserInterfaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_pagination_uses_bootstrap_markup(): void
    {
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);

        foreach (range(1, 13) as $number) {
            Student::create([
                'student_id' => 'STU-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT),
                'first_name' => 'Student',
                'last_name' => (string) $number,
                'gender' => 'female',
                'enrollment_date' => '2026-09-01',
                'status' => 'active',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('page-item', false)
            ->assertDontSee('w-5 h-5', false);
    }

    public function test_school_admin_can_edit_user_accounts_from_the_user_list(): void
    {
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);
        $user = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.test',
            'password' => 'password123',
            'role' => 'staff',
            'is_active' => true,
        ]);
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super-admin@example.test',
            'password' => 'password123',
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $originalPassword = $user->password;

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee(route('users.update', $user), false)
            ->assertDontSee(route('users.update', $admin), false)
            ->assertDontSee(route('users.update', $superAdmin), false);

        $this->put(route('users.update', $user), [
            'name' => 'Updated Staff',
            'email' => 'updated-staff@example.test',
            'phone' => '012345678',
            'role' => 'accountant',
            'password' => '',
            'is_active' => false,
        ])->assertRedirect()
            ->assertSessionHas('success', __('User account updated successfully.'));

        $this->assertSame('Updated Staff', $user->fresh()->name);
        $this->assertSame('updated-staff@example.test', $user->fresh()->email);
        $this->assertSame('012345678', $user->fresh()->phone);
        $this->assertSame('accountant', $user->fresh()->role);
        $this->assertFalse($user->fresh()->is_active);
        $this->assertSame($originalPassword, $user->fresh()->password);
    }
}
