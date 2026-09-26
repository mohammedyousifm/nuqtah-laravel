<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        foreach (['/admin', '/admin/services', '/admin/settings', '/admin/media'] as $path) {
            $this->get($path)->assertRedirect('/admin/login');
        }
    }

    public function test_admins_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'boss@example.com', 'password' => 'secret-pass-123', 'role' => 'admin']);

        $this->post('/admin/login', ['email' => 'boss@example.com', 'password' => 'secret-pass-123'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_wrong_credentials_and_inactive_accounts_cannot_log_in(): void
    {
        User::factory()->create(['email' => 'off@example.com', 'password' => 'secret-pass-123', 'role' => 'admin', 'is_active' => false]);

        $this->post('/admin/login', ['email' => 'off@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'off@example.com', 'password' => 'secret-pass-123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/admin/login', ['email' => 'x@example.com', 'password' => 'wrong']);
        }
        $this->post('/admin/login', ['email' => 'x@example.com', 'password' => 'wrong'])->assertStatus(429);
    }

    public function test_editors_manage_content_but_not_settings_or_users(): void
    {
        $this->actingAs($this->editor());

        $this->get('/admin')->assertOk();
        $this->get('/admin/services')->assertOk();
        $this->get('/admin/messages')->assertOk();
        $this->get('/admin/settings')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_a_deactivated_user_is_signed_out(): void
    {
        $user = $this->editor();
        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_dashboard_pages_are_not_indexed(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertSee('noindex, nofollow');
        $this->get('/robots.txt')->assertOk();
    }
}
