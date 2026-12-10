<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/webp" href="{{ asset('images/logo.webp') }}">
    <title>Masuk - MIESIKO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f3ef] text-[#211d1d] antialiased">
    <main class="flex min-h-screen items-center justify-center px-5 py-12">
        <section class="w-full max-w-md rounded-3xl border border-[#e7dfd8] bg-white p-8 shadow-sm sm:p-10">
            <div class="mb-8 text-center">
                <img src="{{ asset('images/mie-siko-logo.webp') }}" alt="MIESIKO - Pesan online, Take Away"
                    class="mx-auto h-auto w-56 max-w-full object-contain">
                <h1 class="mt-6 text-3xl font-semibold tracking-tight">Selamat datang</h1>
                <p class="mt-2 text-sm leading-6 text-[#746b67]">Masuk ke panel operasional MIESIKO.</p>
            </div>
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    {{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">@csrf
                <div><label for="email" class="mb-2 block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username"
                        class="w-full rounded-xl border border-[#ddd4ce] bg-white px-4 py-3 outline-none transition focus:border-[#762b36] focus:ring-2 focus:ring-[#762b36]/10">
                </div>
                <div><label for="password" class="mb-2 block text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="w-full rounded-xl border border-[#ddd4ce] bg-white px-4 py-3 outline-none transition focus:border-[#762b36] focus:ring-2 focus:ring-[#762b36]/10">
                </div>
                <label class="flex items-center gap-2 text-sm text-[#746b67]"><input type="checkbox" name="remember"
                        value="1" class="rounded border-[#cfc4bd] text-[#762b36] focus:ring-[#762b36]">Ingat
                    saya</label>
                <button type="submit"
                    class="w-full rounded-xl bg-[#762b36] px-4 py-3 font-semibold text-white transition hover:bg-[#60212b] focus:outline-none focus:ring-2 focus:ring-[#762b36] focus:ring-offset-2">Masuk</button>
            </form>
            <p class="mt-8 text-center text-xs text-[#8a817c]">Akses khusus admin dan kasir.</p>
        </section>
    </main>
</body>

</html>