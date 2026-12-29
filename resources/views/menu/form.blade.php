@extends('layouts.app')

@section('title', $title.' - Mie Siko')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#762b36] hover:underline">
        <span>←</span><span>Kembali ke menu</span>
    </a>
    <div class="mt-4 overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-sm">
        <div class="border-b border-[#f0e9e2] bg-[#fcfaf8] px-6 py-5 sm:px-8">
            <h1 class="text-2xl font-bold tracking-tight text-[#1e1918]">{{ $title }}</h1>
            <p class="mt-1 text-sm text-[#6d645f]">Lengkapi detail item menu di bawah ini.</p>
        </div>
        <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route($type.'.update', $item) : route($type.'.store') }}" class="space-y-5 p-6 sm:p-8">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Nama</label>
                <input id="name" name="name" value="{{ old('name', $item->name) }}" required maxlength="100"
                    class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
            </div>
            @if ($type === 'variants')
                <div>
                    <label for="description" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Deskripsi (opsional)</label>
                    <textarea id="description" name="description" rows="3"
                        class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">{{ old('description', $item->description) }}</textarea>
                </div>
                <div>
                    <label for="base_price" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Harga dasar (rupiah)</label>
                    <input id="base_price" name="base_price" type="number" min="0" value="{{ old('base_price', $item->base_price ?? 10000) }}" required
                        class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm font-semibold tabular-nums outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                </div>
            @else
                <div>
                    <label for="extra_price" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Harga tambahan (rupiah)</label>
                    <input id="extra_price" name="extra_price" type="number" min="0" value="{{ old('extra_price', $item->extra_price ?? 0) }}" required
                        class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm font-semibold tabular-nums outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                </div>
            @endif
            @if ($type === 'variants')
                <div>
                    <label for="image" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Foto Menu</label>
                    @if ($item->image_path)
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="Foto {{ $item->name }}" class="mb-3 h-40 w-full rounded-2xl object-cover">
                    @endif
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                        class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#762b36] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                    <p class="mt-1 text-xs text-[#6d645f]">Format JPG, PNG, atau WEBP. Maksimal 3 MB.</p>
                </div>
            @endif
            <div>
                <label for="is_available" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Ketersediaan</label>
                <select id="is_available" name="is_available" class="siko-select w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm font-medium outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                    <option value="1" @selected((string) old('is_available', $item->exists ? (int) $item->is_available : 1) === '1')>Tersedia</option>
                    <option value="0" @selected((string) old('is_available', $item->exists ? (int) $item->is_available : 1) === '0')>Habis</option>
                </select>
            </div>
            <button class="w-full rounded-xl bg-[#762b36] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
