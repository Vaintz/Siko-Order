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
            <div><p class="text-xs text-[#746b67]">Status pesanan</p><p class="mt-1 font-semibold capitalize">{{ $order->order_status }}</p></div>
            <div><p class="text-xs text-[#746b67]">Status pembayaran</p><p class="mt-1 font-semibold">{{ ['unpaid' => 'Belum dibayar', 'waiting_verification' => 'Menunggu verifikasi', 'paid' => 'Lunas'][$order->payment_status] ?? $order->payment_status }}</p></div>
            <div><p class="text-xs text-[#746b67]">Total</p><p class="mt-1 font-semibold text-[#762b36]">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p></div>
        </div>

        @if ($order->payment_method === 'qris_app' && $order->payment_status !== 'paid')
            <section class="mt-7 rounded-2xl border border-[#e7dfd8] p-5">
                <h2 class="font-semibold">Pembayaran QRIS</h2>
                @if ($qrisPayload)
                    <p class="mt-2 text-sm text-[#746b67]">Pindai QR berikut melalui aplikasi pembayaran. Pastikan nominal sesuai total pesanan.</p>
                    <div class="mx-auto mt-4 flex max-w-xs justify-center rounded-xl bg-white p-3">
                        <div id="qris-code" aria-label="QRIS pembayaran pesanan"></div>
                    </div>
                    <p class="mt-3 text-center text-xl font-bold text-[#762b36]">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    <p class="mt-1 break-all text-center text-xs text-[#8a817c]">QRIS dibuat untuk pesanan {{ $order->queue_number }}</p>
                    <form method="POST" action="{{ route('orders.payment-proof.store', $order->order_token) }}" enctype="multipart/form-data" class="mt-6 space-y-3">
                        @csrf
                        <label for="payment_proof" class="block text-sm font-medium">Unggah bukti pembayaran (JPG, PNG, WEBP; maks. 5 MB)</label>
                        <input id="payment_proof" name="payment_proof" type="file" accept="image/jpeg,image/png,image/webp" required class="block w-full rounded-xl border border-[#ddd4ce] p-3 text-sm">
                        <button class="w-full rounded-xl bg-[#762b36] px-5 py-3 text-sm font-semibold text-white hover:bg-[#5e202a]">Kirim bukti pembayaran</button>
                    </form>
                @elseif ($qrisError)
                    <p class="mt-2 text-sm text-red-700">{{ $qrisError }}</p>
                @endif
                @if ($order->payment_status === 'waiting_verification')
                    <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Bukti pembayaran sudah diterima. Pesanan akan diproses setelah kasir memverifikasi pembayaran.</p>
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
@endsection
