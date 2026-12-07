@extends('layouts.app')

@section('title', 'Checkout - Mie Siko')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('cart.index') }}" class="text-sm font-medium text-[#762b36] hover:underline">← Kembali ke keranjang</a>
    <div class="mt-4 rounded-2xl border border-[#e7dfd8] bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-semibold">Informasi Pemesan</h1>
        <p class="mt-2 text-sm text-[#746b67]">Isi data untuk membuat pesanan. Tidak perlu membuat akun.</p>
        <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 space-y-5">
            @csrf
            <div><label for="customer_name" class="mb-2 block text-sm font-medium">Nama lengkap</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="150" class="w-full rounded-xl border border-[#ddd4ce] px-4 py-3"></div>
            <div><label for="customer_wa" class="mb-2 block text-sm font-medium">Nomor WhatsApp</label><input id="customer_wa" name="customer_wa" value="{{ old('customer_wa') }}" required maxlength="30" inputmode="tel" class="w-full rounded-xl border border-[#ddd4ce] px-4 py-3"></div>
            <div><label for="customer_email" class="mb-2 block text-sm font-medium">Email</label><input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" required maxlength="150" class="w-full rounded-xl border border-[#ddd4ce] px-4 py-3"></div>
            <fieldset>
                <legend class="mb-3 text-sm font-medium">Metode pembayaran</legend>
                <label class="mb-2 flex items-start gap-3 rounded-xl border border-[#e7dfd8] p-4"><input type="radio" name="payment_method" value="qris_app" checked class="mt-1"><span><strong class="block text-sm">QRIS online</strong><small class="text-[#746b67]">Pembayaran melalui QRIS (integrasi nominal pada tahap pembayaran)</small></span></label>
                <label class="mb-2 flex items-start gap-3 rounded-xl border border-[#e7dfd8] p-4"><input type="radio" name="payment_method" value="cash_kasir" class="mt-1"><span><strong class="block text-sm">Bayar di kasir — Tunai</strong><small class="text-[#746b67]">Lakukan pembayaran saat mengambil pesanan</small></span></label>
                <label class="flex items-start gap-3 rounded-xl border border-[#e7dfd8] p-4"><input type="radio" name="payment_method" value="qris_kasir" class="mt-1"><span><strong class="block text-sm">Bayar di kasir — QRIS</strong><small class="text-[#746b67]">Pembayaran QRIS saat mengambil pesanan</small></span></label>
            </fieldset>
            <button class="w-full rounded-xl bg-[#762b36] px-5 py-3 font-semibold text-white hover:bg-[#5e202a]">Buat Pesanan</button>
        </form>
    </div>
</div>
@endsection
