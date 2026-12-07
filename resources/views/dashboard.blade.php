@extends('layouts.app')

@section('title', 'Dashboard Kasir - Mie Siko')

@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm font-medium text-[#762b36]">Panel operasional</p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight">Antrean Pesanan</h1>
        <p class="mt-2 text-sm text-[#746b67]">Pantau pesanan hari ini dan perbarui proses pelayanan.</p>
    </div>
    <div class="rounded-xl border border-[#e7dfd8] bg-white px-4 py-3 text-sm">
        <span class="text-[#746b67]">Tanggal operasional</span>
        <p class="mt-1 font-semibold">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
</div>

<div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ([
        ['label' => 'Menunggu', 'status' => 'pending'],
        ['label' => 'Dimasak', 'status' => 'cooking'],
        ['label' => 'Siap diambil', 'status' => 'ready'],
        ['label' => 'Selesai', 'status' => 'completed'],
    ] as $summary)
        <div class="rounded-2xl border border-[#e7dfd8] bg-white p-4">
            <p class="text-sm text-[#746b67]">{{ $summary['label'] }}</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ $orders->where('order_status', $summary['status'])->count() }}</p>
        </div>
    @endforeach
</div>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-3">
        <h2 class="text-lg font-semibold">Daftar pesanan hari ini</h2>
        <a href="{{ route('pos.create') }}" class="rounded-xl bg-[#762b36] px-4 py-2 text-sm font-semibold text-white hover:bg-[#5e202a]">+ Pesanan langsung (POS)</a>
    </div>
    <p class="text-xs text-[#746b67]">Pembaruan otomatis setiap 5 detik</p>
</div>

<div id="orders-board" class="grid gap-4 lg:grid-cols-2">
    @forelse ($orders as $order)
        @include('orders.partials.card', ['order' => $order])
    @empty
        <div class="rounded-2xl border border-dashed border-[#d9cec7] bg-white px-6 py-12 text-center lg:col-span-2">
            <p class="font-semibold">Belum ada pesanan hari ini</p>
            <p class="mt-2 text-sm text-[#746b67]">Pesanan dari website akan muncul otomatis di halaman ini.</p>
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
