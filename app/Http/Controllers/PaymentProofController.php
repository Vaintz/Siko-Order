<?php

namespace App\\Http\\Controllers;

use App\\Models\\Order;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Support\\Facades\\Storage;
use Illuminate\\View\\View;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\StreamedResponse;

class PaymentProofController extends Controller
{
    public function store(Request $request, string $token): RedirectResponse
    {
        $order = Order::query()->where('order_token', $token)->firstOrFail();
        abort_unless($order->payment_method === Order::PAYMENT_QRIS_APP, 404);
        abort_unless($order->payment_status !== Order::PAYMENT_PAID, 422, 'Pembayaran sudah dikonfirmasi.');

        $data = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($order->payment_proof) {
            Storage::disk('local')->delete($order->payment_proof);
        }

        $path = $data['payment_proof']->store('payment-proofs/'.now()->format('Y/m/d'), 'local');
        $order->update([
            'payment_proof' => $path,
            'payment_status' => Order::PAYMENT_WAITING_VERIFICATION,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi kasir.');
    }

    public function show(Order $order): StreamedResponse
    {
        abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

        return Storage::disk('local')->response($order->payment_proof);
    }
}
