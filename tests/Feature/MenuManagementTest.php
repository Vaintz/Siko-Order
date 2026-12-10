<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_menu_and_create_variant(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('menu.index'))->assertOk()->assertSee('Manajemen Menu');

        $this->actingAs($admin)->post(route('variants.store'), [
            'name' => 'Mie Goreng',
            'description' => 'Mie goreng khas',
            'base_price' => 10000,
            'is_available' => 1,
        ])->assertRedirect(route('menu.index'));

        $this->assertDatabaseHas('variants', ['name' => 'Mie Goreng', 'base_price' => 10000]);
    }

    public function test_cashier_cannot_access_menu_management_routes(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($cashier)->get(route('menu.index'))->assertForbidden();
        $this->actingAs($cashier)->get(route('variants.create'))->assertForbidden();
        $this->actingAs($cashier)->post(route('levels.store'), [
            'name' => 'Level ilegal',
            'extra_price' => 0,
            'is_available' => 1,
        ])->assertForbidden();
    }

    public function test_admin_can_create_levels_and_toppings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('levels.store'), [
            'name' => 'Level 1 - Setek Seh',
            'extra_price' => 0,
            'is_available' => 1,
        ])->assertRedirect(route('menu.index'));

        $this->actingAs($admin)->post(route('toppings.store'), [
            'name' => 'Telur',
            'extra_price' => 3000,
            'is_available' => 1,
        ])->assertRedirect(route('menu.index'));

        $this->assertDatabaseHas('levels', ['name' => 'Level 1 - Setek Seh', 'extra_price' => 0]);
        $this->assertDatabaseHas('toppings', ['name' => 'Telur', 'extra_price' => 3000]);
    }

    public function test_admin_menu_submenu_index_routes_redirect_to_menu_sections_and_cashier_is_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($admin)->get(route('variants.index'))->assertRedirect(route('menu.index').'#variants');
        $this->actingAs($admin)->get(route('levels.index'))->assertRedirect(route('menu.index').'#levels');
        $this->actingAs($admin)->get(route('toppings.index'))->assertRedirect(route('menu.index').'#toppings');

        $this->actingAs($cashier)->get(route('variants.index'))->assertForbidden();
        $this->actingAs($cashier)->get(route('levels.index'))->assertForbidden();
        $this->actingAs($cashier)->get(route('toppings.index'))->assertForbidden();
    }
}
