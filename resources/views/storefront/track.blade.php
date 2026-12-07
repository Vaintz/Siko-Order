@extends('layouts.app')

@section('title', 'Lacak Pesanan - Mie Siko')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="rounded-3xl border border-[#e7dfd8] bg-white p-6 shadow-sm sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#762b36]">Pesanan berhasil dibuat</p>
        <h1 class="mt-2 text-3xl font-bold">Nomor antrean {{ $order->queue_number }}</h1>
        <p class="mt-2 text-sm text-[#746b67]">Simpan halaman ini untuk memeriksa status pesanan.</p>
        <div class="mt-6 grid gap-4 rounded-2xl bg-[#f8f5f2] p-5 sm:grid-cols-2">
            <div><p class="text-xs text-[#746b67]">Nama pemesan</p><p class="mt-1 font-semibold">{{ $order->customer_name }}</p></div>
            <div><p class="text-xs text-[#746b67]">Status pesanan</p><p class="mt-1 font-semibold capitalize">{{ $order->order_status }}</p></div>
            <div><p class="text-xs text-[#746b67]">Status pembayaran</p><p class="mt-1 font-semibold">{{ $order->payment_status === 'unpaid' ? 'Belum dibayar' : $order->payment_status }}</p></div>
            <div><p class="text-xs text-[#746b67]">Total</p><p class="mt-1 font-semibold text-[#762b36]">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p></div>
        </div>
        <h2 class="mt-7 font-semibold">Rincian pesanan</h2>
        <div class="mt-3 divide-y divide-[#eee8e3]">
            @foreach ($order->items as $item)
                <div class="flex justify-between gap-3 py-3 text-sm">
                    <div><p class="font-medium">{{ $item->qty }} × {{ $item->variant->name }}</p><p class="mt-1 text-xs text-[#746b67]">{{ $item->level->name }} · {{ collect($item->toppings_json)->pluck('name')->join(', ') ?: 'Tanpa topping' }}</p></div>
                    <p class="font-semibold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-6 break-all text-xs text-[#8a817c]">Token pelacakan: {{ $order->order_token }}</p>
        <a href="{{ route('storefront.index') }}" class="mt-6 inline-flex rounded-xl bg-[#762b36] px-5 py-3 text-sm font-semibold text-white">Kembali ke Menu</a>
    </div>
</div>
@endsection
