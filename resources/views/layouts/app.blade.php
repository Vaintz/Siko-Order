<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/webp" href="{{ asset('images/miesiko-favicon.webp') }}">
    <title>@yield('title', 'MIESIKO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f3ef] text-[#211d1d] antialiased">
    <header class="border-b border-[#e7dfd8] bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3">
            <a href="{{ auth()->check() ? route('dashboard') : route('storefront.index') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/miesiko-favicon.webp') }}" alt="MIESIKO - Pesan online, Take Away" class="h-auto w-28 object-contain sm:w-32">
            </a>
            <nav class="flex flex-wrap items-center justify-end gap-2 text-sm sm:gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-[#762b36]">Dashboard</a>
                    <a href="{{ route('menu.index') }}" class="hover:text-[#762b36]">Menu</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('reports.sales') }}" class="hover:text-[#762b36]">Laporan</a>
                        <a href="{{ route('staff.index') }}" class="hover:text-[#762b36]">Akun Kasir</a>
                    @endif
                    <a href="{{ route('pos.create') }}" class="hover:text-[#762b36]">POS Kasir</a>
                    <span class="hidden text-[#746b67] sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="rounded-xl border border-[#ddd4ce] px-4 py-2 font-medium hover:bg-[#f6f3ef]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('storefront.index') }}" class="hover:text-[#762b36]">Menu</a>
                    <a href="{{ route('cart.index') }}" class="rounded-xl bg-[#762b36] px-4 py-2 font-semibold text-white">Keranjang</a>
                @endauth
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-5 py-8">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
