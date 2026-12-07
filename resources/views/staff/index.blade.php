@extends('layouts.app')

@section('title', 'Manajemen Kasir - Mie Siko')

@section('content')
<div class="mb-8">
    <p class="text-sm font-medium text-[#762b36]">Pengaturan akses</p>
    <h1 class="mt-1 text-3xl font-semibold tracking-tight">Manajemen Akun Kasir</h1>
    <p class="mt-2 text-sm text-[#746b67]">Buat akun kasir dan kelola akses staf operasional.</p>
</div>

<section class="mb-8 rounded-2xl border border-[#e7dfd8] bg-white p-5 shadow-sm">
    <h2 class="text-lg font-semibold">Tambah Kasir</h2>
    <form method="POST" action="{{ route('staff.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
        @csrf
        <label class="block text-sm font-medium">Nama
            <input name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Email
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Password
            <input type="password" name="password" required minlength="8" class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Konfirmasi Password
            <input type="password" name="password_confirmation" required minlength="8" class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
        </label>
        <div class="md:col-span-2">
            <button class="rounded-xl bg-[#762b36] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#5e202a]">Buat Akun Kasir</button>
        </div>
    </form>
</section>

<section class="overflow-hidden rounded-2xl border border-[#e7dfd8] bg-white shadow-sm">
    <div class="border-b border-[#eee8e3] px-5 py-4">
        <h2 class="text-lg font-semibold">Daftar Kasir</h2>
    </div>
    <div class="divide-y divide-[#f0ebe7]">
        @forelse ($staff as $cashier)
            <form method="POST" action="{{ route('staff.update', $cashier) }}" class="grid gap-3 px-5 py-5 md:grid-cols-[1fr_1fr_1fr_auto] md:items-end">
                @csrf
                @method('PATCH')
                <label class="block text-sm font-medium">Nama
                    <input name="name" value="{{ $cashier->name }}" required class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Email
                    <input type="email" name="email" value="{{ $cashier->email }}" required class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Password baru <span class="font-normal text-[#746b67]">(opsional)</span>
                    <input type="password" name="password" minlength="8" class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
                    <input type="password" name="password_confirmation" minlength="8" placeholder="Konfirmasi password baru" class="mt-2 w-full rounded-xl border border-[#ddd4ce] px-3 py-2">
                </label>
                <div class="flex flex-wrap items-center gap-3">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked($cashier->isActive()) class="rounded border-[#ddd4ce]">
                        Aktif
                    </label>
                    <button class="rounded-xl border border-[#762b36] px-4 py-2 text-sm font-semibold text-[#762b36] hover:bg-[#f8f1f0]">Simpan</button>
                </div>
            </form>
        @empty
            <p class="px-5 py-6 text-sm text-[#746b67]">Belum ada akun kasir.</p>
        @endforelse
    </div>
</section>
@endsection
