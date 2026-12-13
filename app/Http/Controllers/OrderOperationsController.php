<?php

namespace App\Http\Controllers;

use App\Mail\OrderReadyMail;
use App\Mail\OrderReceiptMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderOperationsController extends Controller
{
    private function ensureOrderAccess(Order $order): void
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $order->user_id === $user->id || ($order->order_source === Order::SOURCE_WEB && $order->user_id === null), 403);
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'counter_payment_method' => ['nullable', Rule::in([Order::PAYMENT_CASH_KASIR, Order::PAYMENT_QRIS_KASIR])],
        ]);

        $this->ensureOrderAccess($order);
        $confirmedOrder = DB::transaction(function () use ($order, $data): Order {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $this->ensureOrderAccess($lockedOrder);
            $canConfirmCounterPayment = $lockedOrder->payment_method === Order::PAYMENT_CASH_KASIR
                && $lockedOrder->order_status === Order::STATUS_READY;
            $canConfirmOnlinePayment = $lockedOrder->payment_method === Order::PAYMENT_QRIS_APP
                && $lockedOrder->order_status === Order::STATUS_PENDING;
            abort_unless($canConfirmCounterPayment || $canConfirmOnlinePayment, 422, 'Pembayaran hanya dapat dikonfirmasi pada tahap yang sesuai. Bayar di Kasir dikonfirmasi saat pesanan siap diambil.');
            abort_if($lockedOrder->payment_status === Order::PAYMENT_PAID, 422, 'Pembayaran pesanan ini sudah dikonfirmasi.');
            if ($canConfirmCounterPayment && ! isset($data['counter_payment_method'])) {
                throw ValidationException::withMessages(['counter_payment_method' => 'Pilih tunai atau QRIS untuk mencatat pembayaran di kasir.']);
            }
            if ($lockedOrder->payment_method === Order::PAYMENT_QRIS_APP && ($lockedOrder->payment_status !== Order::PAYMENT_WAITING_VERIFICATION || ! $lockedOrder->payment_proof)) {
                abort(422, 'Bukti pembayaran QRIS harus diterima sebelum dikonfirmasi.');
            }
            $paymentMethod = $lockedOrder->payment_method;
            if ($canConfirmCounterPayment && isset($data['counter_payment_method'])) {
                $paymentMethod = $data['counter_payment_method'];
            }

            $lockedOrder->update([
                'payment_method' => $paymentMethod,
                'payment_status' => Order::PAYMENT_PAID,
                'user_id' => $lockedOrder->user_id ?? auth()->id(),
            ]);

            return $lockedOrder->fresh(['items.variant', 'items.level', 'user']);
        });

        $kitchenPreview = [
            'print_kitchen_url' => route('orders.print-kitchen', $confirmedOrder),
            'print_kitchen_queue' => $confirmedOrder->queue_number,
        ];

        if (! $confirmedOrder->customer_email) {
            return back()->with($kitchenPreview + ['success' => 'Pembayaran '.$confirmedOrder->queue_number.' dikonfirmasi. Email pelanggan tidak tersedia.']);
        }
        try {
            Mail::to($confirmedOrder->customer_email)->send(new OrderReceiptMail($confirmedOrder));
            $confirmedOrder->update(['receipt_sent_at' => now()]);

            return back()->with($kitchenPreview + ['success' => 'Pembayaran '.$confirmedOrder->queue_number.' dikonfirmasi dan struk berhasil dikirim.']);
        } catch (Throwable $exception) {
            Log::error('Gagal mengirim struk pesanan.', ['order_id' => $confirmedOrder->id, 'exception' => $exception->getMessage()]);

            return back()->with($kitchenPreview + ['error' => 'Pembayaran dikonfirmasi, tetapi email struk gagal dikirim.']);
        }
    }

    public function updateStatus(Order $order, string $status): RedirectResponse
    {
        $this->ensureOrderAccess($order);
        $updatedOrder = DB::transaction(function () use ($order, $status): Order {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $this->ensureOrderAccess($lockedOrder);
            $allowedTransitions = [
                Order::STATUS_PENDING => Order::STATUS_CONFIRMED,
                Order::STATUS_CONFIRMED => Order::STATUS_COOKING,
                Order::STATUS_COOKING => Order::STATUS_READY,
                Order::STATUS_READY => Order::STATUS_COMPLETED,
            ];
            abort_unless(isset($allowedTransitions[$lockedOrder->order_status]) && $allowedTransitions[$lockedOrder->order_status] === $status, 422, 'Perubahan status pesanan tidak valid.');
            if ($status === Order::STATUS_CONFIRMED
                && $lockedOrder->payment_status !== Order::PAYMENT_PAID
                && $lockedOrder->payment_method !== Order::PAYMENT_CASH_KASIR) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran QRIS Online harus dikonfirmasi sebelum pesanan diterima untuk diproses.']);
            }
            if ($status === Order::STATUS_COOKING
                && $lockedOrder->payment_status !== Order::PAYMENT_PAID
                && $lockedOrder->payment_method !== Order::PAYMENT_CASH_KASIR) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran QRIS Online harus dikonfirmasi sebelum pesanan mulai dimasak.']);
            }
            if ($status === Order::STATUS_COMPLETED && $lockedOrder->payment_status !== Order::PAYMENT_PAID) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran harus dicatat di kasir sebelum pesanan diselesaikan.']);
            }
            $lockedOrder->update(['order_status' => $status, 'user_id' => $lockedOrder->user_id ?? auth()->id()]);

            return $lockedOrder->fresh(['items.variant', 'items.level', 'user']);
        });

        if ($status === Order::STATUS_READY && $updatedOrder->customer_email) {
            try {
                Mail::to($updatedOrder->customer_email)->send(new OrderReadyMail($updatedOrder));
            } catch (Throwable $exception) {
                Log::error('Gagal mengirim notifikasi pesanan siap diambil.', ['order_id' => $updatedOrder->id, 'exception' => $exception->getMessage()]);

                return back()->with('error', 'Status pesanan diperbarui, tetapi email notifikasi gagal dikirim.');
            }
        }

        return back()->with('success', 'Status pesanan '.$updatedOrder->queue_number.' diperbarui.');
    }
}
