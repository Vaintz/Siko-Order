<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function createQris(Order $order): array
    {
        $serverKey = config('services.midtrans.server_key');

        if (blank($serverKey)) {
            throw new RuntimeException('Midtrans Server Key belum dikonfigurasi.');
        }

        $midtransOrderId = 'SIKO-'.$order->id.'-'.Str::lower(Str::random(8));
        $items = $order->items()->with(['variant', 'level'])->get()->map(function ($item): array {
            $lines = [[
                'id' => 'item-'.$item->id,
                'price' => (int) $item->unit_price,
                'quantity' => (int) $item->qty,
                'name' => Str::limit($item->variant->name.' - '.$item->level->name, 50, ''),
            ]];

            return $lines;
        })->flatten(1)->values()->all();

        $response = Http::baseUrl(config('services.midtrans.base_url'))
            ->withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(20)
            ->post('/v2/charge', [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) $order->total_amount,
                ],
                'item_details' => $items,
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'email' => $order->customer_email,
                    'phone' => $order->customer_wa,
                ],
                'qris' => ['acquirer' => config('services.midtrans.qris_acquirer', 'gopay')],
            ]);

        if (! $response->successful()) {
            report(new RuntimeException('Midtrans QRIS charge gagal: '.$response->body()));
            throw new RuntimeException('QRIS belum dapat dibuat. Silakan coba lagi atau hubungi kasir.');
        }

        $payload = $response->json();
        $qrString = $payload['qr_string'] ?? null;
        $qrAction = collect($payload['actions'] ?? [])->firstWhere('name', 'generate-qr-code');
        $qrImageUrl = $qrAction['url'] ?? null;

        if (($payload['transaction_status'] ?? null) !== 'pending' || blank($payload['transaction_id'] ?? null) || blank($qrString) || blank($qrImageUrl)) {
            report(new RuntimeException('Respons QRIS Midtrans tidak lengkap: '.json_encode($payload)));
            throw new RuntimeException('Midtrans tidak mengembalikan QRIS yang valid. Silakan coba lagi.');
        }

        $order->update([
            'midtrans_order_id' => $midtransOrderId,
            'midtrans_transaction_id' => $payload['transaction_id'],
            'midtrans_qr_string' => $qrString,
            'midtrans_qr_url' => $qrImageUrl,
            'midtrans_expires_at' => isset($payload['expiry_time']) ? \Illuminate\Support\Carbon::parse($payload['expiry_time']) : null,
        ]);

        return $payload;
    }

    public function verifyNotification(array $notification): bool
    {
        $secret = config('services.midtrans.signature_secret');

        if (blank($secret)) {
            return false;
        }

        $expected = hash('sha512',
            ($notification['order_id'] ?? '').
            ($notification['status_code'] ?? '').
            ($notification['gross_amount'] ?? '').
            $secret
        );

        return isset($notification['signature_key'])
            && hash_equals($expected, (string) $notification['signature_key']);
    }

    public function getTransactionStatus(string $orderId): array
    {
        $serverKey = config('services.midtrans.server_key');

        return Http::baseUrl(config('services.midtrans.base_url'))
            ->withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->get('/v2/'.rawurlencode($orderId).'/status')
            ->throw()
            ->json();
    }
}
