<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;

class OrderTrackingController extends Controller
{
    public function show(string $token): View
    {
        $order = Order::query()->where('order_token', $token)->with(['items.variant', 'items.level'])->firstOrFail();
        $qrisPayload = $order->payment_method === Order::PAYMENT_QRIS_APP
            && $order->payment_status !== Order::PAYMENT_PAID
            ? $order->midtrans_qr_string
            : null;
        $qrisError = null;

        if ($order->payment_method === Order::PAYMENT_QRIS_APP
            && $order->payment_status !== Order::PAYMENT_PAID
            && blank($qrisPayload)) {
            $qrisError = session('payment_error', 'QRIS belum tersedia. Silakan hubungi kasir.');
        }

        return view('storefront.track', compact('order', 'qrisPayload', 'qrisError'));
    }
}
