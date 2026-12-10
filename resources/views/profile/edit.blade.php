@extends('layouts.app')

@section('title', 'Profil Saya - Mie Siko')

@section('content')
<div class="mx-auto max-w-2xl">
    <p class="text-sm font-medium text-[#762b36]">Pengaturan akun</p>
    <h1 class="mt-1 text-3xl font-semibold tracking-tight">Profil & Ganti Password</h1>
    <section class="mt-6 rounded-2xl border border-[#e7dfd8] bg-white p-6">
        <p class="font-semibold">{{ auth()->user()->name }}</p>
        <p class="mt-1 text-sm text-[#746b67]">{{ auth()->user()->email }} · {{ strtoupper(auth()->user()->role) }}</p>
        <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <div><label for="current_password" class="mb-1 block text-sm font-medium">Password saat ini</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-[#ddd4ce] px-3 py-3"></div>
            <div><label for="password" class="mb-1 block text-sm font-medium">Password baru</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-[#ddd4ce] px-3 py-3"></div>
            <div><label for="password_confirmation" class="mb-1 block text-sm font-medium">Konfirmasi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-[#ddd4ce] px-3 py-3"></div>
            <button class="rounded-xl bg-[#762b36] px-5 py-3 text-sm font-semibold text-white">Simpan Password</button>
        </form>
    </section>
</div>
@endsection
