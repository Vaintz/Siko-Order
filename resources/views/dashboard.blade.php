<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Mie Siko</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="min-h-screen bg-[#f6f3ef] text-[#211d1d] antialiased">
<header class="border-b border-[#e7dfd8] bg-white"><div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
<div><p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#762b36]">Mie Siko</p><p class="mt-1 text-sm text-[#746b67]">Panel operasional</p></div>
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="rounded-xl border border-[#ddd4ce] px-4 py-2 text-sm font-medium transition hover:bg-[#f6f3ef]">Keluar</button></form>
</div></header><main class="mx-auto max-w-7xl px-5 py-10"><div class="rounded-3xl border border-[#e7dfd8] bg-white p-8 shadow-sm">
<p class="text-sm text-[#746b67]">Selamat datang, {{ auth()->user()->name }}</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Dashboard Mie Siko</h1>
<div class="mt-5 inline-flex rounded-full bg-[#f4e9e8] px-3 py-1 text-sm font-medium capitalize text-[#762b36]">{{ auth()->user()->role }}</div>
<p class="mt-6 max-w-2xl text-sm leading-6 text-[#746b67]">Fondasi autentikasi sudah aktif. Modul menu, pesanan, antrean, dan laporan akan ditambahkan pada tahap berikutnya.</p>
</div></main></body></html>
