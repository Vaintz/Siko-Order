@extends('layouts.app')

@section('title', 'POS Kasir - Mie Siko')

@section('content')
<div class="mx-auto max-w-6xl">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#762b36] hover:underline">
        <span>←</span><span>Kembali ke antrean</span>
    </a>
    <div class="mt-4">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Point of Sale</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#1e1918]">Pesanan Langsung</h1>
        <p class="mt-1.5 text-sm text-[#6d645f]">Catat pesanan pelanggan di tempat. Pesanan langsung masuk ke antrean dapur dan membuka halaman cetak gabungan.</p>
    </div>

    @if ($variants->isEmpty() || $levels->isEmpty())
        <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">Pastikan minimal ada satu varian mie dan satu level pedas yang tersedia sebelum membuat pesanan.</div>
    @else
    <form method="POST" action="{{ route('pos.store') }}" class="mt-6 grid gap-6 lg:grid-cols-[1fr_320px] lg:items-start" id="pos-form">
        @csrf
        <div class="space-y-6">
            <section class="rounded-3xl border border-[#ebe3db] bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-[#1e1918]">Informasi pelanggan</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="customer_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Nama pelanggan</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="150" placeholder="Nama pemesan"
                            class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                    </div>
                    <div>
                        <label for="customer_wa" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">WhatsApp (opsional)</label>
                        <input id="customer_wa" name="customer_wa" value="{{ old('customer_wa') }}" maxlength="30" inputmode="tel" placeholder="0812xxxxxxxx"
                            class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                    </div>
                    <div>
                        <label for="customer_email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Email (opsional)</label>
                        <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" maxlength="150" placeholder="email@contoh.com"
                            class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                    </div>
                </div>
            </section>

            <section class="rounded-3xl border border-[#ebe3db] bg-white p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-[#1e1918]">Item pesanan</h2>
                    <button type="button" id="add-item" class="inline-flex items-center gap-1.5 rounded-xl border border-[#762b36]/40 bg-[#fdf4f3] px-3.5 py-2 text-xs font-semibold text-[#762b36] transition hover:bg-[#762b36] hover:text-white">+ Tambah item</button>
                </div>
                <div id="items-container" class="mt-4 space-y-4">
                    <div class="pos-item rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-4 sm:p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="text-sm font-bold text-[#762b36]">Item <span class="item-number">1</span></p>
                            <button type="button" class="remove-item hidden rounded-lg px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Varian mie</label>
                                <select data-field="variant_id" required class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#762b36]">
                                    @foreach ($variants as $variant)<option value="{{ $variant->id }}" data-price="{{ $variant->base_price }}">{{ $variant->name }} — Rp{{ number_format($variant->base_price, 0, ',', '.') }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Level pedas</label>
                                <select data-field="level_id" required class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#762b36]">
                                    @foreach ($levels as $level)<option value="{{ $level->id }}" data-price="{{ $level->extra_price }}">{{ $level->name }} (+Rp{{ number_format($level->extra_price, 0, ',', '.') }})</option>@endforeach
                                </select>
                            </div>
                        </div>
                        @if ($toppings->isNotEmpty())
                        <fieldset class="mt-3.5">
                            <legend class="mb-2 text-xs font-semibold text-[#5b524d]">Topping</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($toppings as $topping)
                                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#ebe3db] bg-white px-3 py-2 text-xs transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3] has-checked:font-semibold has-checked:text-[#762b36]">
                                        <input type="checkbox" data-field="topping_ids[]" data-price="{{ $topping->extra_price }}" value="{{ $topping->id }}" class="h-3.5 w-3.5 rounded border-[#cfc4bd] text-[#762b36]">
                                        <span>{{ $topping->name }} (+Rp{{ number_format($topping->extra_price, 0, ',', '.') }})</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        @endif
                        <div class="mt-3.5 grid gap-3 sm:grid-cols-[120px_1fr]">
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Jumlah</label>
                                <input data-field="qty" type="number" min="1" max="50" value="1" required class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm font-semibold tabular-nums outline-none focus:border-[#762b36]">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Catatan (opsional)</label>
                                <input data-field="notes" maxlength="500" placeholder="Catatan untuk dapur" class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#762b36]">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-5 lg:sticky lg:top-6">
            <section class="rounded-3xl border border-[#ebe3db] bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-[#1e1918]">Pembayaran</h2>
                <div class="mt-4 space-y-2.5">
                    <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-3.5 transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3]">
                        <input type="radio" name="payment_method" value="cash_kasir" checked class="h-4 w-4 text-[#762b36]">
                        <span><strong class="block text-sm font-semibold">Tunai</strong><small class="text-xs text-[#6d645f]">Pembayaran diterima di kasir</small></span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-3.5 transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3]">
                        <input type="radio" name="payment_method" value="qris_kasir" class="h-4 w-4 text-[#762b36]">
                        <span><strong class="block text-sm font-semibold">QRIS kasir</strong><small class="text-xs text-[#6d645f]">Pembayaran QRIS di kasir</small></span>
                    </label>
                </div>

                <div class="mt-5 border-t border-[#f0e9e2] pt-4">
                    <div class="flex items-center justify-between text-xs text-[#6d645f]">
                        <span>Total porsi</span>
                        <span id="pos-total-qty" class="font-semibold text-[#1e1918] tabular-nums">1 porsi</span>
                    </div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-sm font-semibold text-[#3b3532]">Estimasi Total</span>
                        <span id="pos-total-amount" class="text-2xl font-bold text-[#762b36] tabular-nums">Rp0</span>
                    </div>
                </div>

                <p class="mt-4 text-xs leading-relaxed text-[#6d645f]">Dengan menyimpan pesanan, pembayaran langsung dicatat lunas dan struk gabungan siap dicetak.</p>
                <button class="mt-5 w-full rounded-xl bg-[#762b36] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Simpan &amp; Cetak Bill + Dapur</button>
            </section>
        </aside>
    </form>
    @endif
</div>

<template id="item-template">
    <div class="pos-item rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-4 sm:p-5">
        <div class="mb-3 flex items-center justify-between"><p class="text-sm font-bold text-[#762b36]">Item <span class="item-number"></span></p><button type="button" class="remove-item rounded-lg px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button></div>
        <div class="grid gap-3 sm:grid-cols-2">
            <div><label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Varian mie</label><select data-field="variant_id" required class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#762b36]">@foreach ($variants as $variant)<option value="{{ $variant->id }}" data-price="{{ $variant->base_price }}">{{ $variant->name }} — Rp{{ number_format($variant->base_price, 0, ',', '.') }}</option>@endforeach</select></div>
            <div><label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Level pedas</label><select data-field="level_id" required class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#762b36]">@foreach ($levels as $level)<option value="{{ $level->id }}" data-price="{{ $level->extra_price }}">{{ $level->name }} (+Rp{{ number_format($level->extra_price, 0, ',', '.') }})</option>@endforeach</select></div>
        </div>
        @if ($toppings->isNotEmpty())
        <fieldset class="mt-3.5"><legend class="mb-2 text-xs font-semibold text-[#5b524d]">Topping</legend><div class="flex flex-wrap gap-2">@foreach ($toppings as $topping)<label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#ebe3db] bg-white px-3 py-2 text-xs transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3] has-checked:font-semibold has-checked:text-[#762b36]"><input type="checkbox" data-field="topping_ids[]" data-price="{{ $topping->extra_price }}" value="{{ $topping->id }}" class="h-3.5 w-3.5 rounded border-[#cfc4bd] text-[#762b36]"><span>{{ $topping->name }} (+Rp{{ number_format($topping->extra_price, 0, ',', '.') }})</span></label>@endforeach</div></fieldset>
        @endif
        <div class="mt-3.5 grid gap-3 sm:grid-cols-[120px_1fr]"><div><label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Jumlah</label><input data-field="qty" type="number" min="1" max="50" value="1" required class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm font-semibold tabular-nums outline-none focus:border-[#762b36]"></div><div><label class="mb-1.5 block text-xs font-semibold text-[#5b524d]">Catatan (opsional)</label><input data-field="notes" maxlength="500" placeholder="Catatan untuk dapur" class="w-full rounded-xl border border-[#e2d9d0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#762b36]"></div></div>
    </div>
</template>

<script>
(() => {
    const container = document.getElementById('items-container');
    const template = document.getElementById('item-template');
    const addButton = document.getElementById('add-item');
    const totalAmountEl = document.getElementById('pos-total-amount');
    const totalQtyEl = document.getElementById('pos-total-qty');
    if (!container || !template || !addButton) return;

    const formatRupiah = (amount) => 'Rp' + new Intl.NumberFormat('id-ID').format(amount);

    const updateTotals = () => {
        let total = 0;
        let totalQty = 0;
        container.querySelectorAll('.pos-item').forEach((item) => {
            const variantSelect = item.querySelector('[data-field="variant_id"]');
            const levelSelect = item.querySelector('[data-field="level_id"]');
            const qtyInput = item.querySelector('[data-field="qty"]');
            const variantPrice = Number(variantSelect?.selectedOptions?.[0]?.dataset.price || 0);
            const levelPrice = Number(levelSelect?.selectedOptions?.[0]?.dataset.price || 0);
            let toppingsPrice = 0;
            item.querySelectorAll('[data-field="topping_ids[]"]:checked').forEach((cb) => {
                toppingsPrice += Number(cb.dataset.price || 0);
            });
            const qty = Math.max(1, Number(qtyInput?.value || 1));
            total += (variantPrice + levelPrice + toppingsPrice) * qty;
            totalQty += qty;
        });
        if (totalAmountEl) totalAmountEl.textContent = formatRupiah(total);
        if (totalQtyEl) totalQtyEl.textContent = totalQty + ' porsi';
    };

    const refresh = () => {
        [...container.querySelectorAll('.pos-item')].forEach((item, index) => {
            item.querySelector('.item-number').textContent = index + 1;
            item.querySelector('.remove-item').classList.toggle('hidden', index === 0);
            item.querySelectorAll('[data-field]').forEach((field) => {
                const name = field.dataset.field;
                field.name = name === 'topping_ids[]' ? 'items[' + index + '][topping_ids][]' : 'items[' + index + '][' + name + ']';
            });
        });
        updateTotals();
    };
    addButton.addEventListener('click', () => {
        if (container.querySelectorAll('.pos-item').length < 30) {
            container.append(template.content.cloneNode(true));
            refresh();
        }
    });
    container.addEventListener('click', (event) => {
        if (event.target.classList.contains('remove-item')) {
            event.target.closest('.pos-item').remove();
            refresh();
        }
    });
    container.addEventListener('change', updateTotals);
    container.addEventListener('input', updateTotals);
    refresh();
})();
</script>
@endsection
