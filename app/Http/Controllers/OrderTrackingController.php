<?php

namespace App\\Http\\Controllers;

use App\\Models\\Order;
use App\\Support\\QrisHelper;
use Illuminate\\Contracts\\View\\View;
use InvalidArgumentException;

class OrderTrackingController extends Controller
{
    public function show(string $token): View
    {
        $order = Order::query()->where('order_token', $token)->with(['items.variant', 'items.level'])->firstOrFail();
        $qrisPayload = null;
        $qrisError = null;

        if ($order->payment_method === Order::PAYMENT_QRIS_APP && $order->payment_status !== Order::PAYMENT_PAID) {
            $staticPayload = config('siko.qris.static_payload');
            if (! $staticPayload) {
                $qrisError = 'QRIS merchant belum dikonfigurasi. Silakan hubungi kasir.';
            } else {
                try {
                    $qrisPayload = QrisHelper::makeDynamic($staticPayload, (int) $order->total_amount);
                } catch (InvalidArgumentException $exception) {
                    report($exception);
                    $qrisError = 'QRIS tidak dapat dibuat. Silakan hubungi kasir.';
                }
            }
        }

        return view('storefront.track', compact('order', 'qrisPayload', 'qrisError'));
    }
}
