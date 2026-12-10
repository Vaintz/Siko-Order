<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/webp" href="{{ asset('images/logo.webp') }}">
    <title>Menu - MIESIKO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#faf7f3] text-[#1e1918] antialiased selection:bg-[#762b36]/15 selection:text-[#762b36]">
    @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
    <header class="sticky top-0 z-30 border-b border-[#ebe3db] bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-3">
            <a href="{{ route('storefront.index') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="MIESIKO - Pesan online, Take Away"
                    class="h-auto w-32 object-contain sm:w-40">
            </a>
            <a href="{{ route('orders.lookup') }}" class="rounded-xl border border-[#762b36]/25 px-3 py-2.5 text-sm font-semibold text-[#762b36] transition hover:bg-[#fdf4f3]">Lacak Pesanan</a>
            <a href="{{ route('cart.index') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-[#762b36] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Keranjang</span>
                @if ($cartCount > 0)
                    <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs font-bold tabular-nums">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-5 py-8">
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#762b36] via-[#64222c] to-[#46151d] px-6 py-9 text-white shadow-lg shadow-[#762b36]/15 sm:px-10 sm:py-11">
            <div class="pointer-events-none absolute -right-12 -top-12 h-56 w-56 rounded-full bg-amber-400/15 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-16 left-1/3 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
            <div class="relative max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-amber-100 backdrop-blur-xs">
                    Pesan Online · Take Away
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Nikmati MIESIKO</h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-white/85 sm:text-base">Pilih varian mie favoritmu, atur level pedas sesuai selera, lalu lengkapi dengan topping pilihan. Pesanan langsung masuk antrean dapur.</p>
                <div class="mt-6 flex flex-wrap gap-2.5 text-xs font-medium text-white/90">
                    <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">Dimasak Fresh</span>
                    <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">QRIS &amp; Bayar di Kasir</span>
                    <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">Lacak Antrean Real-time</span>
                </div>
            </div>
        </section>
        @if (session('error'))
            <p class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</p>
        @endif
        <section class="mt-10">
            <div class="flex flex-wrap items-end justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Katalog Hidangan</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight">Pilih Mie Favoritmu</h2>
                </div>
                <p class="text-xs text-[#6d645f]">{{ $variants->count() }} varian tersedia</p>
            </div>
            <div class="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($variants as $variant)
                    <article class="flex flex-col overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                        <div class="relative flex h-32 items-center justify-between overflow-hidden bg-gradient-to-br from-[#f4e7e3] via-[#f7ede9] to-[#efe2dc] px-6">
                            <div>
                                <span class="inline-flex rounded-full bg-white/85 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#762b36]">Varian Mie</span>
                                <p class="mt-2 text-2xl font-bold text-[#762b36] tabular-nums">
                                    Rp{{ number_format($variant->base_price, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/80 text-[#762b36] shadow-xs">
                                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h16a8 8 0 01-8 8 8 8 0 01-8-8zm2-4h12M8 5l1 4m3-5v5m4-4l-1 4"/></svg>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-lg font-bold text-[#1e1918]">{{ $variant->name }}</h3>
                            <p class="mt-1.5 min-h-10 text-sm leading-relaxed text-[#6d645f]">{{ $variant->description ?: 'Mie pilihan dengan racikan bumbu khas Mie Siko.' }}</p>
                            <form method="POST" action="{{ route('cart.store') }}" class="mt-5 flex flex-1 flex-col space-y-4">
                                @csrf
                                <input type="hidden" name="variant_id" value="{{ $variant->id }}">
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Level pedas</label>
                                    <select name="level_id" required
                                        class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                                        @foreach ($levels as $level)
                                            <option value="{{ $level->id }}">{{ $level->name }} (+Rp{{ number_format($level->extra_price, 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <fieldset>
                                    <legend class="mb-2 text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Topping (opsional)</legend>
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach ($toppings as $topping)
                                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#ebe3db] bg-[#fcfaf8] px-2.5 py-2 text-xs transition hover:border-[#762b36]/40 has-checked:border-[#762b36] has-checked:bg-[#fdf4f3] has-checked:font-semibold has-checked:text-[#762b36]">
                                                <input type="checkbox" name="topping_ids[]" value="{{ $topping->id }}"
                                                    class="h-3.5 w-3.5 rounded border-[#cfc4bd] text-[#762b36] focus:ring-[#762b36]">
                                                <span class="leading-tight">{{ $topping->name }} <span class="text-[11px] opacity-75">(+{{ number_format($topping->extra_price, 0, ',', '.') }})</span></span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                                <div class="grid grid-cols-[96px_1fr] gap-3">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Jumlah</label>
                                        <input name="qty" type="number" min="1" max="50" value="1" required
                                            class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3 py-2.5 text-sm font-semibold tabular-nums outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Catatan</label>
                                        <input name="notes" maxlength="500" placeholder="Mis. tanpa daun bawang"
                                            class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                                    </div>
                                </div>
                                <button
                                    class="mt-auto inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a] focus:outline-none focus:ring-4 focus:ring-[#762b36]/20">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-[#dfd5cc] bg-white p-10 text-center md:col-span-2 lg:col-span-3">
                        <p class="font-semibold text-[#1e1918]">Menu sedang belum tersedia.</p>
                        <p class="mt-1 text-sm text-[#6d645f]">Silakan cek kembali beberapa saat lagi.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
    <footer class="mt-14 border-t border-[#ebe3db] bg-white/80 py-6 text-center text-xs text-[#7d736d]">
        <span class="font-semibold text-[#762b36]">MIESIKO</span> · Pemesanan Take Away
    </footer>
</body>

</html>