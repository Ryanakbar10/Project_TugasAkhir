<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-slate-900 font-sans text-slate-900">
    <div class="fixed -inset-4 bg-cover bg-center blur-[3px]" style="background-image: url('{{ asset('images/sman1-mranggen-bg.jpg') }}');"></div>
    <div class="fixed inset-0 bg-slate-950/55"></div>

    <main class="relative z-10 flex min-h-dvh items-center justify-center px-4 py-8">
        <section class="w-full max-w-sm rounded-2xl bg-white/95 p-6 shadow-2xl shadow-slate-950/30 ring-1 ring-white/70 backdrop-blur sm:p-7">
            <div class="mb-6 text-center">
                <img class="mx-auto mb-4 h-20 w-20 rounded-2xl bg-white p-2 shadow-lg shadow-slate-950/10 ring-1 ring-slate-200" src="{{ asset('images/image.png') }}" alt="Logo SMA Negeri 1 Mranggen">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Verifikasi Login</p>
                <h1 class="mt-2 text-2xl font-bold leading-tight text-slate-950">Masukkan Kode</h1>
                <p class="mt-1 text-sm leading-relaxed text-slate-500">Kode 6 digit sudah dikirim ke {{ $email }} dan berlaku selama 5 menit.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-relaxed text-emerald-700">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="post" action="{{ route('login.otp.verify') }}">
                @csrf
                <div class="mb-5">
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="code">Kode Verifikasi</label>
                    <input class="h-12 w-full rounded-lg border border-slate-300 bg-white px-3 text-center text-2xl font-bold tracking-[0.35em] outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="code" type="text" name="code" value="{{ old('code') }}" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
                </div>

                <button class="flex h-11 w-full items-center justify-center rounded-lg bg-blue-600 px-4 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200" type="submit">Verifikasi</button>
            </form>

            <form class="mt-3" method="post" action="{{ route('login.otp.resend') }}">
                @csrf
                <button class="flex h-11 w-full items-center justify-center rounded-lg bg-slate-100 px-4 text-sm font-bold text-slate-700 transition hover:bg-slate-200" type="submit">Kirim Ulang Kode</button>
            </form>

            <div class="mt-5 text-center">
                <a class="inline-block text-sm font-semibold text-blue-700 underline-offset-4 hover:underline" href="{{ route('login') }}">Kembali ke login</a>
            </div>
        </section>
    </main>
</body>
</html>
