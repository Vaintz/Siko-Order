<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;

class OrderTrackingController extends Controller
{
    public function show(string $token): View
    {
        $order = Order::query()->where('order_token', $token)->with(['items.variant', 'items.level'])->firstOrFail();

        return view('storefront.track', ['order' => $order]);
    }
}
