<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
    }

    public function test_login_page_is_public(): void
    {
        $this->get('/login')->assertOk()->assertSee('ចូលគណនីរបស់អ្នក');
    }

    public function test_forgot_password_page_is_public(): void
    {
        $this->get('/forgot-password')->assertOk()->assertSee('ភ្លេចពាក្យសម្ងាត់');
    }

    public function test_private_module_redirects_guests(): void
    {
        $this->get('/academic-years')->assertRedirect('/login');
    }
}
