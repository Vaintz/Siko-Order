@extends('layouts.app')

@section('title', 'Keranjang - Mie Siko')

@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('storefront.index') }}" class="text-sm font-medium text-[#762b36] hover:underline">← Kembali ke menu</a>
    <h1 class="mt-4 text-3xl font-semibold">Keranjang Pesanan</h1>
    @forelse ($rows as $row)
        <article class="mt-5 rounded-2xl border border-[#e7dfd8] bg-white p-5">
            <div class="flex flex-wrap justify-between gap-3">
                <div>
                    <h2 class="font-semibold">{{ $row['variant']->name }}</h2>
                    <p class="mt-1 text-sm text-[#746b67]">{{ $row['level']->name }} · {{ $row['toppings']->pluck('name')->join(', ') ?: 'Tanpa topping' }}</p>
                    @if ($row['notes'])<p class="mt-1 text-sm text-[#746b67]">Catatan: {{ $row['notes'] }}</p>@endif
                    <p class="mt-2 text-sm">Rp{{ number_format($row['unit_price'], 0, ',', '.') }} × {{ $row['qty'] }}</p>
                </div>
                <p class="font-bold text-[#762b36]">Rp{{ number_format($row['subtotal'], 0, ',', '.') }}</p>
            </div>
            <div class="mt-4 flex items-center gap-3">
                <form method="POST" action="{{ route('cart.update', $row['key']) }}" class="flex items-center gap-2">
                    @csrf @method('PATCH')
                    <input type="number" name="qty" min="1" max="50" value="{{ $row['qty'] }}" class="w-20 rounded-lg border border-[#ddd4ce] px-3 py-2">
                    <button class="text-sm font-semibold text-[#762b36]">Ubah jumlah</button>
                </form>
                <form method="POST" action="{{ route('cart.destroy', $row['key']) }}">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-700">Hapus</button></form>
            </div>
        </article>
    @empty
        <div class="mt-6 rounded-2xl border border-[#e7dfd8] bg-white p-8 text-center">
            <p class="text-[#746b67]">Keranjang masih kosong.</p>
            <a href="{{ route('storefront.index') }}" class="mt-4 inline-flex rounded-xl bg-[#762b36] px-5 py-3 text-sm font-semibold text-white">Pilih Menu</a>
        </div>
    @endforelse
    @if ($rows->isNotEmpty())
        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex justify-between text-lg font-bold"><span>Total</span><span class="text-[#762b36]">Rp{{ number_format($total, 0, ',', '.') }}</span></div>
            <a href="{{ route('checkout.create') }}" class="mt-5 block rounded-xl bg-[#762b36] px-5 py-3 text-center font-semibold text-white">Lanjut Checkout</a>
        </div>
    @endif
</div>
@endsection
