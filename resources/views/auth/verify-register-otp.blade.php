<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Registrasi Akun</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-slate-900 font-sans text-slate-900">
    <div class="fixed -inset-4 bg-cover bg-center blur-[3px]" style="background-image: url('{{ asset('images/sman1-mranggen-bg.jpg') }}');"></div>
    <div class="fixed inset-0 bg-slate-950/55"></div>

    <main class="relative z-10 flex min-h-dvh items-center justify-center px-4 py-8">
        <section class="w-full max-w-sm rounded-2xl bg-white/95 p-6 shadow-2xl shadow-slate-950/30 ring-1 ring-white/70 backdrop-blur sm:p-7">
            <div class="mb-6 text-center">
                <img class="mx-auto mb-4 h-20 w-20 rounded-2xl bg-white p-2 shadow-lg shadow-slate-950/10 ring-1 ring-slate-200" src="{{ asset('images/image.png') }}" alt="Logo SMA Negeri 1 Mranggen">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Verifikasi {{ $roleLabel ?? 'Akun' }}</p>
                <h1 class="mt-2 text-2xl font-bold leading-tight text-slate-950">Masukkan Kode</h1>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">Kode 6 digit sudah dikirim ke {{ $email }} dan berlaku selama 10 menit.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-relaxed text-emerald-700">{{ session('success') }}</div>
            @endif

            @if(!empty($debugCode))
                <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-800">
                    <p class="font-semibold">Mode lokal</p>
                    <p class="mt-1">Gmail belum berhasil mengirim kode. Gunakan kode berikut untuk testing:</p>
                    <p class="mt-3 rounded-xl bg-white px-4 py-3 text-center text-2xl font-bold tracking-[0.4em] text-amber-900 ring-1 ring-amber-100">{{ $debugCode }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="post" action="{{ route('siswa.register.otp.verify') }}" id="otp-form">
                @csrf
                <div class="mb-5">
                    <label class="mb-3 block text-sm font-semibold text-slate-700" for="code">Kode Verifikasi</label>
                    <input type="hidden" name="code" id="code" value="{{ old('code') }}">

                    <div id="otp-boxes" style="display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 8px;">
                        @for($i = 0; $i < 6; $i++)
                            <input
                                class="h-12 min-w-0 rounded-lg border border-slate-300 bg-white text-center text-xl font-bold outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100 sm:h-14 sm:text-2xl"
                                type="text"
                                inputmode="numeric"
                                maxlength="1"
                                autocomplete="one-time-code"
                                aria-label="Digit {{ $i + 1 }}"
                                data-otp-input
                                @if($i === 0) autofocus @endif
                            >
                        @endfor
                    </div>
                </div>

                <button class="flex h-12 w-full items-center justify-center rounded-xl bg-blue-600 px-4 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200" type="submit">Verifikasi</button>
            </form>

            <form class="mt-3" method="post" action="{{ route('siswa.register.otp.resend') }}">
                @csrf
                <button class="flex h-12 w-full items-center justify-center rounded-xl bg-slate-100 px-4 text-sm font-bold text-slate-700 transition hover:bg-slate-200" type="submit">Kirim Ulang Kode</button>
            </form>

            <div class="mt-5 text-center">
                <a class="inline-block text-sm font-semibold text-blue-700 underline-offset-4 hover:underline" href="{{ route('siswa.register') }}">Kembali ke registrasi</a>
            </div>
        </section>
    </main>

    <script>
        const otpInputs = Array.from(document.querySelectorAll('[data-otp-input]'));
        const hiddenCode = document.getElementById('code');
        const otpForm = document.getElementById('otp-form');

        const syncCode = () => {
            hiddenCode.value = otpInputs.map((input) => input.value.trim()).join('');
        };

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/[^0-9]/g, '').slice(0, 1);
                syncCode();

                if (input.value && otpInputs[index + 1]) {
                    otpInputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !input.value && otpInputs[index - 1]) {
                    otpInputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', (event) => {
                event.preventDefault();
                const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);

                pasted.split('').forEach((digit, pastedIndex) => {
                    if (otpInputs[pastedIndex]) {
                        otpInputs[pastedIndex].value = digit;
                    }
                });

                syncCode();
                const nextIndex = Math.min(pasted.length, otpInputs.length - 1);
                if (otpInputs[nextIndex]) {
                    otpInputs[nextIndex].focus();
                }
            });
        });

        otpForm.addEventListener('submit', () => {
            syncCode();
        });

        syncCode();
    </script>
</body>
</html>
