@extends('layouts.app')

@section('title', 'Keranjang - Mie Siko')

@section('content')
<div class="mx-auto max-w-5xl">
    <div class="mt-4 flex flex-wrap items-end justify-between gap-2">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Langkah 1 dari 2</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">Keranjang Pesanan</h1>
        </div>
        @if ($rows->isNotEmpty())
            <p class="text-sm text-[#6d645f]">{{ $rows->sum('qty') }} porsi dipilih</p>
        @endif
    </div>

    @if ($rows->isEmpty())
        <div class="mt-6 rounded-3xl border border-dashed border-[#dfd5cc] bg-white p-12 text-center shadow-xs">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fdf4f3] text-[#762b36]">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <p class="mt-4 text-lg font-semibold">Keranjang masih kosong</p>
            <p class="mt-1 text-sm text-[#6d645f]">Pilih varian mie dan level pedas favoritmu untuk mulai memesan.</p>
            <a href="{{ route('storefront.index') }}" class="mt-5 inline-flex rounded-xl bg-[#762b36] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Pilih Menu</a>
        </div>
    @else
        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_320px] lg:items-start">
            <div class="space-y-4">
                @foreach ($rows as $row)
                    <article class="rounded-2xl border border-[#ebe3db] bg-white p-5 shadow-xs transition hover:border-[#d9cec4]">
                        @if ($row['variant']->image_path)
                            <img src="{{ asset('storage/'.$row['variant']->image_path) }}" alt="{{ $row['variant']->name }}" class="mb-4 h-36 w-full rounded-xl object-cover">
                        @endif
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-[#1e1918]">{{ $row['variant']->name }}</h2>
                                <div class="mt-1.5 flex flex-wrap gap-1.5 text-xs">
                                    <span class="rounded-full bg-[#fdf4f3] px-2.5 py-1 font-medium text-[#762b36]">{{ $row['level']->name }}</span>
                                    <span class="rounded-full bg-[#faf7f3] px-2.5 py-1 text-[#5b524d]">{{ $row['toppings']->pluck('name')->join(', ') ?: 'Tanpa topping' }}</span>
                                </div>
                                @if ($row['notes'])
                                    <p class="mt-2.5 rounded-lg border-l-2 border-amber-400 bg-amber-50/70 px-3 py-1.5 text-xs text-amber-950">Catatan: {{ $row['notes'] }}</p>
                                @endif
                                <p class="mt-2.5 text-xs text-[#6d645f] tabular-nums">Rp{{ number_format($row['unit_price'], 0, ',', '.') }} × {{ $row['qty'] }}</p>
                            </div>
                            <p class="text-lg font-bold text-[#762b36] tabular-nums">Rp{{ number_format($row['subtotal'], 0, ',', '.') }}</p>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#f3ede6] pt-3.5">
                            <form method="POST" action="{{ route('cart.update', $row['key']) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="qty" min="1" max="50" value="{{ $row['qty'] }}" class="w-20 rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3 py-1.5 text-sm font-semibold tabular-nums outline-none focus:border-[#762b36]">
                                <button class="rounded-xl border border-[#762b36]/30 px-3 py-1.5 text-xs font-semibold text-[#762b36] transition hover:bg-[#fdf4f3]">Ubah jumlah</button>
                            </form>
                            <form method="POST" action="{{ route('cart.destroy', $row['key']) }}">
                                @csrf @method('DELETE')
                                <button class="rounded-xl px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            <aside class="rounded-3xl border border-[#ebe3db] bg-white p-6 shadow-sm lg:sticky lg:top-24">
                <h2 class="text-base font-bold">Ringkasan Belanja</h2>
                <div class="mt-4 space-y-2 border-b border-[#f0e9e2] pb-4 text-sm">
                    <div class="flex justify-between text-[#6d645f]"><span>Total item</span><span class="font-semibold text-[#1e1918] tabular-nums">{{ $rows->sum('qty') }} porsi</span></div>
                    <div class="flex justify-between text-[#6d645f]"><span>Layanan</span><span class="font-semibold text-[#1e1918]">Take Away</span></div>
                </div>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-sm font-semibold text-[#4a433f]">Total Bayar</span>
                    <span class="text-2xl font-bold text-[#762b36] tabular-nums">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('storefront.index') }}" class="mt-6 block w-full rounded-xl border border-[#762b36] bg-white px-5 py-3 text-center text-sm font-semibold text-[#762b36] shadow-sm transition hover:bg-[#fdf4f3]">Tambah Pesanan</a>
                <a href="{{ route('checkout.create') }}" class="mt-3 block w-full rounded-xl bg-[#762b36] px-5 py-3.5 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Lanjut Checkout</a>
            </aside>
        </div>
    @endif
</div>
@endsection
