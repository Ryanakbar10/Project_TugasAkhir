<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Akun</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-slate-900 font-sans text-slate-900">
    <div class="fixed -inset-4 bg-cover bg-center blur-[3px]" style="background-image: url('{{ asset('images/sman1-mranggen-bg.jpg') }}');"></div>
    <div class="fixed inset-0 bg-slate-950/55"></div>

    <main class="relative z-10 flex min-h-dvh items-center justify-center px-4 py-8">
        <form class="w-full max-w-md rounded-2xl bg-white/95 p-6 shadow-2xl shadow-slate-950/30 ring-1 ring-white/70 backdrop-blur sm:p-7" method="post" action="{{ route('siswa.register.store') }}" id="register-form">
            @csrf

            <div class="mb-6 text-center">
                <img class="mx-auto mb-4 h-20 w-20 rounded-2xl bg-white p-2 shadow-lg shadow-slate-950/10 ring-1 ring-slate-200" src="{{ asset('images/image.png') }}" alt="Logo SMA Negeri 1 Mranggen">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Akun Sekolah</p>
                <h1 class="mt-2 text-2xl font-bold leading-tight text-slate-950">Registrasi Akun</h1>
                <p class="mt-1 text-sm leading-relaxed text-slate-500">Daftarkan akun siswa atau guru memakai NIS/NIP dan tanggal lahir sesuai data resmi sekolah.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="mb-4">
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="role">Jenis Akun</label>
                <select class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="role" name="role" required>
                    <option value="siswa" @selected(old('role', 'siswa') === 'siswa')>Siswa</option>
                    <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                </select>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="nis">NIS/NIP</label>
                    <input class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="nis" type="text" name="nis" value="{{ old('nis') }}" required autofocus>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">Isi NIS untuk siswa atau NIP untuk guru.</p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="tanggal_lahir">Tanggal Lahir</label>
                    <input class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">Dipakai untuk mencocokkan data siswa atau guru.</p>
                </div>
            </div>

            <div class="mt-4">
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">Email</label>
                <input class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>

            <div class="mt-4">
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">Password</label>
                <input class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="password" type="password" name="password" autocomplete="new-password" required>
            </div>

            <div class="mt-4">
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="password_confirmation">Konfirmasi Password</label>
                <input class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>

            <label class="mt-5 flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-relaxed text-slate-600 transition hover:border-blue-200 hover:bg-blue-50">
                <input class="mt-1 h-5 w-5 shrink-0 rounded border-slate-300 text-blue-600 focus:ring-blue-500" type="checkbox" name="terms_accepted" required>
                <span>Dengan ini saya memahami dan menyetujui ketentuan registrasi akun sekolah.</span>
            </label>

            <button class="mt-6 flex h-11 w-full items-center justify-center rounded-lg bg-blue-600 px-4 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200" type="submit">Daftar Sekarang</button>

            <div class="mt-5 text-center">
                <a class="text-sm font-semibold text-blue-700 underline-offset-4 hover:underline" href="{{ route('login') }}">Sudah punya akun? Login</a>
            </div>
        </form>
    </main>

</body>
</html>
