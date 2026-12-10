<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaymentProofController extends Controller
{
    public function store(Request $request, string $token): RedirectResponse
    {
        $data = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $data['payment_proof']->store('payment-proofs/'.now()->format('Y/m/d'), 'local');

        try {
            $oldPath = DB::transaction(function () use ($token, $path): ?string {
                $order = Order::query()->where('order_token', $token)->lockForUpdate()->firstOrFail();

                abort_unless($order->payment_method === Order::PAYMENT_QRIS_APP, 404);
                abort_unless(
                    ! in_array($order->order_status, [Order::STATUS_CANCELLED, Order::STATUS_COMPLETED], true),
                    422,
                    'Pesanan sudah tidak dapat menerima bukti pembayaran.'
                );
                abort_unless($order->payment_status !== Order::PAYMENT_PAID, 422, 'Pembayaran sudah dikonfirmasi.');

                $oldPath = $order->payment_proof;
                $order->update([
                    'payment_proof' => $path,
                    'payment_status' => Order::PAYMENT_WAITING_VERIFICATION,
                ]);

                return $oldPath;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        if ($oldPath && $oldPath !== $path) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi kasir.');
    }

    public function show(Request $request, Order $order): StreamedResponse
    {
        $user = $request->user();
        $canViewAsCashier = $user->isKasir()
            && ($order->user_id === $user->id
                || ($order->order_source === Order::SOURCE_WEB && $order->user_id === null));

        abort_unless($user->isAdmin() || $canViewAsCashier, 403);
        abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

        return Storage::disk('local')->response($order->payment_proof);
    }
}
