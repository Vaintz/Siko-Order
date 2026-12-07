<?php

namespace Tests\Feature;

use App\Models\Level;
use App\Models\Topping;
use App\Models\User;
use App\Models\Variant;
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

    public function test_cashier_can_view_menu_but_cannot_manage_it(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($cashier)->get(route('menu.index'))->assertOk();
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
}
