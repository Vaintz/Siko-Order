<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()->with('user')
            ->withCount('items')
            ->latest('queue_date')->latest('id');

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('orders.index', compact('orders'));
    }
}
