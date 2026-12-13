<article class="flex flex-col justify-between rounded-3xl border border-[#ebe3db] bg-white p-6 shadow-xs transition hover:border-[#dcd0c5] hover:shadow-sm">
    <div>
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-xl bg-[#762b36] px-3 py-1 text-xs font-bold tracking-wider text-white">{{ $order->queue_number }}</span>
                    <span class="rounded-lg bg-[#faf7f3] px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-[#5b524d]">{{ $order->order_source === 'web' ? 'Website' : 'Kasir' }}</span>
                    @if ($order->payment_method === 'cash_kasir')
                        <span class="rounded-xl border border-amber-300 bg-amber-100 px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wide text-amber-900">Bayar di Kasir</span>
                    @elseif ($order->payment_method === 'qris_app')
                        <span class="rounded-xl border border-sky-200 bg-sky-50 px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wide text-sky-800">QRIS Online</span>
                    @else
                        <span class="rounded-xl border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wide text-emerald-800">QRIS Kasir</span>
                    @endif
                </div>
                <h3 class="mt-2.5 text-lg font-bold text-[#1e1918]">{{ $order->customer_name }}</h3>
                <p class="mt-0.5 text-xs text-[#6d645f]">{{ $order->created_at->format('H:i') }} · {{ $order->user?->name ?? 'Belum ditangani' }}</p>
            </div>
            <div class="text-right">
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                    {{ $order->order_status === 'completed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : ($order->order_status === 'ready' ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200' : ($order->order_status === 'cooking' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' : 'bg-[#fdf4f3] text-[#762b36] ring-1 ring-[#762b36]/20')) }}">
                    {{ ['pending' => 'Menunggu konfirmasi', 'confirmed' => 'Dikonfirmasi', 'cooking' => 'Dimasak', 'ready' => 'Siap diambil', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$order->order_status] ?? $order->order_status }}
                </span>
                <p class="mt-2 text-xs font-extrabold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : ($order->payment_method === 'cash_kasir' ? 'text-amber-800' : 'text-sky-800') }}">
                    {{ ['paid' => 'LUNAS', 'waiting_verification' => 'Menunggu verifikasi', 'unpaid' => 'BELUM DIBAYAR'][$order->payment_status] ?? $order->payment_status }}
                </p>
            </div>
        </div>

        @if ($order->payment_method === 'cash_kasir' && $order->payment_status !== 'paid')
            <div class="mt-4 rounded-2xl border-2 border-amber-300 bg-amber-50 p-3.5 text-amber-950">
                @if ($order->order_status === 'pending')
                    <p class="text-sm font-black tracking-wide">MENUNGGU KONFIRMASI KASIR</p>
                    <p class="mt-1 text-xs font-medium">Pesanan belum mulai dimasak. Kasir perlu mengonfirmasi pesanan terlebih dahulu.</p>
                @elseif ($order->order_status === 'confirmed')
                    <p class="text-sm font-black tracking-wide">PESANAN SUDAH DIKONFIRMASI</p>
                    <p class="mt-1 text-xs font-medium">Lanjutkan dengan menekan Mulai Masak saat dapur siap memproses pesanan.</p>
                @elseif ($order->order_status === 'ready')
                    <p class="text-sm font-black tracking-wide">TAGIH PEMBAYARAN SEBELUM DISERAHKAN</p>
                    <p class="mt-1 text-xs font-medium">Pesanan sudah siap. Terima pembayaran tunai atau QRIS di kasir sebelum menyerahkan pesanan.</p>
                @else
                    <p class="text-sm font-black tracking-wide">BAYAR DI KASIR SAAT PENGAMBILAN</p>
                    <p class="mt-1 text-xs font-medium">Pesanan sedang disiapkan. Pembayaran dilakukan saat pelanggan mengambil pesanan.</p>
                @endif
            </div>
        @elseif ($order->payment_method === 'qris_app')
            <div class="mt-4 rounded-2xl border border-sky-200 bg-sky-50 p-3.5 text-sky-900">
                <p class="text-xs font-bold">PEMBAYARAN QRIS ONLINE</p>
                <p class="mt-1 text-xs">Status: {{ $order->payment_status === 'paid' ? 'Sudah lunas' : 'Menunggu pembayaran/verifikasi' }}</p>
            </div>
        @endif

        <div class="my-4 space-y-2.5 border-y border-[#f2ebe4] py-4">
            @foreach ($order->items as $item)
                <div class="flex items-start justify-between gap-3 text-sm">
                    <div>
                        <p class="font-semibold text-[#1e1918]">
                            <span class="mr-1 inline-flex rounded-md bg-[#faf7f3] px-1.5 py-0.5 text-xs font-bold text-[#762b36] tabular-nums">{{ $item->qty }}x</span>
                            {{ $item->variant->name }}
                        </p>
                        <p class="mt-0.5 text-xs text-[#6d645f]">{{ $item->level->name }}
                            @if (is_array($item->toppings_json) && count($item->toppings_json))
                                · {{ collect($item->toppings_json)->pluck('name')->filter()->implode(', ') }}
                            @endif
                        </p>
                        @if ($item->notes)
                            <p class="mt-1.5 rounded-lg border-l-2 border-amber-400 bg-amber-50/70 px-2.5 py-1 text-xs text-amber-950">Catatan: {{ $item->notes }}</p>
                        @endif
                    </div>
                    <span class="whitespace-nowrap font-semibold text-[#1e1918] tabular-nums">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#6d645f]">Total · {{ $order->payment_method === 'qris_app' ? 'QRIS Online' : ($order->payment_status === 'paid' ? (['qris_kasir' => 'QRIS Kasir', 'cash_kasir' => 'Tunai'][$order->payment_method] ?? 'Bayar di Kasir') : 'Bayar di Kasir') }}</p>
            <p class="mt-0.5 text-xl font-bold text-[#762b36] tabular-nums">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
            @if ($order->payment_proof)
                <a href="{{ route('orders.payment-proof.show', $order) }}" target="_blank" class="mt-1.5 inline-flex text-xs font-semibold text-[#762b36] underline">Lihat bukti pembayaran</a>
            @endif
        </div>
        <div class="flex flex-wrap justify-end gap-2">
            @if (in_array($order->order_status, ['cooking', 'ready', 'completed'], true))
                <a href="{{ route('orders.print-kitchen', $order) }}" target="_blank" class="rounded-xl border border-[#762b36]/40 bg-[#fdf4f3] px-3 py-2 text-xs font-semibold text-[#762b36] transition hover:bg-[#762b36] hover:text-white">Cetak Dapur</a>
            @endif
            @if ($order->payment_status === 'paid' || ($order->payment_method === 'cash_kasir' && $order->payment_status !== 'paid'))
                <a href="{{ route('orders.print-bill', $order) }}" target="_blank" class="rounded-xl border {{ $order->payment_method === 'cash_kasir' && $order->payment_status !== 'paid' ? 'border-amber-400 bg-amber-100 text-amber-950 hover:bg-amber-200' : 'border-[#e2d9d0] bg-white text-[#4a433f] hover:bg-[#faf7f3]' }} px-3 py-2 text-xs font-extrabold transition">{{ $order->payment_status === 'paid' ? 'Cetak Bill' : 'Cetak Tagihan' }}</a>
            @endif
            @if ($order->payment_status !== 'paid'
                && (($order->payment_method === 'cash_kasir' && $order->order_status === 'ready')
                    || ($order->payment_method === 'qris_app' && $order->payment_status === 'waiting_verification' && $order->order_status === 'pending')))
                <form method="POST" action="{{ route('orders.confirm-payment', $order) }}" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @if ($order->payment_method === 'cash_kasir')
                        <label class="sr-only" for="counter-payment-{{ $order->id }}">Metode pembayaran kasir</label>
                        <select id="counter-payment-{{ $order->id }}" name="counter_payment_method" required class="rounded-lg border border-[#e2d9d0] bg-white px-2.5 py-2 text-xs font-medium text-[#4a433f] focus:border-[#762b36] focus:outline-none">
                            <option value="cash_kasir">Tunai</option>
                            <option value="qris_kasir">QRIS</option>
                        </select>
                    @endif
                    <button class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-800">Konfirmasi bayar</button>
                </form>
            @endif
            @if ($order->order_status === 'pending' && ($order->payment_status === 'paid' || $order->payment_method === 'cash_kasir'))
                <form method="POST" action="{{ route('orders.status', [$order, 'confirmed']) }}">
                    @csrf
                    <button class="rounded-xl bg-[#762b36] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#5e202a]">Konfirmasi Pesanan</button>
                </form>
            @elseif ($order->order_status === 'confirmed')
                <form method="POST" action="{{ route('orders.status', [$order, 'cooking']) }}">
                    @csrf
                    <button class="rounded-xl bg-[#762b36] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#5e202a]">Mulai Masak</button>
                </form>
            @elseif ($order->order_status === 'cooking')
                <form method="POST" action="{{ route('orders.status', [$order, 'ready']) }}">
                    @csrf
                    <button class="rounded-xl bg-[#762b36] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#5e202a]">Siap diambil</button>
                </form>
            @elseif ($order->order_status === 'ready')
                @if ($order->payment_status === 'paid')
                    <form method="POST" action="{{ route('orders.status', [$order, 'completed']) }}">
                        @csrf
                        <button class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-800">Selesaikan</button>
                    </form>
                @else
                    <span class="rounded-xl bg-amber-50 px-3.5 py-2 text-xs font-semibold text-amber-800">Menunggu pembayaran</span>
                @endif
            @endif
        </div>
    </div>
</article>
