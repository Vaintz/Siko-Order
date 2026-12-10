<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_staff_can_log_in_and_open_dashboard(): void
    {
        $user = User::factory()->create(['email' => 'kasir@example.test', 'password' => 'secret-password']);
        $this->post(route('login.store'), ['email' => 'kasir@example.test', 'password' => 'secret-password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk()->assertSee('Antrean Pesanan');
    }

    public function test_inactive_staff_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'nonaktif@example.test',
            'password' => 'secret-password',
            'is_active' => false,
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => 'nonaktif@example.test', 'password' => 'secret-password'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_staff_session_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $this->actingAs($user);

        $user->update(['is_active' => false]);

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate_user(): void
    {
        User::factory()->create(['email' => 'kasir@example.test', 'password' => 'secret-password']);
        $this->from(route('login'))->post(route('login.store'), ['email' => 'kasir@example.test', 'password' => 'wrong-password'])
            ->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_staff_can_log_out(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
