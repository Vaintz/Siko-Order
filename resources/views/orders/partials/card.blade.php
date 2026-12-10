<article class="rounded-2xl border border-[#e7dfd8] bg-white p-5 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#762b36]">{{ $order->queue_number }}</p>
            <h3 class="mt-1 text-lg font-semibold">{{ $order->customer_name }}</h3>
            <p class="mt-1 text-xs text-[#746b67]">{{ $order->created_at->format('H:i') }} · {{ $order->order_source === 'web' ? 'Pesanan Website' : 'Pesanan Kasir' }} · {{ $order->user?->name ?? 'Belum ditangani' }}</p>
        </div>
        <div class="text-right">
            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                {{ $order->order_status === 'completed' ? 'bg-green-50 text-green-700' : ($order->order_status === 'ready' ? 'bg-blue-50 text-blue-700' : ($order->order_status === 'cooking' ? 'bg-amber-50 text-amber-700' : 'bg-[#f4e9e8] text-[#762b36]')) }}">
                {{ ['pending' => 'Menunggu', 'cooking' => 'Dimasak', 'ready' => 'Siap diambil', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$order->order_status] ?? $order->order_status }}
            </span>
            <p class="mt-2 text-xs font-medium {{ $order->payment_status === 'paid' ? 'text-green-700' : 'text-red-700' }}">
                {{ ['paid' => 'Lunas', 'waiting_verification' => 'Menunggu verifikasi', 'unpaid' => 'Belum dibayar'][$order->payment_status] ?? $order->payment_status }}
            </p>
        </div>
    </div>

    <div class="my-4 space-y-2 border-y border-[#f0ebe7] py-4">
        @foreach ($order->items as $item)
            <div class="flex justify-between gap-3 text-sm">
                <div>
                    <p class="font-medium">{{ $item->qty }}x {{ $item->variant->name }}</p>
                    <p class="text-xs text-[#746b67]">{{ $item->level->name }}
                        @if (is_array($item->toppings_json) && count($item->toppings_json))
                            · {{ collect($item->toppings_json)->pluck('name')->filter()->implode(', ') }}
                        @endif
                    </p>
                    @if ($item->notes)
                        <p class="mt-1 text-xs italic text-[#746b67]">Catatan: {{ $item->notes }}</p>
                    @endif
                </div>
                <span class="whitespace-nowrap font-medium">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs text-[#746b67]">Total pesanan</p>
            <p class="text-lg font-bold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-[#746b67]">{{ ['qris_app' => 'QRIS Website', 'qris_kasir' => 'QRIS Kasir', 'cash_kasir' => 'Tunai'][$order->payment_method] ?? $order->payment_method }}</p>
            @if ($order->payment_proof)
                <a href="{{ route('orders.payment-proof.show', $order) }}" target="_blank" class="mt-2 inline-flex text-xs font-semibold text-[#762b36] underline">Lihat bukti pembayaran</a>
            @endif
        </div>
        <div class="flex flex-wrap justify-end gap-2">
            @if ($order->payment_status === 'paid')
                <a href="{{ route('orders.print-kitchen', $order) }}" target="_blank" class="rounded-lg border border-[#762b36] px-3 py-2 text-xs font-semibold text-[#762b36]">Cetak Dapur</a>
                <a href="{{ route('orders.print-bill', $order) }}" target="_blank" class="rounded-lg border border-[#ddd4ce] px-3 py-2 text-xs font-semibold">Cetak Bill</a>
            @endif
            @if ($order->order_status === 'pending' && $order->payment_status !== 'paid' && ($order->payment_method !== 'qris_app' || $order->payment_status === 'waiting_verification'))
                <form method="POST" action="{{ route('orders.confirm-payment', $order) }}">
                    @csrf
                    <button class="rounded-lg bg-green-700 px-3 py-2 text-xs font-semibold text-white hover:bg-green-800">Konfirmasi bayar</button>
                </form>
            @endif
            @if ($order->order_status === 'pending' && $order->payment_status === 'paid')
                <form method="POST" action="{{ route('orders.status', [$order, 'cooking']) }}">
                    @csrf
                    <button class="rounded-lg bg-[#762b36] px-3 py-2 text-xs font-semibold text-white hover:bg-[#5e202a]">Mulai masak</button>
                </form>
            @elseif ($order->order_status === 'cooking')
                <form method="POST" action="{{ route('orders.status', [$order, 'ready']) }}">
                    @csrf
                    <button class="rounded-lg bg-[#762b36] px-3 py-2 text-xs font-semibold text-white hover:bg-[#5e202a]">Siap diambil</button>
                </form>
            @elseif ($order->order_status === 'ready')
                <form method="POST" action="{{ route('orders.status', [$order, 'completed']) }}">
                    @csrf
                    <button style="background-color: #15803d; color: #ffffff; border: 1px solid #15803d;" class="rounded-lg px-3 py-2 text-xs font-semibold hover:brightness-90">Selesaikan</button>
                </form>
            @endif
        </div>
    </div>
</article>
