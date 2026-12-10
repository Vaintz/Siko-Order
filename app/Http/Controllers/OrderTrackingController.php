<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function lookupForm(): View
    {
        return view('storefront.lookup');
    }

    public function lookup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'queue_number' => ['required', 'string', 'max:20'],
            'customer_wa' => ['required', 'string', 'max:30'],
        ]);

        $order = Order::query()
            ->where('queue_number', strtoupper(trim($data['queue_number'])))
            ->where('customer_wa', trim($data['customer_wa']))
            ->latest('id')
            ->first();

        if (! $order) {
            return back()->withInput()->withErrors([
                'lookup' => 'Pesanan tidak ditemukan. Periksa kembali nomor antrean dan nomor WhatsApp.',
            ]);
        }

        return redirect()->route('orders.track', $order->order_token);
    }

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
