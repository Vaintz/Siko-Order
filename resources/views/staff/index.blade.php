@extends('layouts.app')

@section('title', 'Manajemen Kasir - Mie Siko')

@section('content')
<div class="mb-8">
    <p class="text-xs font-semibold uppercase tracking-widest text-[#762b36]">Pengaturan akses</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#1e1918]">Manajemen Akun Kasir</h1>
    <p class="mt-1.5 text-sm text-[#6d645f]">Buat akun kasir baru, aktifkan/nonaktifkan akses, atau reset password sementara.</p>
</div>
<section class="mb-8 overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-xs">
    <div class="border-b border-[#f0e9e2] bg-[#fcfaf8] px-6 py-4">
        <h2 class="text-base font-bold text-[#1e1918]">Tambah Kasir Baru</h2>
    </div>
    <form method="POST" action="{{ route('staff.store') }}" class="grid gap-4 p-6 md:grid-cols-2">
        @csrf
        <label class="block text-sm font-medium text-[#3b3532]">Nama<input name="name" value="{{ old('name') }}" required placeholder="Nama lengkap kasir" class="mt-1.5 w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white"></label>
        <label class="block text-sm font-medium text-[#3b3532]">Email<input type="email" name="email" value="{{ old('email') }}" required placeholder="kasir@miesiko.id" class="mt-1.5 w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white"></label>
        <label class="block text-sm font-medium text-[#3b3532]">Password awal<input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="mt-1.5 w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white"></label>
        <label class="block text-sm font-medium text-[#3b3532]">Konfirmasi password<input type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi password" class="mt-1.5 w-full rounded-xl border border-[#e2d9d0] bg-[#fcfaf8] px-3.5 py-2.5 text-sm outline-none transition focus:border-[#762b36] focus:bg-white"></label>
        <div class="pt-1 md:col-span-2"><button class="rounded-xl bg-[#762b36] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#5e202a]">Buat Akun Kasir</button></div>
    </form>
</section>
<section class="overflow-hidden rounded-3xl border border-[#ebe3db] bg-white shadow-xs">
    <div class="border-b border-[#f0e9e2] bg-[#fcfaf8] px-6 py-4"><h2 class="text-base font-bold text-[#1e1918]">Daftar Kasir</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#f0e9e2] bg-[#fcfaf8] text-xs font-semibold uppercase tracking-wider text-[#6d645f]"><tr><th class="px-6 py-3.5">Nama</th><th class="px-6 py-3.5">Email</th><th class="px-6 py-3.5">Status Akun</th><th class="px-6 py-3.5 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-[#f2ebe4]">
            @forelse ($staff as $cashier)
                <tr class="transition hover:bg-[#fcfaf8]">
                    <td class="px-6 py-4 font-semibold text-[#1e1918]">{{ $cashier->name }}</td>
                    <td class="px-6 py-4 text-[#4a433f]">{{ $cashier->email }}</td>
                    <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $cashier->isActive() ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }}">{{ $cashier->isActive() ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap justify-end gap-2">
                            <form method="POST" action="{{ route('staff.update', $cashier) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $cashier->isActive() ? 0 : 1 }}"><button class="rounded-xl border border-[#e2d9d0] bg-white px-3 py-1.5 text-xs font-semibold text-[#4a433f] transition hover:border-[#762b36] hover:text-[#762b36]">{{ $cashier->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                            <form method="POST" action="{{ route('staff.reset-password', $cashier) }}" onsubmit="return confirm('Reset password kasir ini? Password sementara akan ditampilkan satu kali.');">@csrf<button class="rounded-xl border border-[#762b36]/40 bg-[#fdf4f3] px-3 py-1.5 text-xs font-semibold text-[#762b36] transition hover:bg-[#762b36] hover:text-white">Reset Password</button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-[#6d645f]">Belum ada akun kasir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
