<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/webp" href="{{ asset('images/mie-siko-logo.webp') }}">
    <title>@yield('title', 'Mie Siko')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f3ef] text-[#211d1d] antialiased">
    <header class="border-b border-[#e7dfd8] bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3">
            <a href="{{ auth()->check() ? route('dashboard') : route('storefront.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="Logo Mie Siko" class="h-14 w-14 rounded-full object-cover">
                <span>
                    <span class="block text-sm font-bold uppercase tracking-wide text-[#762b36]">Mie Siko</span>
                    <span class="mt-1 block text-xs text-[#746b67]">{{ auth()->check() ? 'Panel operasional' : 'Pemesanan Take Away' }}</span>
                </span>
            </a>
            <nav class="flex items-center gap-4 text-sm">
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
