@extends('layouts.app')

@section('title', 'Manajemen Menu - Mie Siko')

@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Katalog produk</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#1e1918]">Manajemen Menu</h1>
        <p class="mt-1.5 text-sm text-[#6d645f]">Kelola varian mie, level pedas, dan topping Mie Siko.</p>
    </div>
    <span class="rounded-full border border-[#ebe3db] bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#762b36]">{{ auth()->user()->role }}</span>
</div>

@foreach ([
    ['title' => 'Varian Mie', 'items' => $variants, 'type' => 'variants', 'price' => 'base_price'],
    ['title' => 'Level Pedas', 'items' => $levels, 'type' => 'levels', 'price' => 'extra_price'],
    ['title' => 'Topping', 'items' => $toppings, 'type' => 'toppings', 'price' => 'extra_price'],
] as $section)
<section id="{{ $section['type'] }}" class="mb-6 overflow-hidden rounded-xl border border-[#e9e1da] bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#f0e9e2] bg-[#fcfaf8] px-5 py-4 sm:px-6">
        <div class="flex items-center gap-2.5">
            <h2 class="text-lg font-bold text-[#1e1918]">{{ $section['title'] }}</h2>
            <span class="rounded-full bg-[#fdf4f3] px-2.5 py-0.5 text-xs font-bold text-[#762b36] tabular-nums">{{ $section['items']->count() }}</span>
        </div>
        @if ($canManage)
            <a href="{{ route($section['type'].'.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-[#762b36] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#5e202a]">+ Tambah {{ $section['title'] }}</a>
        @endif
    </div>
    <div class="divide-y divide-[#f2ebe4]">
        @forelse ($section['items'] as $item)
            <div class="grid grid-cols-[3.5rem_minmax(0,1fr)] items-center gap-3 px-4 py-3 transition hover:bg-[#fcfaf8] sm:grid-cols-[3.75rem_minmax(0,1fr)_auto] sm:gap-4 sm:px-5">
                @if ($section['type'] === 'variants')
                    @if ($item->image_path)
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->name }}" class="h-14 w-14 rounded-2xl object-cover ring-1 ring-[#ebe3db] sm:h-15 sm:w-15">
                    @else
                        <div class="flex h-18 w-18 items-center justify-center rounded-2xl bg-[#f8eeeb] text-[10px] font-semibold uppercase tracking-wide text-[#9b6870] sm:h-20 sm:w-20">Mie Siko</div>
                    @endif
                @else
                    <div class="flex h-18 w-18 items-center justify-center rounded-2xl bg-[#f8eeeb] text-lg font-bold text-[#9b6870] sm:h-20 sm:w-20">{{ $section['type'] === 'levels' ? '🌶' : '+' }}</div>
                @endif
                <div class="min-w-0">
                    <p class="truncate font-semibold text-[#1e1918]">{{ $item->name }}</p>
                    @if ($section['type'] === 'variants' && $item->description)
                        <p class="mt-1 line-clamp-2 text-sm text-[#817771]">{{ $item->description }}</p>
                    @endif
                    <p class="mt-1.5 text-[13px] font-bold text-[#762b36] tabular-nums">{{ $section['type'] === 'variants' ? 'Harga' : 'Tambahan' }} · Rp{{ number_format($item->{$section['price']}, 0, ',', '.') }}</p>
                </div>
                <div class="col-span-2 flex flex-wrap items-center justify-between gap-3 border-t border-[#f2ebe4] pt-3 sm:col-span-1 sm:justify-end sm:border-0 sm:pt-0">
                    <span class="rounded-full px-3 py-1.5 text-[11px] font-semibold {{ $item->is_available ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $item->is_available ? 'Tersedia' : 'Habis' }}</span>
                    @if ($canManage)
                        <div class="flex items-center gap-2">
                            <a href="{{ route($section['type'].'.edit', $item) }}" class="rounded-lg border border-[#e2d9d0] bg-white px-3.5 py-2 text-xs font-semibold text-[#4a433f] transition hover:border-[#762b36] hover:text-[#762b36]">Edit</a>
                            <form method="POST" action="{{ route($section['type'].'.destroy', $item) }}" onsubmit="return confirm('Hapus item ini?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="px-6 py-8 text-center text-sm text-[#6d645f]">Belum ada data.</p>
        @endforelse
    </div>
</section>
@endforeach
@endsection
