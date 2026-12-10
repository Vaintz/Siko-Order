<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function visibleOrders(Request $request)
    {
        return Order::query()
            ->whereDate('queue_date', today())
            ->where(function ($query) use ($request): void {
                if ($request->user()->isAdmin()) {
                    return;
                }

                $query->where('user_id', $request->user()->id)
                    ->orWhere(function ($webOrders): void {
                        $webOrders->where('order_source', Order::SOURCE_WEB)->whereNull('user_id');
                    });
            });
    }

    public function __invoke(Request $request): View
    {
        $orders = $this->visibleOrders($request)
            ->with('items.variant', 'items.level', 'user')
            ->latest('id')
            ->get();

        return view('dashboard', [
            'orders' => $orders,
            'latestOrderId' => (int) $this->visibleOrders($request)->max('id'),
            'latestOrderUpdate' => $this->visibleOrders($request)->max('updated_at'),
        ]);
    }

    public function poll(Request $request): JsonResponse
    {
        $orders = $this->visibleOrders($request);

        return response()->json([
            'latest_order_id' => (int) (clone $orders)->max('id'),
            'latest_order_updated_at' => (clone $orders)->max('updated_at'),
            'pending_count' => (clone $orders)->where('order_status', Order::STATUS_PENDING)->count(),
        ]);
    }
}
