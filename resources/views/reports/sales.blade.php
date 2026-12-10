@extends('layouts.app')

@section('title', 'Laporan Penjualan - Mie Siko')

@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm font-medium text-[#762b36]">Analisis transaksi</p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight">Laporan Penjualan</h1>
        <p class="mt-2 text-sm text-[#746b67]">Pendapatan dihitung dari pesanan yang pembayarannya sudah dikonfirmasi.</p>
    </div>
    <a href="{{ route('reports.sales.export', ['from' => $from, 'to' => $to]) }}" class="rounded-xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white hover:bg-[#5e202a]">Ekspor CSV (Excel)</a>
</div>

<form method="GET" action="{{ route('reports.sales') }}" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-[#e7dfd8] bg-white p-4">
    <div>
        <label for="from" class="mb-1 block text-xs font-medium text-[#746b67]">Dari tanggal</label>
        <input id="from" name="from" type="date" value="{{ $from }}" required class="rounded-xl border border-[#ddd4ce] px-3 py-2 text-sm">
    </div>
    <div>
        <label for="to" class="mb-1 block text-xs font-medium text-[#746b67]">Sampai tanggal</label>
        <input id="to" name="to" type="date" value="{{ $to }}" required class="rounded-xl border border-[#ddd4ce] px-3 py-2 text-sm">
    </div>
    <button class="rounded-xl border border-[#762b36] px-4 py-2 text-sm font-semibold text-[#762b36] hover:bg-[#f8f1f0]">Terapkan filter</button>
</form>

<div class="mb-7 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl border border-[#e7dfd8] bg-white p-4">
        <p class="text-sm text-[#746b67]">Total pendapatan</p>
        <p class="mt-2 text-2xl font-semibold">Rp{{ number_format($grandTotal, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-[#e7dfd8] bg-white p-4">
        <p class="text-sm text-[#746b67]">Pembayaran Cash</p>
        <p class="mt-2 text-2xl font-semibold">Rp{{ number_format($cashTotal, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-[#e7dfd8] bg-white p-4">
        <p class="text-sm text-[#746b67]">Pembayaran QRIS</p>
        <p class="mt-2 text-2xl font-semibold">Rp{{ number_format($qrisTotal, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-[#e7dfd8] bg-white p-4">
        <p class="text-sm text-[#746b67]">Transaksi lunas</p>
        <p class="mt-2 text-2xl font-semibold tabular-nums">{{ $orders->count() }}</p>
    </div>
</div>

<section class="mb-7 overflow-hidden rounded-2xl border border-[#e7dfd8] bg-white">
    <div class="border-b border-[#eee8e3] px-5 py-4"><h2 class="font-semibold">Ringkasan per hari</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#f8f5f2] text-xs text-[#746b67]">
                <tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3 text-right">Cash</th><th class="px-5 py-3 text-right">QRIS</th><th class="px-5 py-3 text-right">Transaksi</th><th class="px-5 py-3 text-right">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-[#eee8e3]">
                @forelse ($daily as $date => $summary)
                    <tr>
                        <td class="px-5 py-3 font-medium">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-3 text-right">Rp{{ number_format($summary['cash'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right">Rp{{ number_format($summary['qris'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right">{{ $summary['count'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold">Rp{{ number_format($summary['total'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-[#746b67]">Belum ada transaksi lunas pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="overflow-hidden rounded-2xl border border-[#e7dfd8] bg-white">
    <div class="border-b border-[#eee8e3] px-5 py-4"><h2 class="font-semibold">Riwayat transaksi lunas</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#f8f5f2] text-xs text-[#746b67]">
                <tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Antrean</th><th class="px-5 py-3">Pelanggan</th><th class="px-5 py-3">Nama Kasir</th><th class="px-5 py-3">Sumber</th><th class="px-5 py-3">Pembayaran</th><th class="px-5 py-3 text-right">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-[#eee8e3]">
                @forelse ($orders as $order)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3">{{ $order->queue_date->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 font-semibold">{{ $order->queue_number }}</td>
                        <td class="px-5 py-3">{{ $order->customer_name }}</td>
                        <td class="px-5 py-3">{{ $order->user?->name ?? "Belum ditetapkan" }}</td>
                        <td class="px-5 py-3">{{ $order->order_source === 'web' ? 'Website' : 'Kasir' }}</td>
                        <td class="px-5 py-3">{{ in_array($order->payment_method, ['cash_kasir']) ? 'Cash' : 'QRIS' }}</td>
                        <td class="whitespace-nowrap px-5 py-3 text-right font-semibold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-[#746b67]">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
