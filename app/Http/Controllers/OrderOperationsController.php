<?php

namespace App\Http\Controllers;

use App\Mail\OrderReceiptMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderOperationsController extends Controller
{
    public function confirmPayment(Order $order): RedirectResponse
    {
        abort_unless($order->order_status === Order::STATUS_PENDING, 422, 'Pembayaran hanya dapat dikonfirmasi untuk pesanan yang masih menunggu.');
        abort_if($order->payment_status === Order::PAYMENT_PAID, 422, 'Pembayaran pesanan ini sudah dikonfirmasi.');

        if ($order->payment_method === Order::PAYMENT_QRIS_APP && ($order->payment_status !== Order::PAYMENT_WAITING_VERIFICATION || ! $order->payment_proof)) {
            abort(422, 'Bukti pembayaran QRIS harus diterima sebelum dikonfirmasi.');
        }

        $order->update(['payment_status' => Order::PAYMENT_PAID]);

        if (! $order->customer_email) {
            return back()->with('success', 'Pembayaran '.$order->queue_number.' dikonfirmasi. Email pelanggan tidak tersedia, sehingga struk tidak dikirim.');
        }

        try {
            Mail::to($order->customer_email)->send(new OrderReceiptMail($order));
            $order->update(['receipt_sent_at' => now()]);

            return back()->with('success', 'Pembayaran '.$order->queue_number.' dikonfirmasi dan struk berhasil dikirim ke email pelanggan.');
        } catch (Throwable $exception) {
            Log::error('Gagal mengirim struk pesanan.', [
                'order_id' => $order->id,
                'queue_number' => $order->queue_number,
                'exception' => $exception->getMessage(),
            ]);

            return back()->with('error', 'Pembayaran dikonfirmasi, tetapi email struk gagal dikirim. Periksa konfigurasi email server.');
        }
    }

    public function updateStatus(Order $order, string $status): RedirectResponse
    {
        $allowedTransitions = [
            Order::STATUS_PENDING => Order::STATUS_COOKING,
            Order::STATUS_COOKING => Order::STATUS_READY,
            Order::STATUS_READY => Order::STATUS_COMPLETED,
        ];

        abort_unless(isset($allowedTransitions[$order->order_status]) && $allowedTransitions[$order->order_status] === $status, 422, 'Perubahan status pesanan tidak valid.');

        if ($status === Order::STATUS_COOKING && $order->payment_status !== Order::PAYMENT_PAID) {
            throw ValidationException::withMessages([
                'payment' => 'Pembayaran harus dikonfirmasi sebelum pesanan mulai dimasak.',
            ]);
        }

        $order->update(['order_status' => $status]);

        return back()->with('success', 'Status pesanan '.$order->queue_number.' diperbarui.');
    }
}
