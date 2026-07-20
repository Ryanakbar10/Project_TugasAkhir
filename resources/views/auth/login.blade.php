<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Presensi Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-slate-900 font-sans text-slate-900">
    <div class="fixed -inset-4 bg-cover bg-center blur-[3px]" style="background-image: url('{{ asset('images/sman1-mranggen-bg.jpg') }}');"></div>
    <div class="fixed inset-0 bg-slate-950/55"></div>

    <main class="relative z-10 flex min-h-dvh items-center justify-center px-4 py-8">
        <form class="w-full max-w-sm rounded-2xl bg-white/95 p-6 shadow-2xl shadow-slate-950/30 ring-1 ring-white/70 backdrop-blur sm:p-7" method="post" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-6 text-center">
                <img class="mx-auto mb-4 h-20 w-20 rounded-2xl bg-white p-2 shadow-lg shadow-slate-950/10 ring-1 ring-slate-200" src="{{ asset('images/image.png') }}" alt="Logo SMA Negeri 1 Mranggen">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Sistem Presensi Online</p>
                <h1 class="mt-2 text-2xl font-bold leading-tight text-slate-950">Presensi Online</h1>
                <p class="mt-1 text-sm text-slate-500">SMA Negeri 1 Mranggen</p>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-relaxed text-emerald-700">{{ session('success') }}</div>
            @endif

            @if(session('info'))
                <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm leading-relaxed text-blue-700">{{ session('info') }}</div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="mb-4">
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">Email</label>
                <input class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>

            <div class="mb-5">
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">Password</label>
                <input class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="password" type="password" name="password" autocomplete="current-password" required>
            </div>

            <button class="flex h-11 w-full items-center justify-center rounded-lg bg-blue-600 px-4 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200" type="submit">Login</button>

            <div class="mt-5 space-y-2 text-center">
                <p class="text-sm text-slate-500">Belum memiliki akun? <a class="font-bold text-blue-700 underline-offset-4 hover:underline" href="{{ route('siswa.register') }}">Daftar akun</a></p>
                <a class="inline-block text-sm font-semibold text-blue-700 underline-offset-4 hover:underline" href="{{ route('password.request') }}">Lupa password?</a>
            </div>
        </form>
    </main>
</body>
</html>
