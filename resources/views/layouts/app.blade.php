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
<body class="min-h-screen bg-[#f6f3ef] text-[#211d1d] antialiased">
<header class="border-b border-[#e7dfd8] bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-3">
        <a href="{{ auth()->check() ? route('dashboard') : route('storefront.index') }}" class="flex shrink-0 items-center">
            <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="Mie Siko" class="h-auto w-32 object-contain sm:w-40">
        </a>
        <nav class="flex flex-wrap items-center justify-end gap-2 text-sm sm:gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 hover:bg-[#f6f3ef]">Dashboard</a>
                <a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2 hover:bg-[#f6f3ef]">Daftar Pesanan</a>
                <a href="{{ route('pos.create') }}" class="rounded-lg px-3 py-2 hover:bg-[#f6f3ef]">POS Kasir</a>
                @if (auth()->user()->isAdmin())
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded-lg px-3 py-2 hover:bg-[#f6f3ef]">Operasional ▾</summary>
                        <div class="absolute right-0 z-20 mt-2 min-w-48 rounded-xl border border-[#e7dfd8] bg-white p-2 shadow-lg">
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('dashboard') }}">Dashboard & Pesanan</a>
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('pos.create') }}">POS Kasir</a>
                        </div>
                    </details>
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded-lg px-3 py-2 hover:bg-[#f6f3ef]">Kelola Menu ▾</summary>
                        <div class="absolute right-0 z-20 mt-2 min-w-48 rounded-xl border border-[#e7dfd8] bg-white p-2 shadow-lg">
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('menu.index') }}">Daftar Menu</a>
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('variants.index') }}">Varian</a>
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('levels.index') }}">Level Pedas</a>
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('toppings.index') }}">Topping</a>
                        </div>
                    </details>
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded-lg px-3 py-2 hover:bg-[#f6f3ef]">Laporan ▾</summary>
                        <div class="absolute right-0 z-20 mt-2 min-w-48 rounded-xl border border-[#e7dfd8] bg-white p-2 shadow-lg">
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('reports.sales') }}">Laporan Penjualan</a>
                            <a class="block rounded-lg px-3 py-2 hover:bg-[#f6f3ef]" href="{{ route('staff.index') }}">Manajemen Kasir</a>
                        </div>
                    </details>
                @endif
                <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 hover:bg-[#f6f3ef]">Profil</a>
                <span class="hidden text-[#746b67] sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-xl border border-[#ddd4ce] px-4 py-2 font-medium hover:bg-[#f6f3ef]">Keluar</button></form>
            @else
                <a href="{{ route('storefront.index') }}" class="hover:text-[#762b36]">Menu</a>
                <a href="{{ route('cart.index') }}" class="rounded-xl bg-[#762b36] px-4 py-2 font-semibold text-white">Keranjang</a>
            @endauth
        </nav>
    </div>
</header>
<main class="mx-auto max-w-7xl px-5 py-8">
    @if (session('success'))<div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>@endif
    @if (session('temporary_password'))
        <div class="mb-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <strong>Password sementara untuk {{ session('temporary_password.name') }}:</strong>
            <code class="ml-2 select-all font-bold">{{ session('temporary_password.password') }}</code>
            <p class="mt-1">Salin sekarang dan berikan langsung kepada kasir. Password ini hanya ditampilkan sekali; kasir harus segera menggantinya melalui Profil.</p>
        </div>
    @endif
    @if ($errors->any())<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
