<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#762b36">
    <link rel="icon" type="image/webp" href="{{ asset('images/logo.webp') }}">
    <title>Masuk - MIESIKO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f3ef] text-[#211d1d] antialiased">
    <main class="flex min-h-screen items-center justify-center px-5 py-10">
        <section style="width:100%;max-width:380px;margin-left:auto;margin-right:auto;" class="overflow-hidden rounded-3xl border border-[#e7dfd8] bg-white shadow-[0_18px_55px_rgba(68,35,35,0.08)]">
            <div style="height:5px;background:#762b36;"></div>
            <div class="p-6 sm:p-8">
                <div class="mb-6 text-center">
                    <img
                        src="{{ asset('images/logo.webp') }}"
                        alt="MIESIKO"
                        style="display:block;width:88px;max-width:100%;height:auto;margin:0 auto;"
                    >
                    <div class="mx-auto mt-4 h-px w-12 bg-[#e7dfd8]"></div>
                    <h1 class="mt-4 text-xl font-semibold tracking-tight">Selamat datang</h1>
                    <p class="mt-2 text-sm leading-6 text-[#746b67]">Masuk ke panel operasional MIESIKO.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-[#393131]">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-[#ddd4ce] bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-[#aaa09a] focus:border-[#762b36] focus:ring-4 focus:ring-[#762b36]/10"
                        >
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-[#393131]">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-xl border border-[#ddd4ce] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aaa09a] focus:border-[#762b36] focus:ring-4 focus:ring-[#762b36]/10"
                        >
                    </div>
                    <label class="group flex cursor-pointer items-center gap-2.5 text-sm text-[#746b67]">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="peer sr-only"
                        >
                        <span class="flex h-4.5 w-4.5 shrink-0 items-center justify-center rounded-md border-2 border-[#cfc4bd] bg-white text-white transition-all duration-150 group-hover:border-[#762b36]/60 peer-checked:border-[#762b36] peer-checked:bg-[#762b36] peer-focus-visible:ring-4 peer-focus-visible:ring-[#762b36]/15 peer-checked:[&>svg]:scale-100 peer-checked:[&>svg]:opacity-100">
                            <svg class="h-3 w-3 scale-75 opacity-0 transition-all duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="select-none group-has-checked:font-medium group-has-checked:text-[#1e1918]">Ingat saya</span>
                    </label>
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#762b36] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#60212b] focus:outline-none focus:ring-4 focus:ring-[#762b36]/20"
                    >
                        Masuk
                    </button>
                </form>

                <p class="mt-5 text-center text-xs text-[#8a817c]">Akses khusus admin dan kasir.</p>
            </div>
        </section>
    </main>
</body>
</html>
