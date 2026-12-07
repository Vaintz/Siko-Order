@extends('layouts.app')

@section('title', 'Dashboard - Mie Siko')

@section('content')
<div class="rounded-3xl border border-[#e7dfd8] bg-white p-8 shadow-sm">
    <p class="text-sm text-[#746b67]">Selamat datang, {{ auth()->user()->name }}</p>
    <h1 class="mt-2 text-3xl font-semibold tracking-tight">Dashboard Mie Siko</h1>
    <div class="mt-5 inline-flex rounded-full bg-[#f4e9e8] px-3 py-1 text-sm font-medium capitalize text-[#762b36]">{{ auth()->user()->role }}</div>
    <p class="mt-6 max-w-2xl text-sm leading-6 text-[#746b67]">Kelola katalog produk dan ketersediaan menu dari satu tempat.</p>
    <a href="{{ route('menu.index') }}" class="mt-6 inline-flex rounded-xl bg-[#762b36] px-5 py-3 text-sm font-semibold text-white hover:bg-[#5e202a]">Buka Manajemen Menu</a>
</div>
@endsection
