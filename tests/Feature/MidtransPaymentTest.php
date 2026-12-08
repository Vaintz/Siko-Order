<?php

namespace Tests\Feature;

use App\Mail\OrderReceiptMail;
use App\Models\Level;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Variant;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_midtrans_settlement_notification_marks_order_paid_and_sends_receipt(): void
    {
        Mail::fake();
        config([
            'services.midtrans.signature_secret' => 'sandbox-signature-secret',
            'services.midtrans.server_key' => 'sandbox-server-key',
            'services.midtrans.base_url' => 'https://api.sandbox.midtrans.com',
        ]);

        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_QRIS_APP,
            'payment_status' => Order::PAYMENT_UNPAID,
            'total_amount' => 25000,
            'midtrans_order_id' => 'SIKO-123-testabcd',
        ]);

        Http::fake([
            'api.sandbox.midtrans.com/v2/SIKO-123-testabcd/status' => Http::response([
                'order_id' => 'SIKO-123-testabcd',
                'payment_type' => 'qris',
                'currency' => 'IDR',
                'gross_amount' => '25000.00',
                'transaction_status' => 'settlement',
                'status_code' => '200',
                'fraud_status' => 'accept',
                'transaction_id' => 'midtrans-transaction-123',
            ]),
        ]);

        $notification = [
            'order_id' => 'SIKO-123-testabcd',
            'status_code' => '200',
            'gross_amount' => '25000.00',
            'transaction_status' => 'settlement',
        ];
        $notification['signature_key'] = hash('sha512', 'SIKO-123-testabcd20025000.00sandbox-signature-secret');

        $this->postJson(route('payments.midtrans.notification'), $notification)
            ->assertOk();

        $order->refresh();
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertSame('midtrans-transaction-123', $order->midtrans_transaction_id);
        $this->assertNotNull($order->receipt_sent_at);
        Mail::assertSent(OrderReceiptMail::class, 1);
    }

    public function test_qris_charge_creates_a_dynamic_qr_and_saves_midtrans_references(): void
    {
        config([
            'services.midtrans.server_key' => 'sandbox-server-key',
            'services.midtrans.base_url' => 'https://api.sandbox.midtrans.com',
        ]);

        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_QRIS_APP,
            'total_amount' => 22000,
        ]);
        $variant = Variant::factory()->create(['name' => 'Mie Goreng']);
        $level = Level::factory()->create(['name' => 'Level 1']);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'variant_id' => $variant->id,
            'level_id' => $level->id,
            'qty' => 2,
            'unit_price' => 11000,
            'subtotal' => 22000,
        ]);

        Http::fake([
            'api.sandbox.midtrans.com/v2/charge' => Http::response([
                'transaction_status' => 'pending',
                'transaction_id' => 'midtrans-charge-123',
                'qr_string' => '000201010212-test-qr-string',
                'actions' => [['name' => 'generate-qr-code', 'url' => 'https://api.sandbox.midtrans.com/v2/qris/test/qr-code']],
            ], 201),
        ]);

        app(MidtransService::class)->createQris($order);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'midtrans_transaction_id' => 'midtrans-charge-123',
            'midtrans_qr_string' => '000201010212-test-qr-string',
            'midtrans_qr_url' => 'https://api.sandbox.midtrans.com/v2/qris/test/qr-code',
        ]);

        Http::assertSent(fn ($request) => $request->url() === 'https://api.sandbox.midtrans.com/v2/charge'
            && $request['payment_type'] === 'qris'
            && $request['transaction_details']['gross_amount'] === 22000
            && $request['qris']['acquirer'] === 'gopay');
    }

    public function test_invalid_midtrans_signature_is_rejected(): void
    {
        config(['services.midtrans.signature_secret' => 'sandbox-signature-secret']);

        $this->postJson(route('payments.midtrans.notification'), [
            'order_id' => 'SIKO-123-invalid',
            'status_code' => '200',
            'gross_amount' => '25000.00',
            'signature_key' => str_repeat('a', 128),
        ])->assertUnauthorized();

        Http::assertNothingSent();
    }

    public function test_repeated_settlement_notification_does_not_send_duplicate_receipt(): void
    {
        Mail::fake();
        config([
            'services.midtrans.signature_secret' => 'sandbox-signature-secret',
            'services.midtrans.server_key' => 'sandbox-server-key',
            'services.midtrans.base_url' => 'https://api.sandbox.midtrans.com',
        ]);

        $order = Order::factory()->create([
            'payment_method' => Order::PAYMENT_QRIS_APP,
            'total_amount' => 25000,
            'midtrans_order_id' => 'SIKO-124-testabcd',
        ]);

        Http::fake([
            'api.sandbox.midtrans.com/v2/SIKO-124-testabcd/status' => Http::response([
                'order_id' => 'SIKO-124-testabcd',
                'payment_type' => 'qris',
                'currency' => 'IDR',
                'gross_amount' => '25000.00',
                'transaction_status' => 'settlement',
                'status_code' => '200',
                'fraud_status' => 'accept',
                'transaction_id' => 'midtrans-transaction-124',
            ]),
        ]);

        $notification = [
            'order_id' => 'SIKO-124-testabcd',
            'status_code' => '200',
            'gross_amount' => '25000.00',
            'transaction_status' => 'settlement',
        ];
        $notification['signature_key'] = hash('sha512', 'SIKO-124-testabcd20025000.00sandbox-signature-secret');

        $this->postJson(route('payments.midtrans.notification'), $notification)->assertOk();
        $this->postJson(route('payments.midtrans.notification'), $notification)->assertOk();

        $this->assertSame(Order::PAYMENT_PAID, $order->fresh()->payment_status);
        Mail::assertSent(OrderReceiptMail::class, 1);
    }
}
