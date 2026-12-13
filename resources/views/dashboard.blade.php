@extends('layouts.app')

@section('title', 'Dashboard Kasir - Mie Siko')

@section('content')
@if (session('print_kitchen_url'))
    <div id="kitchen-preview-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-[#1e1918]/55 p-4 backdrop-blur-[2px]">
        <div class="w-full max-w-md overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-2xl">
            <div class="flex items-center justify-between gap-3 border-b border-[#f0e9e2] bg-[#fcfaf8] px-5 py-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-emerald-700">Pembayaran Lunas</p>
                    <h2 class="mt-0.5 text-lg font-bold text-[#1e1918]">Preview Tiket Dapur {{ session('print_kitchen_queue') }}</h2>
                </div>
                <button type="button" onclick="document.getElementById('kitchen-preview-modal').remove()" class="rounded-xl border border-[#e2d9d0] bg-white px-3 py-1.5 text-xs font-semibold text-[#4a433f] transition hover:bg-[#faf7f3]">Tutup</button>
            </div>
            <div class="p-5">
                <iframe id="kitchen-preview-frame" src="{{ session('print_kitchen_url') }}" class="h-96 w-full rounded-2xl border border-[#ebe3db] bg-white"></iframe>
                <div class="mt-4 flex flex-wrap justify-end gap-2">
                    <a href="{{ session('print_kitchen_url') }}" target="_blank" class="rounded-xl border border-[#e2d9d0] px-4 py-2.5 text-sm font-semibold text-[#4a433f] transition hover:bg-[#faf7f3]">Buka di Tab Baru</a>
                    <button type="button" onclick="const frame = document.getElementById('kitchen-preview-frame'); if (frame && frame.contentWindow) { frame.contentWindow.print(); }" class="rounded-xl bg-[#762b36] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Cetak Tiket Dapur</button>
                </div>
            </div>
        </div>
    </div>
@endif
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Panel operasional</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#1e1918]">Antrean Pesanan</h1>
        <p class="mt-1.5 text-sm text-[#6d645f]">Pantau pesanan hari ini dan perbarui tahapan dapur secara real-time.</p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
        <div class="rounded-2xl border border-[#ebe3db] bg-white px-4 py-3 text-sm shadow-xs">
            <span class="text-xs text-[#6d645f]">Tanggal operasional</span>
            <p class="mt-0.5 font-semibold text-[#1e1918]">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('pos.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#762b36] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Pesanan Langsung (POS)</span>
        </a>
    </div>
</div>

<div class="mb-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    @foreach ([
        ['label' => 'Menunggu konfirmasi', 'status' => 'pending', 'accent' => 'border-l-[#762b36]', 'pill' => 'bg-[#fdf4f3] text-[#762b36]'],
        ['label' => 'Dikonfirmasi', 'status' => 'confirmed', 'accent' => 'border-l-violet-500', 'pill' => 'bg-violet-50 text-violet-700'],
        ['label' => 'Dimasak', 'status' => 'cooking', 'accent' => 'border-l-amber-500', 'pill' => 'bg-amber-50 text-amber-700'],
        ['label' => 'Siap diambil', 'status' => 'ready', 'accent' => 'border-l-sky-500', 'pill' => 'bg-sky-50 text-sky-700'],
        ['label' => 'Selesai', 'status' => 'completed', 'accent' => 'border-l-emerald-600', 'pill' => 'bg-emerald-50 text-emerald-700'],
    ] as $summary)
        <div class="rounded-2xl border border-[#ebe3db] border-l-4 {{ $summary['accent'] }} bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#6d645f]">{{ $summary['label'] }}</p>
                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $summary['pill'] }}">Hari ini</span>
            </div>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#1e1918] tabular-nums">{{ $orders->where('order_status', $summary['status'])->count() }}</p>
        </div>
    @endforeach
</div>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-bold text-[#1e1918]">Daftar pesanan hari ini</h2>
    <span class="inline-flex items-center gap-2 rounded-full border border-[#ebe3db] bg-white px-3.5 py-1.5 text-xs font-medium text-[#6d645f]">
        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
        <span>Live · Pembaruan otomatis tiap 5 detik</span>
    </span>
</div>

<div id="orders-board" class="grid gap-5 lg:grid-cols-2">
    @forelse ($orders as $order)
        @include('orders.partials.card', ['order' => $order])
    @empty
        <div class="rounded-3xl border border-dashed border-[#dfd5cc] bg-white px-6 py-14 text-center lg:col-span-2">
            <p class="text-base font-semibold text-[#1e1918]">Belum ada pesanan hari ini</p>
            <p class="mt-1.5 text-sm text-[#6d645f]">Pesanan online maupun Walk-In dari POS akan muncul otomatis di papan antrean ini.</p>
        </div>
    @endforelse
</div>

<script>
(() => {
    let latestOrderId = {{ $latestOrderId }};
    let latestOrderUpdatedAt = @json($latestOrderUpdate);
    const pollUrl = @json(route('dashboard.poll'));

    const notify = () => {
        try {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (!AudioContextClass) return;
            const audio = new AudioContextClass();
            const oscillator = audio.createOscillator();
            const gain = audio.createGain();
            oscillator.connect(gain);
            gain.connect(audio.destination);
            oscillator.type = 'sine';
            oscillator.frequency.value = 880;
            gain.gain.setValueAtTime(0.0001, audio.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.18, audio.currentTime + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.0001, audio.currentTime + 0.35);
            oscillator.start();
            oscillator.stop(audio.currentTime + 0.36);
            oscillator.onended = () => audio.close();
        } catch (error) {
            // Browser may block audio until the user interacts with the page.
        }
    };

    window.setInterval(async () => {
        if (document.hidden) return;
        try {
            const response = await fetch(pollUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                cache: 'no-store',
            });
            if (!response.ok) return;
            const data = await response.json();
            if (data.latest_order_id > latestOrderId) {
                notify();
                window.location.reload();
                return;
            }
            if (data.latest_order_updated_at && data.latest_order_updated_at !== latestOrderUpdatedAt) {
                window.location.reload();
            }
        } catch (error) {
            // Retry automatically on the next polling cycle.
        }
    }, 5000);
})();
</script>
@endsection
