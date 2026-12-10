@extends('layouts.app')

@section('title', 'Manajemen Kasir - Mie Siko')

@section('content')
<div class="mb-8">
    <p class="text-sm font-medium text-[#762b36]">Pengaturan akses</p>
    <h1 class="mt-1 text-3xl font-semibold tracking-tight">Manajemen Akun Kasir</h1>
    <p class="mt-2 text-sm text-[#746b67]">Buat akun kasir dan kelola status akses staf operasional.</p>
</div>
<section class="mb-8 rounded-2xl border border-[#e7dfd8] bg-white p-5 shadow-sm">
    <h2 class="text-lg font-semibold">Tambah Kasir</h2>
    <form method="POST" action="{{ route('staff.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
        @csrf
        <label class="block text-sm font-medium">Nama<input name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2"></label>
        <label class="block text-sm font-medium">Email<input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2"></label>
        <label class="block text-sm font-medium">Password awal<input type="password" name="password" required minlength="8" class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2"></label>
        <label class="block text-sm font-medium">Konfirmasi password<input type="password" name="password_confirmation" required minlength="8" class="mt-1 w-full rounded-xl border border-[#ddd4ce] px-3 py-2"></label>
        <div class="md:col-span-2"><button class="rounded-xl bg-[#762b36] px-5 py-2.5 text-sm font-semibold text-white">Buat Akun Kasir</button></div>
    </form>
</section>
<section class="overflow-hidden rounded-2xl border border-[#e7dfd8] bg-white shadow-sm">
    <div class="border-b border-[#eee8e3] px-5 py-4"><h2 class="text-lg font-semibold">Daftar Kasir</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#f8f5f2] text-xs text-[#746b67]"><tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Status Akun</th><th class="px-5 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-[#eee8e3]">
            @forelse ($staff as $cashier)
                <tr>
                    <td class="px-5 py-4 font-medium">{{ $cashier->name }}</td>
                    <td class="px-5 py-4">{{ $cashier->email }}</td>
                    <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $cashier->isActive() ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">{{ $cashier->isActive() ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="px-5 py-4">
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('staff.update', $cashier) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $cashier->isActive() ? 0 : 1 }}"><button class="rounded-lg border border-[#ddd4ce] px-3 py-2 text-xs font-semibold">{{ $cashier->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                            <form method="POST" action="{{ route('staff.reset-password', $cashier) }}" onsubmit="return confirm('Reset password kasir ini? Password sementara akan ditampilkan satu kali.');">@csrf<button class="rounded-lg border border-[#762b36] px-3 py-2 text-xs font-semibold text-[#762b36]">Reset Password</button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-6 text-center text-[#746b67]">Belum ada akun kasir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
