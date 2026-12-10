<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Topping;
use App\Models\Variant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $rows = collect($cart)->map(function (array $row, string $key) {
            $variant = Variant::find($row['variant_id']);
            $level = Level::find($row['level_id']);
            $toppings = Topping::whereIn('id', $row['topping_ids'] ?? [])->get();
            if (! $variant || ! $level) {
                return null;
            }
            $unitPrice = $variant->base_price + $level->extra_price + $toppings->sum('extra_price');

            return ['key' => $key, 'variant' => $variant, 'level' => $level, 'toppings' => $toppings,
                'qty' => $row['qty'], 'notes' => $row['notes'] ?? '', 'unit_price' => $unitPrice, 'subtotal' => $unitPrice * $row['qty']];
        })->filter()->values();

        return view('storefront.cart', ['rows' => $rows, 'total' => $rows->sum('subtotal')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:variants,id'],
            'level_id' => ['required', 'integer', 'exists:levels,id'],
            'topping_ids' => ['sometimes', 'array'],
            'topping_ids.*' => ['integer', 'distinct', 'exists:toppings,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        abort_unless(Variant::whereKey($data['variant_id'])->where('is_available', true)->exists(), 422, 'Varian mie sedang habis.');
        abort_unless(Level::whereKey($data['level_id'])->where('is_available', true)->exists(), 422, 'Level pedas tidak tersedia.');
        $toppingIds = $data['topping_ids'] ?? [];
        abort_unless(Topping::whereIn('id', $toppingIds)->where('is_available', true)->count() === count($toppingIds), 422, 'Salah satu topping sedang habis.');

        $cart = $request->session()->get('cart', []);
        $key = (string) Str::uuid();
        $cart[$key] = [
            'variant_id' => (int) $data['variant_id'],
            'level_id' => (int) $data['level_id'],
            'topping_ids' => array_map('intval', $toppingIds),
            'qty' => (int) $data['qty'],
            'notes' => $data['notes'] ?? '',
        ];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:1', 'max:50']]);
        $cart = $request->session()->get('cart', []);
        abort_unless(isset($cart[$key]), 404);
        $cart[$key]['qty'] = (int) $data['qty'];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Jumlah pesanan diperbarui.');
    }

    public function destroy(Request $request, string $key): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$key]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
