<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentProofTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_upload_payment_proof_for_active_qris_order(): void
    {
        Storage::fake('local');
        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_QRIS_APP,
            'payment_status' => Order::PAYMENT_UNPAID,
            'order_status' => Order::STATUS_PENDING,
        ]);

        $this->from(route('orders.track', $order->order_token))
            ->post(route('orders.payment-proof.store', $order->order_token), [
                'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ])
            ->assertRedirect(route('orders.track', $order->order_token));

        $order->refresh();

        $this->assertSame(Order::PAYMENT_WAITING_VERIFICATION, $order->payment_status);
        $this->assertNotNull($order->payment_proof);
        Storage::disk('local')->assertExists($order->payment_proof);
    }

    public function test_customer_cannot_upload_proof_for_cancelled_or_completed_order(): void
    {
        Storage::fake('local');

        foreach ([Order::STATUS_CANCELLED, Order::STATUS_COMPLETED] as $status) {
            $order = Order::factory()->create([
                'payment_method' => Order::PAYMENT_QRIS_APP,
                'payment_status' => Order::PAYMENT_UNPAID,
                'order_status' => $status,
            ]);

            $this->post(route('orders.payment-proof.store', $order->order_token), [
                'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ])->assertUnprocessable();

            $this->assertNull($order->fresh()->payment_proof);
            $this->assertSame(Order::PAYMENT_UNPAID, $order->fresh()->payment_status);
        }

        $this->assertCount(0, Storage::disk('local')->allFiles('payment-proofs'));
    }

    public function test_only_admin_or_cashier_can_view_payment_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payment-proofs/proof.jpg', 'proof');
        $order = Order::factory()->create([
            'user_id' => null,
            'order_source' => Order::SOURCE_WEB,
            'payment_proof' => 'payment-proofs/proof.jpg',
        ]);

        $this->get(route('orders.payment-proof.show', $order))->assertRedirect(route('login'));

        $customerLikeUser = User::factory()->create(['role' => 'guest']);
        $this->actingAs($customerLikeUser)
            ->get(route('orders.payment-proof.show', $order))
            ->assertForbidden();

        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $this->actingAs($cashier)
            ->get(route('orders.payment-proof.show', $order))
            ->assertOk();

        $otherCashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $assignedOrder = Order::factory()->create([
            'user_id' => $otherCashier->id,
            'order_source' => Order::SOURCE_WEB,
            'payment_proof' => 'payment-proofs/proof.jpg',
        ]);
        $this->actingAs($cashier)
            ->get(route('orders.payment-proof.show', $assignedOrder))
            ->assertForbidden();
    }
}
