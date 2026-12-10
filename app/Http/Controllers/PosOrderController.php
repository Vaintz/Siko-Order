<?php

namespace App\Http\Controllers;

use App\Mail\OrderReceiptMail;
use App\Models\Level;
use App\Models\Order;
use App\Models\Topping;
use App\Models\Variant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class PosOrderController extends Controller
{
    public function create(): View
    {
        return view('pos.create', [
            'variants' => Variant::query()->where('is_available', true)->orderBy('name')->get(),
            'levels' => Level::query()->where('is_available', true)->orderBy('extra_price')->get(),
            'toppings' => Topping::query()->where('is_available', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_wa' => ['nullable', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'payment_method' => ['required', Rule::in([Order::PAYMENT_CASH_KASIR, Order::PAYMENT_QRIS_KASIR])],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.variant_id' => ['required', 'integer', Rule::exists('variants', 'id')->where('is_available', true)],
            'items.*.level_id' => ['required', 'integer', Rule::exists('levels', 'id')->where('is_available', true)],
            'items.*.topping_ids' => ['nullable', 'array'],
            'items.*.topping_ids.*' => ['integer', 'distinct', Rule::exists('toppings', 'id')->where('is_available', true)],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($data): Order {
            // Match web checkout lock order to avoid cross-channel deadlocks.
            // Lock a persistent menu row so the first order of the day is serialized too.
            Variant::query()->orderBy('id')->lockForUpdate()->firstOrFail();

            $items = [];
            $total = 0;

            foreach ($data['items'] as $row) {
                $variant = Variant::query()->whereKey($row['variant_id'])->where('is_available', true)->lockForUpdate()->firstOrFail();
                $level = Level::query()->whereKey($row['level_id'])->where('is_available', true)->lockForUpdate()->firstOrFail();
                $toppingIds = $row['topping_ids'] ?? [];
                $toppings = Topping::query()->whereIn('id', $toppingIds)->where('is_available', true)->lockForUpdate()->get();
                abort_if($toppings->count() !== count($toppingIds), 422, 'Topping yang dipilih sudah tidak tersedia.');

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
                'user_id' => auth()->id(),
                'order_source' => Order::SOURCE_KASIR,
                'customer_name' => $data['customer_name'],
                'customer_wa' => $data['customer_wa'] ?? null,
                'customer_email' => $data['customer_email'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_PENDING,
                'total_amount' => $total,
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        $message = 'Pesanan '.$order->queue_number.' berhasil dibuat dan dicatat sebagai lunas.';
        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new OrderReceiptMail($order));
                $order->update(['receipt_sent_at' => now()]);
                $message .= ' Struk berhasil dikirim ke email pelanggan.';
            } catch (Throwable $exception) {
                Log::error('Gagal mengirim struk pesanan POS.', [
                    'order_id' => $order->id,
                    'queue_number' => $order->queue_number,
                    'exception' => $exception->getMessage(),
                ]);
                $message .= ' Email struk gagal dikirim; periksa konfigurasi email server.';
            }
        }

        return redirect()->route('orders.print-combined', $order)->with('success', $message);
    }

    private function printableOrder(Order $order): Order
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $order->user_id === $user->id || ($order->order_source === Order::SOURCE_WEB && $order->user_id === null), 403);

        return $order->loadMissing(['items.variant', 'items.level', 'user']);
    }

    public function printBill(Order $order): View
    {
        return view('print.bill', ['order' => $this->printableOrder($order)]);
    }

    public function printKitchen(Order $order): View
    {
        return view('print.kitchen', ['order' => $this->printableOrder($order)]);
    }

    public function printCombined(Order $order): View
    {
        return view('print.combined', ['order' => $this->printableOrder($order)]);
    }

}
