@extends('layouts.app')

@section('title', 'Profil Saya - Mie Siko')

@section('content')
<div class="mx-auto max-w-2xl">
    <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Pengaturan akun</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#1e1918]">Profil &amp; Ganti Password</h1>
    <section class="mt-6 overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-xs">
        <div class="flex items-center gap-4 border-b border-[#f0e9e2] bg-[#fcfaf8] px-6 py-5">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#762b36] text-base font-bold uppercase text-white">
                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <p class="text-base font-bold text-[#1e1918]">{{ auth()->user()->name }}</p>
                <p class="mt-0.5 text-sm text-[#6d645f]">{{ auth()->user()->email }} · <span class="font-semibold text-[#762b36]">{{ strtoupper(auth()->user()->role) }}</span></p>
            </div>
        </div>
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4 p-6">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Password saat ini</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                    class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Password baru</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                    class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
            </div>
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-[#3b3532]">Konfirmasi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                    class="w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-4 py-3 text-sm outline-none transition focus:border-[#762b36] focus:bg-white focus:ring-4 focus:ring-[#762b36]/10">
            </div>
            <button class="rounded-xl bg-[#762b36] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e202a]">Simpan Password Baru</button>
        </form>
    </section>
</div>
@endsection
