@extends('layouts.app')

@section('title', 'Daftar Pesanan - Mie Siko')

@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm font-medium text-[#762b36]">Riwayat transaksi</p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight">Daftar Pesanan</h1>
        <p class="mt-2 text-sm text-[#746b67]">Riwayat pesanan yang ditangani akun {{ auth()->user()->name }}.</p>
    </div>
    <a href="{{ route('pos.create') }}" class="rounded-xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white">+ Pesanan POS</a>
</div>
<section class="overflow-hidden rounded-2xl border border-[#e7dfd8] bg-white">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#f8f5f2] text-xs text-[#746b67]"><tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Antrean</th><th class="px-5 py-3">Pelanggan</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Pembayaran</th><th class="px-5 py-3 text-right">Total</th><th class="px-5 py-3">Cetak</th></tr></thead>
            <tbody class="divide-y divide-[#eee8e3]">
            @forelse ($orders as $order)
                <tr>
                    <td class="whitespace-nowrap px-5 py-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3 font-semibold">{{ $order->queue_number }}</td>
                    <td class="px-5 py-3">{{ $order->customer_name }}</td>
                    <td class="px-5 py-3">{{ ['pending' => 'Menunggu', 'cooking' => 'Dimasak', 'ready' => 'Siap diambil', 'completed' => 'Selesai'][$order->order_status] ?? $order->order_status }}</td>
                    <td class="px-5 py-3">{{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum lunas' }}</td>
                    <td class="whitespace-nowrap px-5 py-3 text-right font-semibold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-3"><div class="flex gap-2">@if ($order->payment_status === 'paid')<a class="text-xs font-semibold text-[#762b36] underline" target="_blank" href="{{ route('orders.print-bill', $order) }}">Bill</a><a class="text-xs font-semibold text-[#762b36] underline" target="_blank" href="{{ route('orders.print-kitchen', $order) }}">Dapur</a>@endif</div></td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-[#746b67]">Belum ada riwayat pesanan pada akun ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-[#eee8e3] px-5 py-4">{{ $orders->links() }}</div>
</section>
@endsection
