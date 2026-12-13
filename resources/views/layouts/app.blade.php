<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/webp" href="{{ asset('images/logo.webp') }}">
    <title>@yield('title', 'MIE SIKO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#faf7f3] text-[#1e1918] antialiased selection:bg-[#762b36]/15 selection:text-[#762b36]">
@auth
    <div class="min-h-screen lg:flex">
        <div class="hidden w-68 shrink-0 lg:block" aria-hidden="true"></div>
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-[#1e1918]/45 backdrop-blur-[2px] lg:hidden" onclick="toggleStaffSidebar(false)"></div>
        <aside id="staff-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-68 -translate-x-full flex-col border-r border-[#ebe3db] bg-white shadow-xl transition-transform duration-200 lg:fixed lg:inset-y-0 lg:left-0 lg:h-screen lg:min-h-0 lg:shrink-0 lg:translate-x-0 lg:shadow-none">
            <div class="flex items-center justify-between border-b border-[#f0e9e2] px-5 py-4">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2">
                    <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="Mie Siko" class="h-auto w-32 object-contain">
                </a>
                <button type="button" class="rounded-lg border border-[#e2d9d0] px-2.5 py-1 text-xs font-medium text-[#6d645f] hover:bg-[#faf7f3] lg:hidden" onclick="toggleStaffSidebar(false)">Tutup</button>
            </div>
            <nav class="min-h-0 flex-1 space-y-1.5 overflow-y-auto overscroll-contain px-3.5 py-4 text-sm">
                @if (auth()->user()->isAdmin())
                    @php
                        $opsActive = request()->routeIs('dashboard', 'pos.*', 'orders.*');
                        $menuActive = request()->routeIs('menu.*', 'variants.*', 'levels.*', 'toppings.*');
                        $reportActive = request()->routeIs('reports.*', 'staff.*');
                    @endphp
                    <details class="group rounded-xl" @if ($opsActive || (! $menuActive && ! $reportActive && ! request()->routeIs('profile.*'))) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-2.5 font-semibold text-[#1e1918] transition hover:bg-[#faf7f3]">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 text-[#762b36]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>Operasional</span>
                            </span>
                            <svg class="h-4 w-4 text-[#8c827b] transition-transform duration-150 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="mt-1 space-y-1 border-l-2 border-[#f0e9e2] ml-4 pl-3">
                            <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('dashboard') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Dashboard & Antrean</a>
                            <a href="{{ route('pos.create') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('pos.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">POS Kasir</a>
                            <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('orders.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Daftar Pesanan</a>
                        </div>
                    </details>
                    <details class="group rounded-xl" @if ($menuActive) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-2.5 font-semibold text-[#1e1918] transition hover:bg-[#faf7f3]">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 text-[#762b36]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <span>Kelola Menu</span>
                            </span>
                            <svg class="h-4 w-4 text-[#8c827b] transition-transform duration-150 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="mt-1 space-y-1 border-l-2 border-[#f0e9e2] ml-4 pl-3">
                            <a href="{{ route('menu.index') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('menu.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Daftar Menu</a>
                            <a href="{{ route('variants.index') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('variants.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Varian</a>
                            <a href="{{ route('levels.index') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('levels.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Level Pedas</a>
                            <a href="{{ route('toppings.index') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('toppings.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Topping</a>
                        </div>
                    </details>
                    <details class="group rounded-xl" @if ($reportActive) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-2.5 font-semibold text-[#1e1918] transition hover:bg-[#faf7f3]">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 text-[#762b36]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                <span>Laporan</span>
                            </span>
                            <svg class="h-4 w-4 text-[#8c827b] transition-transform duration-150 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="mt-1 space-y-1 border-l-2 border-[#f0e9e2] ml-4 pl-3">
                            <a href="{{ route('reports.sales') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('reports.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Laporan Penjualan</a>
                            <a href="{{ route('staff.index') }}" class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('staff.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Manajemen Kasir</a>
                        </div>
                    </details>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('profile.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'font-semibold text-[#1e1918] hover:bg-[#faf7f3]' }}">
                        <svg class="h-4 w-4 {{ request()->routeIs('profile.*') ? 'text-white' : 'text-[#762b36]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Profil / Ganti Password</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('dashboard') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'font-medium text-[#3b3532] hover:bg-[#faf7f3]' }}">
                        <svg class="h-4 w-4 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-[#762b36]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('pos.create') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('pos.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'font-medium text-[#3b3532] hover:bg-[#faf7f3]' }}">
                        <svg class="h-4 w-4 {{ request()->routeIs('pos.*') ? 'text-white' : 'text-[#762b36]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <span>POS Kasir</span>
                    </a>
                    <a href="{{ route('orders.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('orders.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'font-medium text-[#3b3532] hover:bg-[#faf7f3]' }}">
                        <svg class="h-4 w-4 {{ request()->routeIs('orders.*') ? 'text-white' : 'text-[#762b36]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span>Daftar Pesanan</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('profile.*') ? 'bg-[#762b36] font-semibold text-white shadow-sm' : 'font-medium text-[#3b3532] hover:bg-[#faf7f3]' }}">
                        <svg class="h-4 w-4 {{ request()->routeIs('profile.*') ? 'text-white' : 'text-[#762b36]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Profil / Ganti Password</span>
                    </a>
                @endif
            </nav>
            <div class="border-t border-[#f0e9e2] bg-[#fcfaf8] px-4 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#762b36]/10 text-xs font-bold uppercase text-[#762b36]">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-[#1e1918]">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#762b36]">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="w-full rounded-xl border border-[#e2d9d0] bg-white px-4 py-2 text-xs font-semibold text-[#4a433f] transition hover:border-[#762b36]/40 hover:bg-[#faf7f3] hover:text-[#762b36]">Keluar dari Akun</button>
                </form>
            </div>
        </aside>
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex items-center justify-between border-b border-[#ebe3db] bg-white/95 px-5 py-3 backdrop-blur lg:hidden">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center">
                    <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="Mie Siko" class="h-auto w-32 object-contain">
                </a>
                <button type="button" class="inline-flex items-center gap-1.5 rounded-xl border border-[#e2d9d0] bg-[#faf7f3] px-3.5 py-2 text-sm font-semibold text-[#1e1918] hover:border-[#762b36]" onclick="toggleStaffSidebar(true)">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Menu</span>
                </button>
            </header>
            <main class="mx-auto w-full max-w-7xl flex-1 px-5 py-7 sm:px-8 sm:py-8">
                @if (session('success'))<div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3.5 text-sm text-emerald-900 shadow-xs"><span class="mt-0.5 inline-block h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span><span>{{ session('success') }}</span></div>@endif
                @if (session('error'))<div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50/90 px-4 py-3.5 text-sm text-red-900 shadow-xs"><span class="mt-0.5 inline-block h-2 w-2 shrink-0 rounded-full bg-red-500"></span><span>{{ session('error') }}</span></div>@endif
                @if (session('temporary_password'))
                    <div class="mb-5 rounded-2xl border border-amber-300 bg-amber-50 px-5 py-4 text-sm text-amber-950 shadow-xs">
                        <strong>Password sementara untuk {{ session('temporary_password.name') }}:</strong>
                        <code class="ml-2 rounded-lg bg-white px-2.5 py-1 select-all font-bold text-[#762b36] ring-1 ring-amber-300">{{ session('temporary_password.password') }}</code>
                        <p class="mt-1.5 text-xs text-amber-800">Salin sekarang dan berikan langsung kepada kasir. Password ini hanya ditampilkan sekali; kasir harus segera menggantinya melalui Profil.</p>
                    </div>
                @endif
                @if ($errors->any())<div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800"><ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                @yield('content')
            </main>
        </div>
    </div>
    <script>
        function toggleStaffSidebar(open) {
            const sidebar = document.getElementById('staff-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        }
    </script>
@else
    @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
    <header class="sticky top-0 z-30 border-b border-[#ebe3db] bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-3">
            <a href="{{ route('storefront.index') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="Mie Siko" class="h-auto w-32 object-contain sm:w-40">
            </a>
            <nav aria-label="Navigasi pelanggan" class="ml-auto flex shrink-0 flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap text-sm sm:gap-2">
                <a href="{{ route('storefront.index') }}" @if (request()->routeIs('storefront.index')) aria-current="page" @endif class="shrink-0 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('storefront.index') ? 'bg-[#fdf4f3] text-[#762b36] ring-1 ring-[#762b36]/15' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Menu</a>
                <a href="{{ route('orders.lookup') }}" @if (request()->routeIs('orders.lookup', 'orders.lookup.submit', 'orders.track')) aria-current="page" @endif class="shrink-0 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('orders.lookup', 'orders.lookup.submit', 'orders.track') ? 'bg-[#fdf4f3] text-[#762b36] ring-1 ring-[#762b36]/15' : 'text-[#4a433f] hover:bg-[#faf7f3] hover:text-[#762b36]' }}">Lacak Pesanan</a>
                <a href="{{ route('cart.index') }}" @if (request()->routeIs('cart.*')) aria-current="page" @endif class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-[#762b36] px-4 py-2.5 font-semibold text-white shadow-sm transition hover:bg-[#762b36]/90 {{ request()->routeIs('cart.*') ? 'ring-2 ring-[#762b36]/30 ring-offset-1' : '' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Keranjang</span>
                    @if ($cartCount > 0)
                        <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs font-bold tabular-nums">{{ $cartCount }}</span>
                    @endif
                </a>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-5 py-8">
        @if (session('success'))<div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-900">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800"><ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
    <footer class="mt-14 border-t border-[#ebe3db] bg-white/80 py-6 text-center text-xs text-[#7d736d]">
        <span class="font-semibold text-[#762b36]">MIE SIKO</span> · Pemesanan Online &amp; Take Away
    </footer>
@endauth
@stack('scripts')
</body>
</html>
