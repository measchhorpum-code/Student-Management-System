<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_cannot_login(): void
    {
        User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@example.test',
            'password' => 'password123',
            'role' => 'staff',
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@example.test',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_staff_cannot_access_user_settings(): void
    {
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.test',
            'password' => 'password123',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->actingAs($staff)->get('/settings/users')->assertForbidden();
    }

    public function test_accountant_can_access_finance_routes(): void
    {
        $accountant = User::create([
            'name' => 'Accountant',
            'email' => 'accountant@example.test',
            'password' => 'password123',
            'role' => 'accountant',
            'is_active' => true,
        ]);

        $this->actingAs($accountant)->get('/finance/payments')->assertOk();
    }
}
