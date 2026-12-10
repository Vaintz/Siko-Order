<?php

namespace Tests\Feature;

use App\Mail\OrderReceiptMail;
use App\Models\Level;
use App\Models\Order;
use App\Models\Topping;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PosOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_create_a_walk_in_order_in_the_shared_queue(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $variant = Variant::factory()->create(['base_price' => 10000, 'is_available' => true]);
        $level = Level::factory()->create(['extra_price' => 2000, 'is_available' => true]);
        $topping = Topping::factory()->create(['extra_price' => 3000, 'is_available' => true]);
        Order::factory()->create(['queue_date' => today(), 'queue_number' => 'MS-001']);

        $response = $this->actingAs($cashier)->post(route('pos.store'), [
            'customer_name' => 'Pelanggan Langsung',
            'payment_method' => Order::PAYMENT_CASH_KASIR,
            'items' => [[
                'variant_id' => $variant->id,
                'level_id' => $level->id,
                'topping_ids' => [$topping->id],
                'qty' => 2,
                'notes' => 'Tidak pedas',
            ]],
        ]);

        $response->assertRedirect(route('orders.print-combined', Order::query()->where('order_source', Order::SOURCE_KASIR)->latest('id')->firstOrFail()))->assertSessionHasNoErrors();
        $order = Order::query()->where('order_source', Order::SOURCE_KASIR)->with('items')->firstOrFail();
        $this->assertSame('MS-002', $order->queue_number);
        $this->assertSame(30000, $order->total_amount);
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertSame($cashier->id, $order->user_id);
        $this->assertSame('Tidak pedas', $order->items->first()->notes);
    }

    public function test_cashier_can_create_multiple_items_with_qris_payment(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $variant = Variant::factory()->create(['base_price' => 12000, 'is_available' => true]);
        $level = Level::factory()->create(['extra_price' => 0, 'is_available' => true]);

        $this->actingAs($cashier)->post(route('pos.store'), [
            'customer_name' => 'Pelanggan',
            'payment_method' => Order::PAYMENT_QRIS_KASIR,
            'items' => [
                ['variant_id' => $variant->id, 'level_id' => $level->id, 'qty' => 1],
                ['variant_id' => $variant->id, 'level_id' => $level->id, 'qty' => 2],
            ],
        ])->assertRedirect(route('orders.print-combined', Order::query()->where('order_source', Order::SOURCE_KASIR)->latest('id')->firstOrFail()));

        $order = Order::query()->where('order_source', Order::SOURCE_KASIR)->withCount('items')->firstOrFail();
        $this->assertSame(2, $order->items_count);
        $this->assertSame(36000, $order->total_amount);
        $this->assertSame(Order::PAYMENT_QRIS_KASIR, $order->payment_method);
    }

    public function test_pos_sends_receipt_when_customer_email_is_provided(): void
    {
        Mail::fake();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $variant = Variant::factory()->create(['is_available' => true]);
        $level = Level::factory()->create(['is_available' => true]);

        $this->actingAs($cashier)->post(route('pos.store'), [
            'customer_name' => 'Pelanggan POS',
            'customer_email' => 'pelanggan@example.com',
            'payment_method' => Order::PAYMENT_CASH_KASIR,
            'items' => [[
                'variant_id' => $variant->id,
                'level_id' => $level->id,
                'qty' => 1,
            ]],
        ])->assertRedirect(route('orders.print-combined', Order::query()->where('order_source', Order::SOURCE_KASIR)->latest('id')->firstOrFail()));

        $order = Order::query()->where('customer_email', 'pelanggan@example.com')->firstOrFail();
        Mail::assertSent(OrderReceiptMail::class, fn (OrderReceiptMail $mail) => $mail->hasTo('pelanggan@example.com'));
        $this->assertNotNull($order->receipt_sent_at);
    }

    public function test_guest_cannot_access_pos(): void
    {
        $this->get(route('pos.create'))->assertRedirect(route('login'));
        $this->post(route('pos.store'), [])->assertRedirect(route('login'));
    }

    public function test_pos_rejects_unavailable_menu_items(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $variant = Variant::factory()->create(['is_available' => false]);
        $level = Level::factory()->create(['is_available' => true]);

        $this->actingAs($cashier)->post(route('pos.store'), [
            'customer_name' => 'Pelanggan',
            'payment_method' => Order::PAYMENT_CASH_KASIR,
            'items' => [['variant_id' => $variant->id, 'level_id' => $level->id, 'qty' => 1]],
        ])->assertSessionHasErrors('items.0.variant_id');
    }
}
