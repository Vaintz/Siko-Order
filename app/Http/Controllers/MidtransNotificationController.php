<?php

namespace App\Http\Controllers;

use App\Mail\OrderReceiptMail;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans): JsonResponse
    {
        $notification = $request->validate([
            'order_id' => ['required', 'string', 'max:100'],
            'status_code' => ['required', 'string', 'max:10'],
            'gross_amount' => ['required', 'string', 'max:30'],
            'signature_key' => ['required', 'string', 'size:128'],
            'transaction_id' => ['sometimes', 'string', 'max:100'],
        ]);

        if (! $midtrans->verifyNotification($notification)) {
            Log::warning('Notifikasi Midtrans ditolak karena signature tidak valid.');
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        try {
            $status = $midtrans->getTransactionStatus((string) $notification['order_id']);
        } catch (Throwable $exception) {
            Log::error('Gagal memeriksa status transaksi Midtrans.', ['exception' => $exception->getMessage()]);
            return response()->json(['message' => 'Unable to verify transaction'], 500);
        }

        if (($status['order_id'] ?? null) !== ($notification['order_id'] ?? null)
            || ($status['payment_type'] ?? null) !== 'qris'
            || ($status['currency'] ?? 'IDR') !== 'IDR'
            || (isset($notification['transaction_id']) && ($status['transaction_id'] ?? null) !== $notification['transaction_id'])
            || (int) round((float) ($status['gross_amount'] ?? 0)) !== (int) round((float) ($notification['gross_amount'] ?? 0))) {
            return response()->json(['message' => 'Transaction details mismatch'], 422);
        }

        $order = DB::transaction(function () use ($status): ?Order {
            $order = Order::query()
                ->where('midtrans_order_id', $status['order_id'] ?? '')
                ->lockForUpdate()
                ->first();

            if (! $order || $order->payment_method !== Order::PAYMENT_QRIS_APP) {
                return null;
            }

            if ((int) round((float) ($status['gross_amount'] ?? 0)) !== (int) $order->total_amount
                || ($order->midtrans_transaction_id && $order->midtrans_transaction_id !== ($status['transaction_id'] ?? null))) {
                return null;
            }

            if (($status['transaction_status'] ?? null) === 'settlement'
                && ($status['status_code'] ?? null) === '200'
                && strtolower((string) ($status['fraud_status'] ?? 'accept')) === 'accept'
                && $order->payment_status !== Order::PAYMENT_PAID) {
                $order->update([
                    'payment_status' => Order::PAYMENT_PAID,
                    'midtrans_transaction_id' => $status['transaction_id'] ?? $order->midtrans_transaction_id,
                ]);

                return $order->fresh();
            }

            if (in_array($status['transaction_status'] ?? null, ['expire', 'deny', 'cancel'], true)
                && $order->payment_status !== Order::PAYMENT_PAID) {
                $order->update(['payment_status' => Order::PAYMENT_UNPAID]);
            }

            return null;
        });

        if ($order && $order->customer_email && ! $order->receipt_sent_at) {
            try {
                Mail::to($order->customer_email)->send(new OrderReceiptMail($order));
                $order->update(['receipt_sent_at' => now()]);
            } catch (Throwable $exception) {
                Log::error('Gagal mengirim struk setelah pembayaran Midtrans.', [
                    'order_id' => $order->id,
                    'exception' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json(['message' => 'Notification processed']);
    }
}
