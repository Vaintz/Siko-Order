<?php

namespace Tests\Feature;

use App\Mail\OrderReadyMail;
use App\Mail\OrderReceiptMail;
use App\Models\Level;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_confirms_counter_order_before_cooking_and_confirms_payment_when_ready(): void
    {
        Mail::fake();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_CASH_KASIR,
            'payment_status' => Order::PAYMENT_UNPAID,
            'order_status' => Order::STATUS_PENDING,
            'user_id' => null,
            'order_source' => Order::SOURCE_WEB,
        ]);
        $variant = Variant::factory()->create();
        $level = Level::factory()->create();

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'variant_id' => $variant->id,
            'level_id' => $level->id,
        ]);

        $this->actingAs($cashier)->post(route('orders.confirm-payment', $order), ['counter_payment_method' => Order::PAYMENT_CASH_KASIR])
            ->assertStatus(422);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_PENDING, 'payment_status' => Order::PAYMENT_UNPAID]);

        $this->post(route('orders.status', [$order, Order::STATUS_CONFIRMED]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_CONFIRMED, 'payment_status' => Order::PAYMENT_UNPAID]);

        $this->post(route('orders.status', [$order, Order::STATUS_COOKING]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_COOKING, 'payment_status' => Order::PAYMENT_UNPAID]);

        $this->post(route('orders.status', [$order, Order::STATUS_READY]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_READY, 'payment_status' => Order::PAYMENT_UNPAID]);
        Mail::assertSent(OrderReadyMail::class, fn (OrderReadyMail $mail) => $mail->hasTo($order->customer_email)
            && str_contains($mail->render(), 'BELUM DIBAYAR'));

        $this->post(route('orders.confirm-payment', $order), ['counter_payment_method' => Order::PAYMENT_CASH_KASIR])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertSessionHas('print_kitchen_url', route('orders.print-kitchen', $order));
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_READY, 'payment_status' => Order::PAYMENT_PAID, 'user_id' => $cashier->id]);
        Mail::assertSent(OrderReceiptMail::class, fn (OrderReceiptMail $mail) => $mail->hasTo($order->customer_email)
            && str_contains($mail->render(), 'PEMBAYARAN DI KASIR'));
        $this->assertNotNull($order->fresh()->receipt_sent_at);

        $this->post(route('orders.status', [$order, Order::STATUS_COMPLETED]))->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_COMPLETED]);
    }

    public function test_cashier_can_record_qris_for_an_order_paid_at_the_counter(): void
    {
        Mail::fake();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_CASH_KASIR,
            'payment_status' => Order::PAYMENT_UNPAID,
            'order_status' => Order::STATUS_READY,
            'user_id' => null,
            'order_source' => Order::SOURCE_WEB,
        ]);

        $this->actingAs($cashier)
            ->post(route('orders.confirm-payment', $order), ['counter_payment_method' => Order::PAYMENT_QRIS_KASIR])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_method' => Order::PAYMENT_QRIS_KASIR,
            'payment_status' => Order::PAYMENT_PAID,
        ]);
    }

    public function test_cash_at_counter_order_can_be_prepared_before_payment_and_paid_at_pickup(): void
    {
        Mail::fake();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_CASH_KASIR,
            'payment_status' => Order::PAYMENT_UNPAID,
            'order_status' => Order::STATUS_COOKING,
            'user_id' => null,
            'order_source' => Order::SOURCE_WEB,
        ]);

        $this->actingAs($cashier)
            ->post(route('orders.status', [$order, Order::STATUS_READY]))
            ->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => Order::STATUS_READY,
            'payment_status' => Order::PAYMENT_UNPAID,
        ]);

        $this->post(route('orders.status', [$order, Order::STATUS_COMPLETED]))
            ->assertSessionHasErrors('payment');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_READY]);

        $this->post(route('orders.confirm-payment', $order), [
            'counter_payment_method' => Order::PAYMENT_CASH_KASIR,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => Order::STATUS_READY,
            'payment_status' => Order::PAYMENT_PAID,
        ]);

        $this->post(route('orders.status', [$order, Order::STATUS_COMPLETED]))->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_COMPLETED]);
    }

    public function test_payment_confirmation_cannot_be_processed_twice(): void
    {
        Mail::fake();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_CASH_KASIR,
            'payment_status' => Order::PAYMENT_UNPAID,
            'order_status' => Order::STATUS_READY,
            'user_id' => null,
            'order_source' => Order::SOURCE_WEB,
        ]);

        $this->actingAs($cashier)
            ->post(route('orders.confirm-payment', $order), ['counter_payment_method' => Order::PAYMENT_CASH_KASIR])
            ->assertRedirect();

        $this->post(route('orders.confirm-payment', $order))
            ->assertStatus(422);

        Mail::assertSent(OrderReceiptMail::class, 1);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => Order::PAYMENT_PAID,
        ]);
    }

    public function test_order_cannot_start_cooking_before_payment_is_confirmed(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $order = Order::factory()->create(['payment_status' => Order::PAYMENT_UNPAID, 'user_id' => $cashier->id]);

        $this->actingAs($cashier)->post(route('orders.status', [$order, Order::STATUS_COOKING]))
            ->assertSessionHasErrors('payment');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_PENDING]);
    }

    public function test_guest_cannot_access_order_operations(): void
    {
        $order = Order::factory()->create();

        $this->post(route('orders.confirm-payment', $order))->assertRedirect(route('login'));
        $this->post(route('orders.status', [$order, Order::STATUS_COOKING]))->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_today_orders_and_poll_endpoint_is_available(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $order = Order::factory()->create(['queue_date' => today(), 'queue_number' => 'MS-001', 'user_id' => null, 'order_source' => Order::SOURCE_WEB]);

        $this->actingAs($cashier)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Antrean Pesanan')
            ->assertSee('MS-001');

        $this->getJson(route('dashboard.poll'))
            ->assertOk()
            ->assertJsonPath('latest_order_id', $order->id);
    }

    public function test_cashier_dashboard_only_shows_owned_orders_and_unassigned_web_orders(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $otherCashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $ownOrder = Order::factory()->create(['user_id' => $cashier->id, 'queue_number' => 'MS-101']);
        $unassignedWebOrder = Order::factory()->create(['user_id' => null, 'order_source' => Order::SOURCE_WEB, 'queue_number' => 'MS-102']);
        Order::factory()->create(['user_id' => $otherCashier->id, 'queue_number' => 'MS-103']);

        $this->actingAs($cashier)->get(route('dashboard'))
            ->assertOk()->assertSee('MS-101')->assertSee('MS-102')->assertDontSee('MS-103');
        $this->getJson(route('dashboard.poll'))->assertOk()
            ->assertJsonPath('latest_order_id', max($ownOrder->id, $unassignedWebOrder->id));
    }

    public function test_cashier_cannot_update_an_order_assigned_to_another_cashier(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $otherCashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $order = Order::factory()->create(['user_id' => $otherCashier->id]);

        $this->actingAs($cashier)->post(route('orders.status', [$order, Order::STATUS_COOKING]))
            ->assertForbidden();
    }

    public function test_order_history_is_limited_to_the_logged_in_cashier(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $otherCashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        Order::factory()->create(['user_id' => $cashier->id, 'queue_number' => 'MS-201']);
        Order::factory()->create(['user_id' => $otherCashier->id, 'queue_number' => 'MS-202']);

        $this->actingAs($cashier)->get(route('orders.index'))
            ->assertOk()->assertSee('MS-201')->assertDontSee('MS-202');
    }

    public function test_sidebar_shows_grouped_menus_for_admin_and_simplified_menus_for_cashier(): void
    {
        $admin = User::factory()->admin()->create();
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Operasional')
            ->assertSee('Kelola Menu')
            ->assertSee('Laporan');

        $this->actingAs($cashier)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('POS Kasir')
            ->assertSee('Daftar Pesanan')
            ->assertSee('Profil / Ganti Password')
            ->assertDontSee('Kelola Menu')
            ->assertDontSee('Laporan Penjualan');
    }
}
