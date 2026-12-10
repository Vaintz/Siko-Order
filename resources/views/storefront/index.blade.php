<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/webp" href="{{ asset('images/logo-miesiko.webp') }}">
    <title>Menu - MIESIKO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f7f4f0] text-[#211d1d] antialiased">
    <header class="border-b border-[#e7dfd8] bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-3">
            <a href="{{ route('storefront.index') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="MIESIKO - Pesan online, Take Away"
                    class="h-auto w-36 object-contain sm:w-40">
            </a>
            <a href="{{ route('cart.index') }}"
                class="rounded-xl bg-[#762b36] px-4 py-2 text-sm font-semibold text-white">Keranjang</a>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-5 py-8">
        <section class="rounded-3xl bg-[#762b36] px-6 py-8 text-white sm:px-10">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-white/70">Menu pilihan</p>
            <h1 class="mt-2 text-3xl font-bold sm:text-4xl">Nikmati MIESIKO</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-white/80">Pilih mie favoritmu, tentukan level pedas, lalu
                tambahkan topping sesuai selera.</p>
        </section>
        @if (session('error'))
        <p class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</p>@endif
        <section class="mt-8">
            <h2 class="text-2xl font-semibold">Pilih Mie</h2>
            <div class="mt-4 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($variants as $variant)
                    <article class="overflow-hidden rounded-2xl border border-[#e7dfd8] bg-white shadow-sm">
                        <div class="flex h-32 items-center justify-center bg-[#f1e8e4]"><span
                                class="text-4xl font-bold text-[#762b36]">MS</span></div>
                        <div class="p-5">
                            <h3 class="text-lg font-semibold">{{ $variant->name }}</h3>
                            <p class="mt-1 min-h-10 text-sm text-[#746b67]">{{ $variant->description }}</p>
                            <p class="mt-3 text-lg font-bold text-[#762b36]">
                                Rp{{ number_format($variant->base_price, 0, ',', '.') }}</p>
                            <form method="POST" action="{{ route('cart.store') }}" class="mt-4 space-y-4">
                                @csrf
                                <input type="hidden" name="variant_id" value="{{ $variant->id }}">
                                <div><label class="mb-2 block text-sm font-medium">Level pedas</label><select
                                        name="level_id" required
                                        class="w-full rounded-xl border border-[#ddd4ce] bg-white px-3 py-2.5">@foreach ($levels as $level)
                                            <option value="{{ $level->id }}">{{ $level->name }}
                                        (+Rp{{ number_format($level->extra_price, 0, ',', '.') }})</option>@endforeach
                                    </select></div>
                                <fieldset>
                                    <legend class="mb-2 text-sm font-medium">Topping (boleh lebih dari satu)</legend>
                                    <div class="grid grid-cols-2 gap-2">@foreach ($toppings as $topping)<label
                                        class="flex items-center gap-2 rounded-lg bg-[#f8f5f2] px-2 py-2 text-xs"><input
                                            type="checkbox" name="topping_ids[]" value="{{ $topping->id }}"
                                            class="rounded border-[#cfc4bd] text-[#762b36]"><span>{{ $topping->name }}
                                    (+{{ number_format($topping->extra_price, 0, ',', '.') }})</span></label>@endforeach
                                    </div>
                                </fieldset>
                                <div class="grid grid-cols-[100px_1fr] gap-3">
                                    <div><label class="mb-2 block text-sm font-medium">Jumlah</label><input name="qty"
                                            type="number" min="1" max="50" value="1" required
                                            class="w-full rounded-xl border border-[#ddd4ce] px-3 py-2.5"></div>
                                    <div><label class="mb-2 block text-sm font-medium">Catatan</label><input name="notes"
                                            maxlength="500" placeholder="Opsional"
                                            class="w-full rounded-xl border border-[#ddd4ce] px-3 py-2.5"></div>
                                </div>
                                <button
                                    class="w-full rounded-xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white hover:bg-[#5e202a]">Tambah
                                    ke Keranjang</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-[#746b67]">Menu sedang belum tersedia.</p>
                @endforelse
            </div>
        </section>
    </main>
    <footer class="mt-12 border-t border-[#e7dfd8] bg-white py-6 text-center text-xs text-[#746b67]">MIESIKO · Pemesanan
        Take Away</footer>
</body>

</html>