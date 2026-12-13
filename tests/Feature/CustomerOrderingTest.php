<?php

namespace Tests\Feature;

use App\Models\Level;
use App\Models\Order;
use App\Models\Topping;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_menu_without_logging_in(): void
    {
        Variant::factory()->create(['name' => 'Mie Goreng', 'base_price' => 10000, 'is_available' => true]);
        Level::factory()->create(['name' => 'Level 1', 'is_available' => true]);

        $this->get(route('storefront.index'))->assertOk()->assertSee('Mie Goreng')->assertSee('Level 1');
        $this->assertGuest();
    }

    public function test_checkout_shows_only_online_qris_or_pay_at_counter(): void
    {
        $variant = Variant::factory()->create(['is_available' => true]);
        $level = Level::factory()->create(['is_available' => true]);

        $this->post(route('cart.store'), [
            'variant_id' => $variant->id,
            'level_id' => $level->id,
            'qty' => 1,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('QRIS Online')
            ->assertSee('Bayar di Kasir')
            ->assertSee('Bisa tunai atau QRIS')
            ->assertDontSee('Bayar di kasir — Tunai')
            ->assertDontSee('Bayar di kasir — QRIS');
    }

    public function test_customer_can_add_items_and_checkout_with_server_calculated_total(): void
    {
        $variant = Variant::factory()->create(['base_price' => 10000, 'is_available' => true]);
        $level = Level::factory()->create(['extra_price' => 2000, 'is_available' => true]);
        $topping = Topping::factory()->create(['extra_price' => 3000, 'is_available' => true]);

        $this->post(route('cart.store'), [
            'variant_id' => $variant->id,
            'level_id' => $level->id,
            'topping_ids' => [$topping->id],
            'qty' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan',
            'customer_wa' => '081234567890',
            'customer_email' => 'pelanggan@example.test',
            'payment_method' => Order::PAYMENT_CASH_KASIR,
        ])->assertRedirect();

        $order = Order::query()->with('items')->firstOrFail();
        $this->assertSame(30000, $order->total_amount);
        $this->assertSame('MS-001', $order->queue_number);
        $this->assertSame(1, $order->items->count());
        $this->assertSame(15000, $order->items->first()->unit_price);
        $this->assertSame(Order::STATUS_PENDING, $order->order_status);
        $this->assertSame(Order::PAYMENT_UNPAID, $order->payment_status);
        $this->get(route('orders.track', $order->order_token))
            ->assertOk()
            ->assertSee('Pesanan menunggu konfirmasi kasir')
            ->assertSee('Pembayaran dilakukan saat mengambil pesanan.');
        $this->assertGuest();
    }

    public function test_customer_can_find_tracking_page_using_queue_number_and_whatsapp(): void
    {
        $order = Order::factory()->create(['queue_number' => 'MS-024', 'customer_wa' => '081234567890']);

        $this->get(route('orders.lookup'))->assertOk()->assertSee('Lacak Pesanan');
        $this->post(route('orders.lookup.submit'), [
            'queue_number' => 'ms-024',
            'customer_wa' => '081234567890',
        ])->assertRedirect(route('orders.track', $order->order_token));
    }

    public function test_tracking_lookup_rejects_wrong_whatsapp_number(): void
    {
        Order::factory()->create(['queue_number' => 'MS-025', 'customer_wa' => '081234567890']);

        $this->from(route('orders.lookup'))->post(route('orders.lookup.submit'), [
            'queue_number' => 'MS-025',
            'customer_wa' => '089999999999',
        ])->assertRedirect(route('orders.lookup'))->assertSessionHasErrors('lookup');
    }

    public function test_customer_cannot_add_unavailable_menu_item(): void
    {
        $variant = Variant::factory()->create(['is_available' => false]);
        $level = Level::factory()->create(['is_available' => true]);

        $this->post(route('cart.store'), [
            'variant_id' => $variant->id,
            'level_id' => $level->id,
            'qty' => 1,
        ])->assertStatus(422);
    }

    public function test_tracking_page_uses_unpredictable_order_token(): void
    {
        $order = Order::factory()->create();

        $this->get(route('orders.track', $order->order_token))->assertOk()->assertSee($order->queue_number);
        $this->get(route('orders.track', 'invalid-token'))->assertNotFound();
    }
}
