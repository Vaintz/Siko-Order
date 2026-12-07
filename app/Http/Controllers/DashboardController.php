<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'orders' => Order::query()
                ->with('items.variant', 'items.level')
                ->whereDate('queue_date', today())
                ->latest('id')
                ->get(),
            'latestOrderId' => (int) Order::query()->whereDate('queue_date', today())->max('id'),
            'latestOrderUpdate' => Order::query()->whereDate('queue_date', today())->max('updated_at')?->toISOString(),
        ]);
    }

    public function poll(): JsonResponse
    {
        return response()->json([
            'latest_order_id' => (int) Order::query()->whereDate('queue_date', today())->max('id'),
            'latest_order_updated_at' => Order::query()->whereDate('queue_date', today())->max('updated_at'),
            'pending_count' => Order::query()->whereDate('queue_date', today())
                ->where('order_status', Order::STATUS_PENDING)->count(),
        ]);
    }
}
