@extends('layouts.app')

@section('title', 'Menu - Mie Siko')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#ebe3db] bg-white/80 px-4 py-3 text-sm shadow-xs">
    <div class="flex items-center gap-2 text-[#6d645f]">
        <span class="font-medium text-[#762b36]">Beranda</span>
        <span aria-hidden="true">/</span>
        <span class="font-semibold text-[#1e1918]">Menu</span>
    </div>
    <p class="text-xs font-medium text-[#6d645f]">Halaman 1 · Pilih menu favoritmu</p>
</div>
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
                    @php
                        $firstLevel = $levels->first();
                        $totalLevels = max(1, min(5, $levels->count()));
                        $initialTotal = $variant->base_price + ($firstLevel?->extra_price ?? 0);
                    @endphp
                    <article data-menu-card data-base-price="{{ $variant->base_price }}" class="group/card flex flex-col rounded-3xl border border-[#ebe3db] bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#dfd4c8] hover:shadow-md">
                        <div class="relative h-52 overflow-hidden rounded-t-3xl bg-gradient-to-br from-[#f4e7e3] via-[#f7ede9] to-[#efe2dc]">
                            @if ($variant->image_path)
                                <img src="{{ asset('storage/'.$variant->image_path) }}" alt="{{ $variant->name }}" class="h-full w-full object-cover transition duration-500 group-hover/card:scale-105">
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent"></div>
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <svg class="h-14 w-14 text-[#762b36]/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h16a8 8 0 01-8 8 8 8 0 01-8-8zm2-4h12M8 5l1 4m3-5v5m4-4l-1 4"/></svg>
                                </div>
                            @endif
                            <div class="absolute bottom-3 left-3 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-[#762b36] shadow-xs backdrop-blur-xs">Varian Mie</div>
                            <div class="absolute right-3 top-3 rounded-full bg-white/95 px-3 py-1.5 text-sm font-bold text-[#762b36] shadow-sm tabular-nums backdrop-blur-xs">Rp{{ number_format($variant->base_price, 0, ',', '.') }}</div>
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-lg font-bold text-[#1e1918]">{{ $variant->name }}</h3>
                            <p class="mt-1.5 min-h-10 text-sm leading-relaxed text-[#6d645f]">{{ $variant->description ?: 'Mie pilihan dengan racikan bumbu khas Mie Siko.' }}</p>
                            <form method="POST" action="{{ route('cart.store') }}" class="mt-5 flex flex-1 flex-col space-y-4">
                                @csrf
                                <input type="hidden" name="variant_id" value="{{ $variant->id }}">
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Level pedas</label>
                                    <div class="relative" data-level-dropdown>
                                        <select name="level_id" required class="sr-only" tabindex="-1" aria-hidden="true">
                                            @foreach ($levels as $level)
                                                <option value="{{ $level->id }}"
                                                    data-name="{{ $level->name }}"
                                                    data-extra="{{ $level->extra_price }}"
                                                    data-tier="{{ min(5, $loop->iteration) }}"
                                                    data-price="{{ $level->extra_price === 0 ? 'Gratis' : '+Rp'.number_format($level->extra_price, 0, ',', '.') }}">
                                                    {{ $level->name }} (+Rp{{ number_format($level->extra_price, 0, ',', '.') }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="button" data-dropdown-trigger aria-expanded="false"
                                            class="flex w-full items-center justify-between gap-2.5 rounded-2xl border border-[#e5dcd3] bg-[#fcfaf8] px-3 py-2.5 text-left text-sm transition hover:border-[#762b36]/45 hover:bg-white focus:border-[#762b36] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#762b36]/10">
                                            <span class="flex min-w-0 items-center gap-2.5">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#fdf4f3] to-[#f8e3e0] text-[#762b36] ring-1 ring-[#762b36]/10">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c.5 3 3 4.5 3 8a3 3 0 11-6 0c0-1.4.5-2.6 1.2-3.7C9.6 8.6 9 9.7 9 11a5 5 0 0010 0c0-4-3.5-6.5-7-8z"/></svg>
                                                </span>
                                                <span class="min-w-0">
                                                    <span data-dropdown-label class="block truncate font-semibold text-[#1e1918]">{{ $firstLevel?->name ?? 'Pilih level' }}</span>
                                                    <span data-dropdown-meter class="mt-1 flex items-center gap-1" aria-hidden="true">
                                                        @for ($bar = 1; $bar <= $totalLevels; $bar++)
                                                            <span data-meter-bar="{{ $bar }}" class="h-1.5 w-3.5 rounded-full transition-colors {{ $bar === 1 ? 'bg-amber-500' : 'bg-[#e6ddd4]' }}"></span>
                                                        @endfor
                                                    </span>
                                                </span>
                                            </span>
                                            <span class="flex shrink-0 items-center gap-2">
                                                <span data-dropdown-price class="rounded-full bg-[#f4ece4] px-2.5 py-0.5 text-[11px] font-semibold text-[#6d645f] tabular-nums">
                                                    {{ $firstLevel ? ($firstLevel->extra_price === 0 ? 'Gratis' : '+Rp'.number_format($firstLevel->extra_price, 0, ',', '.')) : '' }}
                                                </span>
                                                <svg data-dropdown-chevron class="h-4 w-4 text-[#762b36] transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                            </span>
                                        </button>
                                        <div data-dropdown-panel class="absolute left-0 right-0 z-30 mt-2 hidden max-h-64 overflow-y-auto rounded-2xl border border-[#e5dcd3] bg-white p-1.5 shadow-xl shadow-[#3b1c1c]/12">
                                            @foreach ($levels as $level)
                                                @php
                                                    $priceLabel = $level->extra_price === 0 ? 'Gratis' : '+Rp'.number_format($level->extra_price, 0, ',', '.');
                                                    $tier = min(5, $loop->iteration);
                                                    $barColor = $tier <= 1 ? 'bg-amber-500' : ($tier <= 3 ? 'bg-orange-500' : 'bg-[#762b36]');
                                                @endphp
                                                <button type="button" data-dropdown-option
                                                    data-value="{{ $level->id }}"
                                                    data-name="{{ $level->name }}"
                                                    data-extra="{{ $level->extra_price }}"
                                                    data-tier="{{ $tier }}"
                                                    data-price="{{ $priceLabel }}"
                                                    class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-left text-sm transition {{ $loop->first ? 'bg-[#fdf4f3] font-semibold text-[#762b36]' : 'text-[#2c2422] hover:bg-[#faf7f3]' }}">
                                                    <span class="min-w-0">
                                                        <span class="block truncate">{{ $level->name }}</span>
                                                        <span class="mt-1 flex items-center gap-1" aria-hidden="true">
                                                            @for ($bar = 1; $bar <= $totalLevels; $bar++)
                                                                <span class="h-1 w-3 rounded-full {{ $bar <= $tier ? $barColor : 'bg-[#e6ddd4]' }}"></span>
                                                            @endfor
                                                        </span>
                                                    </span>
                                                    <span class="flex shrink-0 items-center gap-2">
                                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold tabular-nums {{ $loop->first ? 'bg-white text-[#762b36]' : 'bg-[#f6f1eb] text-[#6d645f]' }}">{{ $priceLabel }}</span>
                                                        <svg data-option-check class="h-4 w-4 text-[#762b36] {{ $loop->first ? '' : 'opacity-0' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                    </span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <fieldset>
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <legend class="text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Topping (opsional)</legend>
                                        <span data-topping-count class="hidden rounded-full bg-[#fdf4f3] px-2 py-0.5 text-[11px] font-semibold text-[#762b36] ring-1 ring-[#762b36]/15 tabular-nums"></span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        @foreach ($toppings as $topping)
                                            <label class="group flex cursor-pointer items-center gap-2.5 rounded-2xl border border-[#e8dfd6] bg-[#fcfaf8] px-3 py-2.5 transition duration-150 active:scale-[0.98] hover:border-[#762b36]/45 hover:bg-white has-checked:border-[#762b36] has-checked:bg-gradient-to-br has-checked:from-[#fdf4f3] has-checked:to-[#f9e7e5] has-checked:shadow-xs has-checked:ring-1 has-checked:ring-[#762b36]/15">
                                                <input type="checkbox" name="topping_ids[]" value="{{ $topping->id }}" data-topping-price="{{ $topping->extra_price }}" class="peer sr-only">
                                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-lg border-2 border-[#d4c7bc] bg-white text-white transition-all duration-150 group-hover:border-[#762b36]/60 peer-checked:border-[#762b36] peer-checked:bg-[#762b36] peer-focus-visible:ring-4 peer-focus-visible:ring-[#762b36]/15 peer-checked:[&>svg]:scale-100 peer-checked:[&>svg]:opacity-100">
                                                    <svg class="h-3 w-3 scale-75 opacity-0 transition-all duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                </span>
                                                <span class="min-w-0 flex-1">
                                                    <span class="block truncate text-xs font-semibold text-[#2a2220] group-has-checked:text-[#762b36]">{{ $topping->name }}</span>
                                                    <span class="block text-[11px] font-medium text-[#8a7f78] tabular-nums group-has-checked:text-[#762b36]/80">+Rp{{ number_format($topping->extra_price, 0, ',', '.') }}</span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                                <div class="grid grid-cols-[120px_1fr] gap-3">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Jumlah</label>
                                        <div class="flex h-[42px] items-center overflow-hidden rounded-2xl border border-[#e2d9d0] bg-[#fcfaf8] transition focus-within:border-[#762b36] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#762b36]/10">
                                            <button type="button" data-qty-minus aria-label="Kurangi jumlah" class="flex h-full w-9 shrink-0 items-center justify-center text-base font-bold text-[#762b36] transition hover:bg-[#fdf4f3] active:scale-95">−</button>
                                            <input name="qty" type="number" min="1" max="50" value="1" required
                                                class="h-full w-full min-w-0 bg-transparent text-center text-sm font-bold text-[#1e1918] tabular-nums outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                            <button type="button" data-qty-plus aria-label="Tambah jumlah" class="flex h-full w-9 shrink-0 items-center justify-center text-base font-bold text-[#762b36] transition hover:bg-[#fdf4f3] active:scale-95">+</button>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#5b524d]">Catatan</label>
                                        <input name="notes" maxlength="500" placeholder="Mis. tanpa daun bawang"
                                            class="h-[42px] w-full rounded-2xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
                                    </div>
                                </div>
                                <button
                                    class="mt-auto inline-flex w-full items-center justify-between gap-2 rounded-2xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a] active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-[#762b36]/20">
                                    <span class="inline-flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        <span>Tambah ke Keranjang</span>
                                    </span>
                                    <span data-item-total class="rounded-xl bg-white/15 px-2.5 py-1 text-xs font-bold tabular-nums">Rp{{ number_format($initialTotal, 0, ',', '.') }}</span>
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
@endsection

@push('scripts')
<script>
(() => {
    const cards = [...document.querySelectorAll('[data-menu-card]')];
    const dropdowns = [...document.querySelectorAll('[data-level-dropdown]')];
    const formatRupiah = (amount) => 'Rp' + new Intl.NumberFormat('id-ID').format(amount);

    const closeAll = (except = null) => {
        dropdowns.forEach((dropdown) => {
            if (dropdown === except) return;
            const panel = dropdown.querySelector('[data-dropdown-panel]');
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const chevron = dropdown.querySelector('[data-dropdown-chevron]');
            panel?.classList.add('hidden');
            trigger?.setAttribute('aria-expanded', 'false');
            trigger?.classList.remove('border-[#762b36]', 'bg-white', 'ring-4', 'ring-[#762b36]/10');
            chevron?.classList.remove('rotate-180');
        });
    };

    const updateCardSummary = (card) => {
        const basePrice = Number(card.dataset.basePrice || 0);
        const select = card.querySelector('select[name="level_id"]');
        const levelExtra = Number(select?.selectedOptions?.[0]?.dataset.extra || 0);
        const checkedToppings = [...card.querySelectorAll('input[name="topping_ids[]"]:checked')];
        const toppingsExtra = checkedToppings.reduce((sum, input) => sum + Number(input.dataset.toppingPrice || 0), 0);
        const qtyInput = card.querySelector('input[name="qty"]');
        const qty = Math.min(50, Math.max(1, Number(qtyInput?.value || 1)));

        const totalEl = card.querySelector('[data-item-total]');
        if (totalEl) {
            totalEl.textContent = formatRupiah((basePrice + levelExtra + toppingsExtra) * qty);
        }

        const countEl = card.querySelector('[data-topping-count]');
        if (countEl) {
            countEl.textContent = checkedToppings.length + ' dipilih';
            countEl.classList.toggle('hidden', checkedToppings.length === 0);
        }
    };

    const updateMeter = (dropdown, tier) => {
        const bars = [...dropdown.querySelectorAll('[data-meter-bar]')];
        const activeClass = tier <= 1 ? 'bg-amber-500' : (tier <= 3 ? 'bg-orange-500' : 'bg-[#762b36]');
        bars.forEach((bar) => {
            const level = Number(bar.dataset.meterBar || 0);
            bar.classList.remove('bg-amber-500', 'bg-orange-500', 'bg-[#762b36]', 'bg-[#e6ddd4]');
            bar.classList.add(level <= tier ? activeClass : 'bg-[#e6ddd4]');
        });
    };

    cards.forEach((card) => {
        const dropdown = card.querySelector('[data-level-dropdown]');
        if (dropdown) {
            const select = dropdown.querySelector('select');
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const panel = dropdown.querySelector('[data-dropdown-panel]');
            const chevron = dropdown.querySelector('[data-dropdown-chevron]');
            const labelEl = dropdown.querySelector('[data-dropdown-label]');
            const priceEl = dropdown.querySelector('[data-dropdown-price]');
            const options = [...dropdown.querySelectorAll('[data-dropdown-option]')];

            trigger?.addEventListener('click', (event) => {
                event.stopPropagation();
                const isOpen = !panel.classList.contains('hidden');
                closeAll(isOpen ? null : dropdown);
                panel.classList.toggle('hidden', isOpen);
                trigger.setAttribute('aria-expanded', String(!isOpen));
                trigger.classList.toggle('border-[#762b36]', !isOpen);
                trigger.classList.toggle('bg-white', !isOpen);
                trigger.classList.toggle('ring-4', !isOpen);
                trigger.classList.toggle('ring-[#762b36]/10', !isOpen);
                chevron?.classList.toggle('rotate-180', !isOpen);
            });

            options.forEach((option) => {
                option.addEventListener('click', () => {
                    const value = option.dataset.value;
                    if (select) {
                        select.value = value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    if (labelEl) labelEl.textContent = option.dataset.name || '';
                    if (priceEl) priceEl.textContent = option.dataset.price || '';
                    updateMeter(dropdown, Number(option.dataset.tier || 1));

                    options.forEach((item) => {
                        const active = item === option;
                        item.classList.toggle('bg-[#fdf4f3]', active);
                        item.classList.toggle('font-semibold', active);
                        item.classList.toggle('text-[#762b36]', active);
                        item.classList.toggle('text-[#2c2422]', !active);
                        item.classList.toggle('hover:bg-[#faf7f3]', !active);
                        item.querySelector('[data-option-check]')?.classList.toggle('opacity-0', !active);
                    });

                    closeAll();
                    updateCardSummary(card);
                });
            });
        }

        const qtyInput = card.querySelector('input[name="qty"]');
        card.querySelector('[data-qty-minus]')?.addEventListener('click', () => {
            if (!qtyInput) return;
            qtyInput.value = String(Math.max(1, Number(qtyInput.value || 1) - 1));
            updateCardSummary(card);
        });
        card.querySelector('[data-qty-plus]')?.addEventListener('click', () => {
            if (!qtyInput) return;
            qtyInput.value = String(Math.min(50, Number(qtyInput.value || 1) + 1));
            updateCardSummary(card);
        });
        qtyInput?.addEventListener('input', () => updateCardSummary(card));
        card.querySelectorAll('input[name="topping_ids[]"]').forEach((checkbox) => {
            checkbox.addEventListener('change', () => updateCardSummary(card));
        });

        updateCardSummary(card);
    });

    document.addEventListener('click', () => closeAll());
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeAll();
    });
})();
</script>
@endpush
