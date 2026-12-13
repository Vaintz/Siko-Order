<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Order;
use App\Models\Topping;
use App\Models\Variant;
use App\Services\MidtransService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (empty($request->session()->get('cart', []))) {
            return redirect()->route('storefront.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('storefront.checkout');
    }

    public function store(Request $request, MidtransService $midtrans): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_wa' => ['required', 'string', 'max:30'],
            'customer_email' => ['required', 'email', 'max:150'],
            'payment_method' => ['required', Rule::in([Order::PAYMENT_QRIS_APP, Order::PAYMENT_CASH_KASIR])],
        ]);

        $cart = $request->session()->get('cart', []);
        if ($cart === []) {
            return redirect()->route('storefront.index')->with('error', 'Keranjang masih kosong.');
        }

        $order = DB::transaction(function () use ($cart, $data): Order {
            // Serialize menu checkout with POS and queue allocation.
            Variant::query()->orderBy('id')->lockForUpdate()->firstOrFail();

            $items = [];
            $total = 0;

            foreach ($cart as $row) {
                $variant = Variant::query()->whereKey($row['variant_id'])->where('is_available', true)->lockForUpdate()->firstOrFail();
                $level = Level::query()->whereKey($row['level_id'])->where('is_available', true)->lockForUpdate()->firstOrFail();
                $toppingIds = $row['topping_ids'] ?? [];
                $toppings = Topping::query()->whereIn('id', $toppingIds)->where('is_available', true)->lockForUpdate()->get();
                abort_if($toppings->count() !== count($toppingIds), 422, 'Topping pada keranjang sudah tidak tersedia.');

                $unitPrice = $variant->base_price + $level->extra_price + $toppings->sum('extra_price');
                $qty = (int) $row['qty'];
                $subtotal = $unitPrice * $qty;
                $total += $subtotal;
                $items[] = [
                    'variant_id' => $variant->id,
                    'level_id' => $level->id,
                    'toppings_json' => $toppings->map(fn (Topping $topping) => [
                        'id' => $topping->id, 'name' => $topping->name, 'price' => $topping->extra_price,
                    ])->values()->all(),
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'notes' => $row['notes'] ?? null,
                ];
            }

            $today = today();
            DB::table('orders')->whereDate('queue_date', $today)->lockForUpdate()->get(['id']);
            $lastQueue = Order::query()->whereDate('queue_date', $today)->orderByDesc('id')->value('queue_number');
            $nextNumber = $lastQueue ? ((int) substr($lastQueue, 3)) + 1 : 1;

            $order = Order::create([
                'queue_date' => $today,
                'queue_number' => 'MS-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT),
                'order_token' => (string) Str::uuid(),
                'order_source' => Order::SOURCE_WEB,
                'customer_name' => $data['customer_name'],
                'customer_wa' => $data['customer_wa'],
                'customer_email' => $data['customer_email'],
                'payment_method' => $data['payment_method'],
                'payment_status' => Order::PAYMENT_UNPAID,
                'order_status' => $data['payment_method'] === Order::PAYMENT_CASH_KASIR ? Order::STATUS_COOKING : Order::STATUS_PENDING,
                'total_amount' => $total,
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        $request->session()->forget('cart');

        if ($order->payment_method === Order::PAYMENT_QRIS_APP) {
            try {
                $midtrans->createQris($order);
            } catch (Throwable $exception) {
                report($exception);
                return redirect()->route('orders.track', $order->order_token)
                    ->with('payment_error', 'QRIS belum berhasil dibuat. Silakan muat ulang halaman atau hubungi kasir.');
            }
        }

        return redirect()->route('orders.track', $order->order_token);
    }
}
