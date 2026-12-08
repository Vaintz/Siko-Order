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
            <div>
                <p class="text-xs text-[#746b67]">Status pesanan</p>
                <p class="mt-1 font-semibold {{ $order->order_status === 'ready' ? 'text-green-700' : 'text-[#211d1d]' }}">
                    {{ ['pending' => 'Menunggu diproses', 'cooking' => 'Sedang dimasak', 'ready' => 'Siap diambil', 'completed' => 'Pesanan selesai', 'cancelled' => 'Pesanan dibatalkan'][$order->order_status] ?? $order->order_status }}
                </p>
            </div>
            <div><p class="text-xs text-[#746b67]">Status pembayaran</p><p class="mt-1 font-semibold">{{ ['unpaid' => 'Belum dibayar', 'waiting_verification' => 'Menunggu verifikasi', 'paid' => 'Lunas'][$order->payment_status] ?? $order->payment_status }}</p></div>
            <div><p class="text-xs text-[#746b67]">Total</p><p class="mt-1 font-semibold text-[#762b36]">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p></div>
        </div>

        @if ($order->payment_method === 'qris_app')
            <section class="mt-7 rounded-2xl border border-[#e7dfd8] p-5">
                <h2 class="font-semibold">Pembayaran QRIS</h2>
                @if ($qrisPayload)
                    <p class="mt-2 text-sm text-[#746b67]">Pindai QR berikut melalui aplikasi pembayaran. Pastikan nominal sesuai total pesanan.</p>
                    <div class="mx-auto mt-4 flex max-w-xs justify-center rounded-xl bg-white p-3">
                        <div id="qris-code" aria-label="QRIS pembayaran pesanan"></div>
                    </div>
                    <p class="mt-3 text-center text-xl font-bold text-[#762b36]">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    <p class="mt-1 break-all text-center text-xs text-[#8a817c]">QRIS dibuat untuk pesanan {{ $order->queue_number }}</p>
                    <p class="mt-4 text-center text-sm text-[#746b67]">Setelah pembayaran berhasil, status pesanan akan diperbarui otomatis. Tidak perlu mengunggah bukti pembayaran.</p>
                    @if (str_contains(config('services.midtrans.base_url'), 'sandbox') && $order->midtrans_qr_url)
                        <div class="mt-4 rounded-xl bg-[#f8f5f2] p-3 text-sm">
                            <p class="font-semibold">Pengujian Sandbox</p>
                            <p class="mt-1 text-[#746b67]">Buka QRIS Simulator, lalu salin URL gambar QRIS di bawah ke simulator.</p>
                            <a class="mt-2 block break-all text-xs text-[#762b36] underline" href="{{ $order->midtrans_qr_url }}" target="_blank" rel="noopener">{{ $order->midtrans_qr_url }}</a>
                            <a class="mt-3 inline-flex font-semibold text-[#762b36] underline" href="https://simulator.sandbox.midtrans.com/openapi/qris/index" target="_blank" rel="noopener">Buka QRIS Simulator Midtrans</a>
                        </div>
                    @endif
                @elseif ($qrisError)
                    <p class="mt-2 text-sm text-red-700">{{ $qrisError }}</p>
                @endif
                @if ($order->payment_status === 'paid')
                    <p class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-800">Pembayaran berhasil diterima. Pesanan akan segera diproses oleh kasir.</p>
                @elseif ($order->midtrans_expires_at)
                    <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Menunggu pembayaran QRIS. Batas pembayaran: {{ $order->midtrans_expires_at->format('d-m-Y H:i') }}.</p>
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
            <div class="mt-6 rounded-2xl border border-green-200 bg-green-50 p-5 text-center">
                <p class="text-lg font-bold text-green-800">Pesanan {{ $order->queue_number }} siap diambil</p>
                <p class="mt-1 text-sm text-green-700">Silakan tunjukkan nomor antrean ini kepada kasir saat mengambil pesanan.</p>
            </div>
        @elseif ($order->order_status === 'completed')
            <div class="mt-6 rounded-2xl border border-[#e7dfd8] bg-[#f8f5f2] p-5 text-center">
                <p class="font-bold">Pesanan sudah diselesaikan</p>
                <p class="mt-1 text-sm text-[#746b67]">Terima kasih telah memesan di Mie Siko.</p>
            </div>
        @endif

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
@if ($order->order_status !== 'completed' && $order->order_status !== 'cancelled')
    <script>
        window.setTimeout(() => window.location.reload(), 5000);
    </script>
@endif
@endsection
