<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Presensi Online SMAN 1 Mranggen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-gradient-to-br from-slate-700 via-sky-800 to-teal-600 px-4 py-8 font-sans text-slate-900 sm:grid sm:place-items-center">
    <main class="mx-auto w-full max-w-sm rounded-xl bg-white p-6 text-center shadow-2xl shadow-slate-950/20 sm:p-8">
        <img class="mx-auto mb-3 h-20 w-20 rounded-2xl bg-white p-2 shadow-lg shadow-slate-950/10" src="{{ asset('images/logo-sman1-mranggen.svg') }}" alt="Logo SMA Negeri 1 Mranggen">
        <h1 class="text-2xl font-bold text-slate-950">Presensi Online</h1>
        <p class="mt-1 text-sm text-slate-500">SMA Negeri 1 Mranggen</p>
        <a class="btn mt-6 w-full" href="{{ route('login') }}">Masuk ke Sistem</a>
    </main>
</body>
</html>
