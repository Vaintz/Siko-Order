@extends('layouts.app')

@section('title', 'Manajemen Menu - Mie Siko')

@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm font-medium text-[#762b36]">Katalog produk</p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight">Manajemen Menu</h1>
        <p class="mt-2 text-sm text-[#746b67]">Kelola varian mie, level pedas, dan topping Mie Siko.</p>
    </div>
    <span class="rounded-full bg-[#f4e9e8] px-4 py-2 text-sm font-medium capitalize text-[#762b36]">{{ auth()->user()->role }}</span>
</div>

@foreach ([
    ['title' => 'Varian Mie', 'items' => $variants, 'type' => 'variants', 'price' => 'base_price'],
    ['title' => 'Level Pedas', 'items' => $levels, 'type' => 'levels', 'price' => 'extra_price'],
    ['title' => 'Topping', 'items' => $toppings, 'type' => 'toppings', 'price' => 'extra_price'],
] as $section)
<section class="mb-6 overflow-hidden rounded-2xl border border-[#e7dfd8] bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#eee8e3] px-5 py-4">
        <h2 class="text-lg font-semibold">{{ $section['title'] }}</h2>
        @if ($canManage)
            <a href="{{ route($section['type'].'.create') }}" class="rounded-xl bg-[#762b36] px-4 py-2 text-sm font-semibold text-white hover:bg-[#5e202a]">Tambah {{ $section['title'] }}</a>
        @endif
    </div>
    <div class="divide-y divide-[#f0ebe7]">
        @forelse ($section['items'] as $item)
            <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4">
                <div>
                    <p class="font-medium">{{ $item->name }}</p>
                    @if ($section['type'] === 'variants' && $item->description)
                        <p class="mt-1 text-sm text-[#746b67]">{{ $item->description }}</p>
                    @endif
                    <p class="mt-1 text-sm text-[#746b67]">{{ $section['type'] === 'variants' ? 'Harga' : 'Tambahan' }}: Rp{{ number_format($item->{$section['price']}, 0, ',', '.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $item->is_available ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">{{ $item->is_available ? 'Tersedia' : 'Habis' }}</span>
                    @if ($canManage)
                        <a href="{{ route($section['type'].'.edit', $item) }}" class="text-sm font-semibold text-[#762b36] hover:underline">Edit</a>
                        <form method="POST" action="{{ route($section['type'].'.destroy', $item) }}" onsubmit="return confirm('Hapus item ini?')">
                            @csrf @method('DELETE')
                            <button class="text-sm font-semibold text-red-700 hover:underline">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="px-5 py-6 text-sm text-[#746b67]">Belum ada data.</p>
        @endforelse
    </div>
</section>
@endforeach
@endsection
