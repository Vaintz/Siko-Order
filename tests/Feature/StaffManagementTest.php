<?php

namespace Tests\\Feature;

use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Facades\\Hash;
use Tests\\TestCase;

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
            'name' => 'Kasir Diperbarui',
            'email' => 'kasir.updated@example.test',
            'is_active' => '0',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('staff.index'));

        $this->assertDatabaseHas('users', [
            'id' => $cashier->id,
            'name' => 'Kasir Diperbarui',
            'email' => 'kasir.updated@example.test',
            'role' => User::ROLE_KASIR,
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
            'name' => 'Diubah',
            'email' => 'changed@example.test',
            'is_active' => '0',
            'password' => '',
            'password_confirmation' => '',
        ])->assertNotFound();
    }
}
