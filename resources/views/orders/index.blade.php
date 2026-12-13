@extends('layouts.app')

@section('title', 'Daftar Pesanan - Mie Siko')

@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Riwayat transaksi</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#1e1918]">Daftar Pesanan</h1>
        <p class="mt-1.5 text-sm text-[#6d645f]">Riwayat pesanan yang ditangani akun {{ auth()->user()->name }}.</p>
    </div>
    <a href="{{ route('pos.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        <span>Pesanan POS</span>
    </a>
</div>
<section class="overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#f0e9e2] bg-[#fcfaf8] text-xs font-semibold uppercase tracking-wider text-[#6d645f]">
                <tr><th class="px-5 py-3.5">Tanggal</th><th class="px-5 py-3.5">Antrean</th><th class="px-5 py-3.5">Pelanggan</th><th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5">Pembayaran</th><th class="px-5 py-3.5 text-right">Total</th><th class="px-5 py-3.5 text-right">Cetak</th></tr>
            </thead>
            <tbody class="divide-y divide-[#f2ebe4]">
            @forelse ($orders as $order)
                <tr class="transition hover:bg-[#fcfaf8]">
                    <td class="whitespace-nowrap px-5 py-3.5 text-[#6d645f]">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3.5"><span class="rounded-lg bg-[#fdf4f3] px-2.5 py-1 text-xs font-bold text-[#762b36]">{{ $order->queue_number }}</span></td>
                    <td class="px-5 py-3.5 font-medium text-[#1e1918]">{{ $order->customer_name }}</td>
                    <td class="px-5 py-3.5">
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $order->order_status === 'completed' ? 'bg-emerald-50 text-emerald-700' : ($order->order_status === 'ready' ? 'bg-sky-50 text-sky-700' : ($order->order_status === 'cooking' ? 'bg-amber-50 text-amber-700' : 'bg-[#fdf4f3] text-[#762b36]')) }}">
                            {{ ['pending' => 'Menunggu konfirmasi', 'confirmed' => 'Dikonfirmasi', 'cooking' => 'Dimasak', 'ready' => 'Siap diambil', 'completed' => 'Selesai'][$order->order_status] ?? $order->order_status }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex flex-col items-start gap-1.5">
                            @if ($order->payment_method === 'cash_kasir')
                                <span class="rounded-full border border-amber-300 bg-amber-100 px-2.5 py-1 text-xs font-extrabold text-amber-900">BAYAR DI KASIR</span>
                            @elseif ($order->payment_method === 'qris_app')
                                <span class="rounded-full border border-sky-200 bg-sky-50 px-2.5 py-1 text-xs font-extrabold text-sky-800">QRIS ONLINE</span>
                            @else
                                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-extrabold text-emerald-800">QRIS KASIR</span>
                            @endif
                            <span class="text-xs font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : ($order->payment_method === 'cash_kasir' ? 'text-amber-800' : 'text-sky-800') }}">
                                {{ $order->payment_status === 'paid' ? 'LUNAS' : ($order->payment_status === 'waiting_verification' ? 'MENUNGGU VERIFIKASI' : 'BELUM DIBAYAR') }}
                            </span>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-right font-bold text-[#1e1918] tabular-nums">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-3.5 text-right">
                        @if ($order->payment_status === 'paid' || ($order->payment_method === 'cash_kasir' && $order->payment_status !== 'paid'))
                            <div class="inline-flex gap-2">
                                <a class="rounded-lg border {{ $order->payment_method === 'cash_kasir' && $order->payment_status !== 'paid' ? 'border-amber-400 bg-amber-100 text-amber-950 hover:bg-amber-200' : 'border-[#e2d9d0] bg-white text-[#4a433f] hover:border-[#762b36] hover:text-[#762b36]' }} px-2.5 py-1 text-xs font-extrabold transition" target="_blank" href="{{ route('orders.print-bill', $order) }}">{{ $order->payment_status === 'paid' ? 'Bill' : 'Tagihan' }}</a>
                                <a class="rounded-lg border border-[#762b36]/30 bg-[#fdf4f3] px-2.5 py-1 text-xs font-semibold text-[#762b36] transition hover:bg-[#762b36] hover:text-white" target="_blank" href="{{ route('orders.print-kitchen', $order) }}">Dapur</a>
                            </div>
                        @else
                            <span class="text-xs text-[#9c928b]">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-[#6d645f]">Belum ada riwayat pesanan pada akun ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-[#f0e9e2] px-5 py-4">{{ $orders->links() }}</div>
</section>
@endsection
