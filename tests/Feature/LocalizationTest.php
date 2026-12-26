<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_use_khmer_by_default(): void
    {
        config(['app.locale' => 'km']);

        $this->get('/login')
            ->assertOk()
            ->assertSee('lang="km"', false)
            ->assertSee('ចូលគណនី');

        $this->from('/login')
            ->post('/login', ['email' => '', 'password' => ''])
            ->assertSessionHasErrors(['email' => 'ត្រូវបញ្ចូល អ៊ីមែល។']);
    }

    public function test_language_choice_is_remembered_across_requests(): void
    {
        $response = $this->from('/login')->post('/language', ['locale' => 'en']);

        $response->assertRedirect('/login')
            ->assertSessionHas('locale', 'en')
            ->assertCookie('locale', 'en');

        $this->get('/login')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('Sign In');

        $this->from('/login')
            ->post('/login', ['email' => '', 'password' => ''])
            ->assertSessionHasErrors(['email' => 'The email field is required.']);
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->from('/login')
            ->post('/language', ['locale' => 'fr'])
            ->assertSessionHasErrors('locale');
    }

    public function test_password_broker_statuses_are_translated(): void
    {
        app()->setLocale('km');
        $this->assertSame('យើងបានផ្ញើតំណកំណត់ពាក្យសម្ងាត់ឡើងវិញទៅអ៊ីមែលរបស់អ្នកហើយ។', __('passwords.sent'));

        app()->setLocale('en');
        $this->assertSame('We have emailed your password reset link.', __('passwords.sent'));
    }

    public function test_student_reports_follow_the_selected_locale(): void
    {
        $admin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'school_admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->withSession(['locale' => 'km'])
            ->get('/reports/students/print')
            ->assertOk()
            ->assertSee('lang="km"', false)
            ->assertSee('របាយការណ៍សិស្ស')
            ->assertSee('Noto+Sans+Khmer');

        $csv = $this->get('/reports/students/csv')
            ->assertOk()
            ->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('លេខសម្គាល់សិស្ស', $csv);

        $englishCsv = $this->withSession(['locale' => 'en'])
            ->get('/reports/students/csv')
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('Student ID', $englishCsv);
    }
}
