<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesAndDemoLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        foreach (['/', '/login', '/register', '/tentang'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/admin/login')->assertRedirect('/login');
        $this->get('/user/login')->assertRedirect('/login');
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        User::factory()->create([
            'email' => 'admin@gmail.com',
            'password' => 'demo-password',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'demo-password',
        ])
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHas('status', 'Berhasil login.');

        $this->assertAuthenticatedAs(User::query()->where('email', 'admin@gmail.com')->first());
    }

    public function test_user_login_redirects_to_user_dashboard(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'demo-password',
        ]);

        $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'demo-password',
        ])
            ->assertRedirect('/user/dashboard')
            ->assertSessionHas('status', 'Berhasil login.');

        $this->assertAuthenticatedAs(User::query()->where('email', 'user@example.com')->first());
    }

    public function test_registration_redirects_to_user_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'Rina',
            'email' => 'rina@example.com',
            'password' => 'demo-password',
            'password_confirmation' => 'demo-password',
            'role' => 'admin',
        ])
            ->assertRedirect('/user/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'rina@example.com',
            'role' => 'user',
        ]);
        $this->assertAuthenticatedAs(User::query()->where('email', 'rina@example.com')->first());
    }

    public function test_guest_cannot_open_a_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_admin_can_use_single_login_route(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'demo-password',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'demo-password',
        ])
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHas('status', 'Berhasil login.');

        $this->assertAuthenticatedAs(User::query()->where('email', 'admin@example.com')->first());
    }

    public function test_user_cannot_open_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Akun terdaftar');
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
