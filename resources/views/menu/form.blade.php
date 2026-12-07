@extends('layouts.app')

@section('title', $title.' - Mie Siko')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('menu.index') }}" class="text-sm font-medium text-[#762b36] hover:underline">← Kembali ke menu</a>
    <div class="mt-4 rounded-2xl border border-[#e7dfd8] bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-semibold">{{ $title }}</h1>
        <form method="POST" action="{{ $item->exists ? route($type.'.update', $item) : route($type.'.store') }}" class="mt-6 space-y-5">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <div>
                <label for="name" class="mb-2 block text-sm font-medium">Nama</label>
                <input id="name" name="name" value="{{ old('name', $item->name) }}" required maxlength="100" class="w-full rounded-xl border border-[#ddd4ce] px-4 py-3 outline-none focus:border-[#762b36]">
            </div>
            @if ($type === 'variants')
                <div>
                    <label for="description" class="mb-2 block text-sm font-medium">Deskripsi (opsional)</label>
                    <textarea id="description" name="description" rows="3" class="w-full rounded-xl border border-[#ddd4ce] px-4 py-3 outline-none focus:border-[#762b36]">{{ old('description', $item->description) }}</textarea>
                </div>
                <label for="base_price" class="mb-2 block text-sm font-medium">Harga dasar (rupiah)</label>
                <input id="base_price" name="base_price" type="number" min="0" value="{{ old('base_price', $item->base_price ?? 10000) }}" required class="w-full rounded-xl border border-[#ddd4ce] px-4 py-3 outline-none focus:border-[#762b36]">
            @else
                <div>
                    <label for="extra_price" class="mb-2 block text-sm font-medium">Harga tambahan (rupiah)</label>
                    <input id="extra_price" name="extra_price" type="number" min="0" value="{{ old('extra_price', $item->extra_price ?? 0) }}" required class="w-full rounded-xl border border-[#ddd4ce] px-4 py-3 outline-none focus:border-[#762b36]">
                </div>
            @endif
            <div>
                <label for="is_available" class="mb-2 block text-sm font-medium">Ketersediaan</label>
                <select id="is_available" name="is_available" class="w-full rounded-xl border border-[#ddd4ce] bg-white px-4 py-3">
                    <option value="1" @selected((string) old('is_available', $item->exists ? (int) $item->is_available : 1) === '1')>Tersedia</option>
                    <option value="0" @selected((string) old('is_available', $item->exists ? (int) $item->is_available : 1) === '0')>Habis</option>
                </select>
            </div>
            <button class="w-full rounded-xl bg-[#762b36] px-5 py-3 font-semibold text-white hover:bg-[#5e202a]">Simpan</button>
        </form>
    </div>
</div>
@endsection
