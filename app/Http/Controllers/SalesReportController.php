<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $filters['from'] ?? today()->toDateString();
        $to = $filters['to'] ?? $from;
        $orders = $this->paidOrders($from, $to)->latest('queue_date')->latest('id')->get();

        $daily = $orders->groupBy(fn (Order $order) => $order->queue_date->toDateString())
            ->map(fn ($dayOrders) => [
                'cash' => $dayOrders->where('payment_method', Order::PAYMENT_CASH_KASIR)->sum('total_amount'),
                'qris' => $dayOrders->whereIn('payment_method', [Order::PAYMENT_QRIS_APP, Order::PAYMENT_QRIS_KASIR])->sum('total_amount'),
                'total' => $dayOrders->sum('total_amount'),
                'count' => $dayOrders->count(),
            ])->sortKeysDesc();

        return view('reports.sales', [
            'orders' => $orders,
            'daily' => $daily,
            'from' => $from,
            'to' => $to,
            'cashTotal' => $orders->where('payment_method', Order::PAYMENT_CASH_KASIR)->sum('total_amount'),
            'qrisTotal' => $orders->whereIn('payment_method', [Order::PAYMENT_QRIS_APP, Order::PAYMENT_QRIS_KASIR])->sum('total_amount'),
            'grandTotal' => $orders->sum('total_amount'),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $filters['from'] ?? today()->toDateString();
        $to = $filters['to'] ?? $from;
        $orders = $this->paidOrders($from, $to)->orderBy('queue_date')->orderBy('id')->get();

        $filename = 'laporan-penjualan-'.$from.'-'.$to.'.csv';

        return response()->streamDownload(function () use ($orders): void {
            $safeCsvValue = static function (string $value): string {
                return preg_match('/^[\\x00-\\x20]*[=+\\-@]/', $value) === 1 ? "'".$value : $value;
            };
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Tanggal', 'Antrean', 'Pelanggan', 'Sumber', 'Metode Pembayaran', 'Status Pesanan', 'Total (Rp)'], ';');
            foreach ($orders as $order) {
                fputcsv($output, [
                    $order->queue_date->format('Y-m-d'),
                    $order->queue_number,
                    $safeCsvValue($order->customer_name),
                    $order->order_source === Order::SOURCE_WEB ? 'Website' : 'Kasir',
                    match ($order->payment_method) {
                        Order::PAYMENT_CASH_KASIR => 'Cash',
                        Order::PAYMENT_QRIS_APP, Order::PAYMENT_QRIS_KASIR => 'QRIS',
                        default => $order->payment_method,
                    },
                    $order->order_status,
                    $order->total_amount,
                ], ';');
            }
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function paidOrders(string $from, string $to)
    {
        return Order::query()
            ->where('payment_status', Order::PAYMENT_PAID)
            ->whereDate('queue_date', '>=', $from)
            ->whereDate('queue_date', '<=', $to);
    }
}
