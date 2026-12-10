<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_staff_management_and_create_cashier(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get(route('staff.index'))
            ->assertOk()
            ->assertSee('Manajemen Akun Kasir');

        $this->actingAs($admin)->post(route('staff.store'), [
            'name' => 'Kasir Baru',
            'email' => 'kasir.baru@example.test',
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
        ])->assertRedirect(route('staff.index'));

        $cashier = User::query()->where('email', 'kasir.baru@example.test')->firstOrFail();

        $this->assertSame(User::ROLE_KASIR, $cashier->role);
        $this->assertTrue($cashier->isActive());
        $this->assertTrue(Hash::check('password-rahasia', $cashier->password));
    }

    public function test_admin_can_update_cashier_and_deactivate_account(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($admin)->patch(route('staff.update', $cashier), [
            'is_active' => '0',
        ])->assertRedirect(route('staff.index'));

        $this->assertDatabaseHas('users', [
            'id' => $cashier->id,
            'is_active' => false,
        ]);
    }

    public function test_cashier_cannot_access_staff_management(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($cashier)->get(route('staff.index'))->assertForbidden();
        $this->actingAs($cashier)->post(route('staff.store'), [
            'name' => 'Tidak Sah',
            'email' => 'invalid@example.test',
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
        ])->assertForbidden();
    }

    public function test_admin_cannot_edit_another_admin_through_cashier_route(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $anotherAdmin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->patch(route('staff.update', $anotherAdmin), [
            'is_active' => '0',
        ])->assertNotFound();
    }
    public function test_admin_can_reset_cashier_password_with_one_time_temporary_password(): void
    {
        $admin = User::factory()->admin()->create();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($admin)->post(route('staff.reset-password', $cashier))
            ->assertRedirect(route('staff.index'))
            ->assertSessionHas('temporary_password');

        $temporaryPassword = session('temporary_password.password');
        $this->assertNotEmpty($temporaryPassword);
        $this->assertTrue(Hash::check($temporaryPassword, $cashier->fresh()->password));
    }

    public function test_cashier_can_change_own_password_from_profile(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR, 'password' => 'password-lama']);

        $this->actingAs($cashier)->get(route('profile.edit'))->assertOk();
        $this->put(route('profile.password'), [
            'current_password' => 'password-lama',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('password-baru-123', $cashier->fresh()->password));
    }
}
