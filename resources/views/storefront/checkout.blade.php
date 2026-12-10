@extends('layouts.app')

@section('title', 'Checkout - Mie Siko')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#762b36] hover:underline">
        <span>←</span><span>Kembali ke keranjang</span>
    </a>
    <div class="mt-4 overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-sm">
        <div class="border-b border-[#f0e9e2] bg-[#fcfaf8] px-6 py-5 sm:px-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Langkah 2 dari 2</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight">Informasi Pemesan</h1>
            <p class="mt-1 text-sm text-[#6d645f]">Isi data kontak untuk menerima nomor antrean dan struk pesanan. Tanpa perlu login.</p>
        </div>
        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5 p-6 sm:p-8">
            @csrf
            <div>
                <label for="customer_name" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Nama lengkap</label>
                <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="150" placeholder="Nama pemesan"
                    class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="customer_wa" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Nomor WhatsApp</label>
                    <input id="customer_wa" name="customer_wa" value="{{ old('customer_wa') }}" required maxlength="30" inputmode="tel" placeholder="0812xxxxxxxx"
                        class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                </div>
                <div>
                    <label for="customer_email" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Email (untuk struk)</label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" required maxlength="150" placeholder="email@contoh.com"
                        class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                </div>
            </div>
            <fieldset>
                <legend class="mb-3 text-sm font-semibold text-[#1e1918]">Pilih Metode Pembayaran</legend>
                <div class="space-y-2.5">
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-4 transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3]">
                        <input type="radio" name="payment_method" value="qris_app" checked class="mt-1 h-4 w-4 text-[#762b36] focus:ring-[#762b36]">
                        <span><strong class="block text-sm font-semibold text-[#1e1918]">QRIS Online</strong><small class="text-xs text-[#6d645f]">Scan QR langsung dan konfirmasi otomatis</small></span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-4 transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3]">
                        <input type="radio" name="payment_method" value="cash_kasir" class="mt-1 h-4 w-4 text-[#762b36] focus:ring-[#762b36]">
                        <span><strong class="block text-sm font-semibold text-[#1e1918]">Bayar di kasir — Tunai</strong><small class="text-xs text-[#6d645f]">Bayar tunai di kasir sebelum pesanan dimasak</small></span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-4 transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3]">
                        <input type="radio" name="payment_method" value="qris_kasir" class="mt-1 h-4 w-4 text-[#762b36] focus:ring-[#762b36]">
                        <span><strong class="block text-sm font-semibold text-[#1e1918]">Bayar di kasir — QRIS</strong><small class="text-xs text-[#6d645f]">Scan QRIS di meja kasir saat konfirmasi</small></span>
                    </label>
                </div>
            </fieldset>
            <button class="w-full rounded-xl bg-[#762b36] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a] focus:outline-none focus:ring-4 focus:ring-[#762b36]/20">Buat Pesanan Sekarang</button>
        </form>
    </div>
</div>
@endsection
