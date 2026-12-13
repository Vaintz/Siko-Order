@extends('layouts.app')

@section('title', 'Lacak Pesanan - Mie Siko')

@section('content')
@php
    $steps = ['pending' => 1, 'confirmed' => 2, 'cooking' => 3, 'ready' => 4, 'completed' => 5];
    $currentStep = $steps[$order->order_status] ?? 0;
@endphp
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-sm">
        <div class="bg-gradient-to-r from-[#762b36] to-[#5a1f28] px-6 py-7 text-white sm:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-100">Pelacakan Pesanan</p>
                    <h1 class="mt-1.5 text-3xl font-bold tracking-tight">Nomor antrean {{ $order->queue_number }}</h1>
                    <p class="mt-1.5 text-sm text-white/80">Simpan halaman ini untuk memantau status pesanan Anda secara berkala.</p>
                </div>
                <span class="rounded-2xl bg-white/15 px-4 py-2 text-sm font-bold tracking-wide backdrop-blur-xs">
                    {{ $order->payment_status === 'paid' ? 'LUNAS' : ($order->payment_status === 'waiting_verification' ? 'MENUNGGU VERIFIKASI' : 'BELUM DIBAYAR') }}
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @if ($currentStep > 0)
                <div class="mb-7 grid grid-cols-5 gap-2 text-center text-xs">
                    @foreach ([1 => 'Menunggu', 2 => 'Dikonfirmasi', 3 => 'Dimasak', 4 => 'Siap Diambil', 5 => 'Selesai'] as $num => $label)
                        <div class="rounded-xl px-2 py-2.5 {{ $currentStep >= $num ? 'bg-[#762b36] font-semibold text-white shadow-xs' : 'bg-[#f6f1eb] text-[#7d736d]' }}">
                            {{ $label }}
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-4 rounded-2xl border border-[#f0e9e2] bg-[#fcfaf8] p-5 sm:grid-cols-2">
                <div><p class="text-xs font-medium text-[#6d645f]">Nama pemesan</p><p class="mt-1 font-semibold">{{ $order->customer_name }}</p></div>
                <div>
                    <p class="text-xs font-medium text-[#6d645f]">Status pesanan</p>
                    <p class="mt-1 font-semibold {{ $order->order_status === 'ready' ? 'text-emerald-700' : 'text-[#1e1918]' }}">
                        {{ ['pending' => 'Menunggu konfirmasi kasir', 'confirmed' => 'Pesanan dikonfirmasi', 'cooking' => 'Sedang dimasak', 'ready' => 'Siap diambil', 'completed' => 'Pesanan selesai', 'cancelled' => 'Pesanan dibatalkan'][$order->order_status] ?? $order->order_status }}
                    </p>
                </div>
                <div><p class="text-xs font-medium text-[#6d645f]">Status pembayaran</p><p class="mt-1 font-semibold">{{ ['unpaid' => 'Belum dibayar', 'waiting_verification' => 'Menunggu verifikasi', 'paid' => 'Lunas'][$order->payment_status] ?? $order->payment_status }}</p></div>
                <div><p class="text-xs font-medium text-[#6d645f]">Total pembayaran</p><p class="mt-1 text-lg font-bold text-[#762b36] tabular-nums">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p></div>
            </div>

            @if ($order->payment_method === 'cash_kasir')
                <div class="mt-6 rounded-2xl border border-[#e7d8b8] bg-[#fff9eb] p-4 text-sm text-[#72531d]">
                    @if ($order->order_status === 'pending')
                        <p class="font-bold">Pesanan menunggu konfirmasi kasir</p>
                        <p class="mt-1">Pesanan Anda sudah diterima. Kami akan mulai memasak setelah kasir mengonfirmasi pesanan. Pembayaran dilakukan saat mengambil pesanan.</p>
                    @elseif ($order->order_status === 'confirmed')
                        <p class="font-bold">Pesanan sudah dikonfirmasi</p>
                        <p class="mt-1">Pesanan akan mulai dimasak. Pembayaran dilakukan di kasir saat mengambil pesanan.</p>
                    @elseif ($order->order_status === 'ready')
                        <p class="font-bold">Pesanan siap, menunggu pembayaran</p>
                        <p class="mt-1">Silakan bayar tunai atau QRIS di kasir sebelum pesanan diserahkan.</p>
                    @elseif ($order->order_status !== 'completed')
                        <p class="font-bold">Pesanan sedang disiapkan</p>
                        <p class="mt-1">Pesanan sudah dikonfirmasi dan sedang dimasak. Pembayaran dilakukan di kasir saat mengambil pesanan.</p>
                    @endif
                </div>
            @endif

            @if ($order->payment_method === 'qris_app')
                <section class="mt-6 rounded-2xl border border-[#ebe3db] bg-[#fcfaf8] p-5 sm:p-6">
                    <h2 class="text-base font-bold">Pembayaran QRIS</h2>
                    @if ($qrisPayload)
                        <p class="mt-1.5 text-sm text-[#6d645f]">Pindai kode QR di bawah melalui aplikasi pembayaran. Pastikan nominal sesuai total pesanan.</p>
                        <div class="mx-auto mt-5 flex max-w-xs justify-center rounded-2xl border border-[#ebe3db] bg-white p-4 shadow-xs">
                            <div id="qris-code" aria-label="QRIS pembayaran pesanan"></div>
                        </div>
                        <p class="mt-3 text-center text-2xl font-bold text-[#762b36] tabular-nums">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <p class="mt-1 break-all text-center text-xs text-[#8c827b]">QRIS dibuat untuk pesanan {{ $order->queue_number }}</p>
                        <p class="mt-4 text-center text-xs text-[#6d645f]">Status pembayaran akan diperbarui otomatis setelah transaksi berhasil.</p>
                        @if (str_contains(config('services.midtrans.base_url'), 'sandbox') && $order->midtrans_qr_url)
                            <div class="mt-4 rounded-xl border border-[#e5dcd3] bg-white p-3.5 text-xs">
                                <p class="font-semibold text-[#1e1918]">Pengujian Sandbox</p>
                                <p class="mt-1 text-[#6d645f]">Buka QRIS Simulator, lalu salin URL gambar QRIS di bawah ke simulator.</p>
                                <a class="mt-2 block break-all text-[#762b36] underline" href="{{ $order->midtrans_qr_url }}" target="_blank" rel="noopener">{{ $order->midtrans_qr_url }}</a>
                                <a class="mt-2.5 inline-flex font-semibold text-[#762b36] underline" href="https://simulator.sandbox.midtrans.com/v2/qris/index" target="_blank" rel="noopener">Buka QRIS Simulator Midtrans</a>
                            </div>
                        @endif
                    @elseif ($qrisError)
                        <p class="mt-2 text-sm text-red-700">{{ $qrisError }}</p>
                    @endif
                    @if ($order->payment_status === 'paid')
                        <p class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-sm font-medium text-emerald-800">Pembayaran berhasil diterima. Pesanan akan segera diproses oleh kasir.</p>
                    @elseif ($order->midtrans_expires_at)
                        <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-sm text-amber-800">Menunggu pembayaran QRIS. Batas pembayaran: {{ $order->midtrans_expires_at->format('d-m-Y H:i') }}.</p>
                    @endif
                </section>
                @push('scripts')
                    @if ($qrisPayload)
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', () => {
                                if (window.QRCode) {
                                    new QRCode(document.getElementById('qris-code'), {
                                        text: @json($qrisPayload),
                                        width: 240,
                                        height: 240,
                                        correctLevel: QRCode.CorrectLevel.M
                                    });
                                }
                            });
                        </script>
                    @endif
                @endpush
            @endif

            @if ($order->order_status === 'ready')
                <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-center">
                    <p class="text-lg font-bold text-emerald-800">Pesanan {{ $order->queue_number }} siap diambil</p>
                    <p class="mt-1 text-sm text-emerald-700">Silakan tunjukkan nomor antrean ini kepada kasir saat mengambil pesanan.</p>
                    @if ($order->payment_method === 'cash_kasir' && $order->payment_status !== 'paid')
                        <p class="mt-2 text-sm font-semibold text-emerald-800">Selesaikan pembayaran di kasir sebelum mengambil pesanan.</p>
                    @endif
                </div>
            @elseif ($order->order_status === 'completed')
                <div class="mt-6 rounded-2xl border border-[#ebe3db] bg-[#faf7f3] p-5 text-center">
                    <p class="font-bold">Pesanan sudah diselesaikan</p>
                    <p class="mt-1 text-sm text-[#6d645f]">Terima kasih telah memesan di Mie Siko.</p>
                </div>
            @endif

            <h2 class="mt-7 text-base font-bold">Rincian pesanan</h2>
            <div class="mt-3 divide-y divide-[#f0e9e2] rounded-2xl border border-[#f0e9e2] px-4">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-3 py-3.5 text-sm">
                        <div>
                            <p class="font-semibold">{{ $item->qty }} × {{ $item->variant->name }}</p>
                            <p class="mt-1 text-xs text-[#6d645f]">{{ $item->level->name }} · {{ collect($item->toppings_json)->pluck('name')->join(', ') ?: 'Tanpa topping' }}</p>
                        </div>
                        <p class="font-semibold tabular-nums">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-5 break-all text-xs text-[#8c827b]">Token pelacakan: {{ $order->order_token }}</p>
            <a href="{{ route('storefront.index') }}" class="mt-6 inline-flex rounded-xl bg-[#762b36] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Kembali ke Menu</a>
        </div>
    </div>
</div>
@if ($order->order_status !== 'completed' && $order->order_status !== 'cancelled')
    <script>
        window.setTimeout(() => window.location.reload(), 5000);
    </script>
@endif
@endsection
