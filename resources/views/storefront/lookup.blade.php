@extends('layouts.app')

@section('title', 'Lacak Pesanan - Mie Siko')

@section('content')
<div class="mx-auto max-w-xl">
    <div class="overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-sm">
        <div class="bg-gradient-to-r from-[#762b36] to-[#5a1f28] px-6 py-7 text-white sm:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-100">Mie Siko</p>
            <h1 class="mt-1.5 text-2xl font-bold">Lacak Pesanan</h1>
            <p class="mt-2 text-sm text-white/80">Masukkan nomor antrean dan nomor WhatsApp yang digunakan saat checkout.</p>
        </div>
        <form method="POST" action="{{ route('orders.lookup.submit') }}" class="space-y-5 p-6 sm:p-8">
            @csrf
            <div>
                <label for="queue_number" class="mb-1.5 block text-sm font-semibold">Nomor antrean</label>
                <input id="queue_number" name="queue_number" value="{{ old('queue_number') }}" required maxlength="20" placeholder="Contoh: MS-001" class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm uppercase outline-none focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
            </div>
            <div>
                <label for="customer_wa" class="mb-1.5 block text-sm font-semibold">Nomor WhatsApp</label>
                <input id="customer_wa" name="customer_wa" value="{{ old('customer_wa') }}" required maxlength="30" inputmode="tel" placeholder="Nomor WhatsApp saat checkout" class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
            </div>
            @error('lookup')
                <p class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $message }}</p>
            @enderror
            <button class="w-full rounded-xl bg-[#762b36] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Cari Pesanan</button>
            <a href="{{ route('storefront.index') }}" class="block text-center text-sm font-semibold text-[#762b36] hover:underline">Kembali ke Menu</a>
        </form>
    </div>
</div>
@endsection
