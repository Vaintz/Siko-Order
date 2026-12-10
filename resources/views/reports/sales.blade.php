@extends('layouts.app')

@section('title', 'Laporan Penjualan - Mie Siko')

@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Analisis transaksi</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#1e1918]">Laporan Penjualan</h1>
        <p class="mt-1.5 text-sm text-[#6d645f]">Pendapatan dihitung dari pesanan yang pembayarannya sudah dikonfirmasi lunas.</p>
    </div>
    <a href="{{ route('reports.sales.export', ['from' => $from, 'to' => $to]) }}" class="inline-flex items-center gap-2 rounded-xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        <span>Ekspor CSV (Excel)</span>
    </a>
</div>

<form method="GET" action="{{ route('reports.sales') }}" class="mb-7 flex flex-wrap items-end gap-3 rounded-3xl border border-[#ebe3db] bg-white p-5 shadow-xs">
    <div>
        <label for="from" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Dari tanggal</label>
        <input id="from" name="from" type="date" value="{{ $from }}" required class="rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2 text-sm outline-none focus:border-[#762b36] focus:bg-white">
    </div>
    <div>
        <label for="to" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Sampai tanggal</label>
        <input id="to" name="to" type="date" value="{{ $to }}" required class="rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2 text-sm outline-none focus:border-[#762b36] focus:bg-white">
    </div>
    <button class="rounded-xl border border-[#762b36]/40 bg-[#fdf4f3] px-4 py-2.5 text-sm font-semibold text-[#762b36] transition hover:bg-[#762b36] hover:text-white">Terapkan filter</button>
</form>

<div class="mb-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl border border-[#ebe3db] border-l-4 border-l-[#762b36] bg-white p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#6d645f]">Total pendapatan</p>
        <p class="mt-2.5 text-2xl font-bold text-[#762b36] tabular-nums">Rp{{ number_format($grandTotal, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-[#ebe3db] border-l-4 border-l-emerald-600 bg-white p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#6d645f]">Pembayaran Cash</p>
        <p class="mt-2.5 text-2xl font-bold text-[#1e1918] tabular-nums">Rp{{ number_format($cashTotal, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-[#ebe3db] border-l-4 border-l-sky-600 bg-white p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#6d645f]">Pembayaran QRIS</p>
        <p class="mt-2.5 text-2xl font-bold text-[#1e1918] tabular-nums">Rp{{ number_format($qrisTotal, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-[#ebe3db] border-l-4 border-l-amber-500 bg-white p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#6d645f]">Transaksi lunas</p>
        <p class="mt-2.5 text-2xl font-bold text-[#1e1918] tabular-nums">{{ $orders->count() }}</p>
    </div>
</div>

<section class="mb-7 overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-xs">
    <div class="border-b border-[#f0e9e2] bg-[#fcfaf8] px-6 py-4"><h2 class="font-bold text-[#1e1918]">Ringkasan per hari</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#f0e9e2] bg-[#fcfaf8] text-xs font-semibold uppercase tracking-wider text-[#6d645f]">
                <tr><th class="px-6 py-3.5">Tanggal</th><th class="px-6 py-3.5 text-right">Cash</th><th class="px-6 py-3.5 text-right">QRIS</th><th class="px-6 py-3.5 text-right">Transaksi</th><th class="px-6 py-3.5 text-right">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-[#f2ebe4]">
                @forelse ($daily as $date => $summary)
                    <tr class="transition hover:bg-[#fcfaf8]">
                        <td class="px-6 py-3.5 font-semibold text-[#1e1918]">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y') }}</td>
                        <td class="px-6 py-3.5 text-right tabular-nums">Rp{{ number_format($summary['cash'], 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-right tabular-nums">Rp{{ number_format($summary['qris'], 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-right tabular-nums">{{ $summary['count'] }}</td>
                        <td class="px-6 py-3.5 text-right font-bold text-[#762b36] tabular-nums">Rp{{ number_format($summary['total'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-[#6d645f]">Belum ada transaksi lunas pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-xs">
    <div class="border-b border-[#f0e9e2] bg-[#fcfaf8] px-6 py-4"><h2 class="font-bold text-[#1e1918]">Riwayat transaksi lunas</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#f0e9e2] bg-[#fcfaf8] text-xs font-semibold uppercase tracking-wider text-[#6d645f]">
                <tr><th class="px-6 py-3.5">Tanggal</th><th class="px-6 py-3.5">Antrean</th><th class="px-6 py-3.5">Pelanggan</th><th class="px-6 py-3.5">Nama Kasir</th><th class="px-6 py-3.5">Sumber</th><th class="px-6 py-3.5">Pembayaran</th><th class="px-6 py-3.5 text-right">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-[#f2ebe4]">
                @forelse ($orders as $order)
                    <tr class="transition hover:bg-[#fcfaf8]">
                        <td class="whitespace-nowrap px-6 py-3.5 text-[#6d645f]">{{ $order->queue_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-3.5"><span class="rounded-lg bg-[#fdf4f3] px-2.5 py-1 text-xs font-bold text-[#762b36]">{{ $order->queue_number }}</span></td>
                        <td class="px-6 py-3.5 font-medium">{{ $order->customer_name }}</td>
                        <td class="px-6 py-3.5 text-[#4a433f]">{{ $order->user?->name ?? "Belum ditetapkan" }}</td>
                        <td class="px-6 py-3.5">{{ $order->order_source === 'web' ? 'Website' : 'Kasir' }}</td>
                        <td class="px-6 py-3.5">{{ in_array($order->payment_method, ['cash_kasir']) ? 'Cash' : 'QRIS' }}</td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-right font-bold text-[#1e1918] tabular-nums">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-[#6d645f]">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
