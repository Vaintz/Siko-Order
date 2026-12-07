@extends('layouts.app')

@section('title', 'POS Kasir - Mie Siko')

@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-[#762b36] hover:underline">← Kembali ke antrean</a>
    <div class="mt-4">
        <p class="text-sm font-medium text-[#762b36]">Point of Sale</p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight">Pesanan Langsung</h1>
        <p class="mt-2 text-sm text-[#746b67]">Catat pesanan pelanggan di tempat. Pesanan masuk ke antrean yang sama dengan pesanan website.</p>
    </div>

    @if ($variants->isEmpty() || $levels->isEmpty())
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">Pastikan minimal ada satu varian mie dan satu level pedas yang tersedia sebelum membuat pesanan.</div>
    @else
    <form method="POST" action="{{ route('pos.store') }}" class="mt-6 space-y-6" id="pos-form">
        @csrf
        <section class="rounded-2xl border border-[#e7dfd8] bg-white p-5 sm:p-6">
            <h2 class="text-lg font-semibold">Informasi pelanggan</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div><label for="customer_name" class="mb-2 block text-sm font-medium">Nama pelanggan</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="150" class="w-full rounded-xl border border-[#ddd4ce] px-3 py-3"></div>
                <div><label for="customer_wa" class="mb-2 block text-sm font-medium">WhatsApp (opsional)</label><input id="customer_wa" name="customer_wa" value="{{ old('customer_wa') }}" maxlength="30" inputmode="tel" class="w-full rounded-xl border border-[#ddd4ce] px-3 py-3"></div>
                <div><label for="customer_email" class="mb-2 block text-sm font-medium">Email (opsional)</label><input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" maxlength="150" class="w-full rounded-xl border border-[#ddd4ce] px-3 py-3"></div>
            </div>
        </section>

        <section class="rounded-2xl border border-[#e7dfd8] bg-white p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold">Item pesanan</h2>
                <button type="button" id="add-item" class="rounded-lg border border-[#762b36] px-3 py-2 text-sm font-semibold text-[#762b36]">Tambah item</button>
            </div>
            <div id="items-container" class="mt-4 space-y-4">
                <div class="pos-item rounded-xl border border-[#eee8e3] bg-[#fcfaf8] p-4">
                    <div class="mb-3 flex items-center justify-between"><p class="font-semibold">Item <span class="item-number">1</span></p><button type="button" class="remove-item hidden text-sm font-medium text-red-700">Hapus</button></div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="mb-1 block text-sm font-medium">Varian mie</label><select data-field="variant_id" required class="w-full rounded-lg border border-[#ddd4ce] bg-white px-3 py-2.5">@foreach ($variants as $variant)<option value="{{ $variant->id }}">{{ $variant->name }} — Rp{{ number_format($variant->base_price, 0, ',', '.') }}</option>@endforeach</select></div>
                        <div><label class="mb-1 block text-sm font-medium">Level pedas</label><select data-field="level_id" required class="w-full rounded-lg border border-[#ddd4ce] bg-white px-3 py-2.5">@foreach ($levels as $level)<option value="{{ $level->id }}">{{ $level->name }} (+Rp{{ number_format($level->extra_price, 0, ',', '.') }})</option>@endforeach</select></div>
                    </div>
                    @if ($toppings->isNotEmpty())
                    <fieldset class="mt-3"><legend class="mb-2 text-sm font-medium">Topping</legend><div class="flex flex-wrap gap-2">@foreach ($toppings as $topping)<label class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-xs"><input type="checkbox" data-field="topping_ids[]" value="{{ $topping->id }}">{{ $topping->name }} (+Rp{{ number_format($topping->extra_price, 0, ',', '.') }})</label>@endforeach</div></fieldset>
                    @endif
                    <div class="mt-3 grid gap-3 sm:grid-cols-[120px_1fr]">
                        <div><label class="mb-1 block text-sm font-medium">Jumlah</label><input data-field="qty" type="number" min="1" max="50" value="1" required class="w-full rounded-lg border border-[#ddd4ce] px-3 py-2.5"></div>
                        <div><label class="mb-1 block text-sm font-medium">Catatan (opsional)</label><input data-field="notes" maxlength="500" placeholder="Catatan untuk dapur" class="w-full rounded-lg border border-[#ddd4ce] px-3 py-2.5"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-[#e7dfd8] bg-white p-5 sm:p-6">
            <h2 class="text-lg font-semibold">Pembayaran</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <label class="flex items-center gap-3 rounded-xl border border-[#e7dfd8] p-4"><input type="radio" name="payment_method" value="cash_kasir" checked><span><strong class="block text-sm">Tunai</strong><small class="text-[#746b67]">Pembayaran diterima di kasir</small></span></label>
                <label class="flex items-center gap-3 rounded-xl border border-[#e7dfd8] p-4"><input type="radio" name="payment_method" value="qris_kasir"><span><strong class="block text-sm">QRIS kasir</strong><small class="text-[#746b67]">Pembayaran QRIS diterima di kasir</small></span></label>
            </div>
            <p class="mt-3 text-xs text-[#746b67]">Dengan menyimpan pesanan, kasir menyatakan pembayaran telah diterima. Pesanan langsung tercatat lunas.</p>
        </section>
        <button class="w-full rounded-xl bg-[#762b36] px-5 py-3.5 font-semibold text-white hover:bg-[#5e202a]">Simpan pesanan dan masuk antrean</button>
    </form>
    @endif
</div>

<template id="item-template">
    <div class="pos-item rounded-xl border border-[#eee8e3] bg-[#fcfaf8] p-4">
        <div class="mb-3 flex items-center justify-between"><p class="font-semibold">Item <span class="item-number"></span></p><button type="button" class="remove-item text-sm font-medium text-red-700">Hapus</button></div>
        <div class="grid gap-3 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium">Varian mie</label><select data-field="variant_id" required class="w-full rounded-lg border border-[#ddd4ce] bg-white px-3 py-2.5">@foreach ($variants as $variant)<option value="{{ $variant->id }}">{{ $variant->name }} — Rp{{ number_format($variant->base_price, 0, ',', '.') }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium">Level pedas</label><select data-field="level_id" required class="w-full rounded-lg border border-[#ddd4ce] bg-white px-3 py-2.5">@foreach ($levels as $level)<option value="{{ $level->id }}">{{ $level->name }} (+Rp{{ number_format($level->extra_price, 0, ',', '.') }})</option>@endforeach</select></div>
        </div>
        @if ($toppings->isNotEmpty())
        <fieldset class="mt-3"><legend class="mb-2 text-sm font-medium">Topping</legend><div class="flex flex-wrap gap-2">@foreach ($toppings as $topping)<label class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-xs"><input type="checkbox" data-field="topping_ids[]" value="{{ $topping->id }}">{{ $topping->name }} (+Rp{{ number_format($topping->extra_price, 0, ',', '.') }})</label>@endforeach</div></fieldset>
        @endif
        <div class="mt-3 grid gap-3 sm:grid-cols-[120px_1fr]"><div><label class="mb-1 block text-sm font-medium">Jumlah</label><input data-field="qty" type="number" min="1" max="50" value="1" required class="w-full rounded-lg border border-[#ddd4ce] px-3 py-2.5"></div><div><label class="mb-1 block text-sm font-medium">Catatan (opsional)</label><input data-field="notes" maxlength="500" class="w-full rounded-lg border border-[#ddd4ce] px-3 py-2.5"></div></div>
    </div>
</template>

<script>
(() => {
    const container = document.getElementById('items-container');
    const template = document.getElementById('item-template');
    const addButton = document.getElementById('add-item');
    if (!container || !template || !addButton) return;
    const refresh = () => {
        [...container.querySelectorAll('.pos-item')].forEach((item, index) => {
            item.querySelector('.item-number').textContent = index + 1;
            item.querySelector('.remove-item').classList.toggle('hidden', index === 0);
            item.querySelectorAll('[data-field]').forEach((field) => {
                const name = field.dataset.field;
                field.name = name === 'topping_ids[]' ? 'items[' + index + '][topping_ids][]' : 'items[' + index + '][' + name + ']';
            });
        });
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
    refresh();
})();
</script>
@endsection
