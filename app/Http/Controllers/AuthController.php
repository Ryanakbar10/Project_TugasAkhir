<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\ActivityLog;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegisterSiswa(): View
    {
        return view('auth.register-siswa');
    }

    public function registerSiswa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:siswa,guru'],
            'nis' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'date'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms_accepted' => ['accepted'],
        ], [
            'terms_accepted.accepted' => 'Silakan centang persetujuan ketentuan registrasi terlebih dahulu.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi untuk validasi data sekolah.',
        ]);
        unset($data['terms_accepted']);
        $data['email'] = Str::lower(trim($data['email']));

        $target = $this->findRegistrationTarget($data);

        if (! $target) {
            return back()
                ->withErrors(['nis' => $data['role'] === 'siswa'
                    ? 'NIS atau tanggal lahir tidak sesuai dengan data sekolah.'
                    : 'NIP atau tanggal lahir tidak sesuai dengan data guru sekolah.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        if ($this->targetAlreadyRegistered($target)) {
            return back()
                ->withErrors(['nis' => 'Data ini sudah memiliki akun. Silakan login atau hubungi admin sekolah.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $emailDipakai = User::where('email', $data['email'])
            ->when($target->user_id, fn ($query) => $query->whereKeyNot($target->user_id))
            ->exists();

        if ($emailDipakai) {
            return back()
                ->withErrors(['email' => 'Email sudah digunakan oleh akun lain.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $code = (string) random_int(100000, 999999);

        $request->session()->put('register_siswa_payload', [
            'role' => $data['role'],
            'nis' => $data['nis'],
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
        ]);
        $request->session()->put('register_siswa_otp_hash', Hash::make($code));
        $request->session()->put('register_siswa_otp_expires_at', now()->addMinutes(10)->toDateTimeString());

        try {
            $this->sendRegisterOtp($data['email'], $target->nama, $code);
            $request->session()->forget('register_siswa_debug_code');
        } catch (Throwable) {
            if (! app()->environment('local')) {
                return back()
                    ->withErrors(['email' => 'Kode verifikasi belum bisa dikirim. Periksa konfigurasi Gmail SMTP pada file .env.'])
                    ->withInput($request->except('password', 'password_confirmation'));
            }

            $request->session()->put('register_siswa_debug_code', $code);
        }

        return redirect()
            ->route('siswa.register.otp')
            ->with('success', 'Kode verifikasi registrasi akun sudah dikirim ke email '.$this->maskedEmail($data['email']).'.');
    }

    public function showRegisterOtp(Request $request): View|RedirectResponse
    {
        $payload = $request->session()->get('register_siswa_payload');

        if (! $payload) {
            return redirect()->route('siswa.register');
        }

        return view('auth.verify-register-otp', [
            'email' => $this->maskedEmail($payload['email'] ?? ''),
            'roleLabel' => ($payload['role'] ?? 'siswa') === 'guru' ? 'Guru' : 'Siswa',
            'debugCode' => app()->environment('local') ? $request->session()->get('register_siswa_debug_code') : null,
        ]);
    }

    public function verifyRegisterOtp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $payload = $request->session()->get('register_siswa_payload');
        $codeHash = $request->session()->get('register_siswa_otp_hash');
        $expiresAt = $request->session()->get('register_siswa_otp_expires_at');

        if (! $payload || ! $codeHash || ! $expiresAt) {
            return redirect()->route('siswa.register')->withErrors(['nis' => 'Sesi registrasi berakhir. Silakan isi form registrasi ulang.']);
        }

        if (now()->greaterThan(\Carbon\Carbon::parse($expiresAt)) || ! Hash::check($data['code'], $codeHash)) {
            return back()->withErrors(['code' => 'Kode verifikasi salah atau sudah kedaluwarsa.']);
        }

        try {
            $this->completeRegistration($payload);
        } catch (Throwable $throwable) {
            return redirect()
                ->route('siswa.register')
                ->withErrors(['email' => $throwable->getMessage() ?: 'Registrasi tidak dapat diproses. Silakan isi ulang formulir.']);
        }
        $request->session()->forget([
            'register_siswa_payload',
            'register_siswa_otp_hash',
            'register_siswa_otp_expires_at',
            'register_siswa_debug_code',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login menggunakan email dan password yang sudah didaftarkan.');
    }

    public function resendRegisterOtp(Request $request): RedirectResponse
    {
        $payload = $request->session()->get('register_siswa_payload');

        if (! $payload) {
            return redirect()->route('siswa.register')->withErrors(['nis' => 'Sesi registrasi berakhir. Silakan isi form registrasi ulang.']);
        }

        $target = $this->findRegistrationTarget($payload);

        if (! $target) {
            return redirect()->route('siswa.register')->withErrors(['nis' => 'Data tidak ditemukan. Silakan isi form registrasi ulang.']);
        }

        $code = (string) random_int(100000, 999999);
        $request->session()->put('register_siswa_otp_hash', Hash::make($code));
        $request->session()->put('register_siswa_otp_expires_at', now()->addMinutes(10)->toDateTimeString());

        try {
            $this->sendRegisterOtp($payload['email'], $target->nama, $code);
            $request->session()->forget('register_siswa_debug_code');
        } catch (Throwable) {
            if (! app()->environment('local')) {
                return back()->withErrors(['code' => 'Kode verifikasi belum bisa dikirim ulang. Periksa konfigurasi Gmail SMTP pada file .env.']);
            }

            $request->session()->put('register_siswa_debug_code', $code);
        }

        return back()->with('success', 'Kode verifikasi baru sudah dikirim ke email '.$this->maskedEmail($payload['email']).'.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);
        $data['email'] = Str::lower(trim($data['email']));

        $user = User::where('email', $data['email'])->firstOrFail();
        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $data['email']],
            [
                'token' => Hash::make($code),
                'created_at' => now(),
            ]
        );

        $request->session()->put('password_reset_email', $data['email']);

        try {
            $this->sendPasswordResetOtp($data['email'], $user->name, $code);
            $request->session()->forget('password_reset_debug_code');
        } catch (Throwable) {
            if (! app()->environment('local')) {
                return back()
                    ->withErrors(['email' => 'Kode reset belum bisa dikirim. Periksa konfigurasi Gmail SMTP pada file .env.'])
                    ->withInput();
            }

            $request->session()->put('password_reset_debug_code', $code);
        }

        return redirect()
            ->route('password.otp')
            ->with('success', 'Kode reset kata sandi sudah dikirim ke email '.$this->maskedEmail($data['email']).'.');
    }

    public function showResetOtp(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-password-otp', [
            'email' => $this->maskedEmail($email),
            'debugCode' => app()->environment('local') ? $request->session()->get('password_reset_debug_code') : null,
        ]);
    }

    public function verifyResetOtp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $email = $request->session()->get('password_reset_email');

        if (! $email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi reset kata sandi berakhir. Silakan isi email ulang.']);
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record || ! $record->created_at || now()->diffInMinutes($record->created_at) > 10 || ! Hash::check($data['code'], $record->token)) {
            return back()->withErrors(['code' => 'Kode reset salah atau sudah kedaluwarsa.']);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->where('email', $email)->update([
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        $request->session()->forget(['password_reset_email', 'password_reset_debug_code']);

        return redirect()->route('password.reset', ['token' => $token, 'email' => $email]);
    }

    public function resendResetOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');

        if (! $email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi reset kata sandi berakhir. Silakan isi email ulang.']);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return redirect()->route('password.request')->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($code),
                'created_at' => now(),
            ]
        );

        try {
            $this->sendPasswordResetOtp($email, $user->name, $code);
            $request->session()->forget('password_reset_debug_code');
        } catch (Throwable) {
            if (! app()->environment('local')) {
                return back()->withErrors(['code' => 'Kode reset belum bisa dikirim ulang. Periksa konfigurasi Gmail SMTP pada file .env.']);
            }

            $request->session()->put('password_reset_debug_code', $code);
        }

        return back()->with('success', 'Kode reset baru sudah dikirim ke email '.$this->maskedEmail($email).'.');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'token' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (! $record || ! Hash::check($data['token'], $record->token)) {
            return back()->withErrors(['email' => 'Token reset kata sandi tidak valid.'])->withInput('email');
        }

        if ($record->created_at && now()->diffInMinutes($record->created_at) > 60) {
            return back()->withErrors(['email' => 'Token reset kata sandi sudah kedaluwarsa.'])->withInput('email');
        }

        DB::table('users')->where('email', $data['email'])->update([
            'password' => Hash::make($data['password']),
            'updated_at' => now(),
        ]);

        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diubah. Silakan login menggunakan kata sandi baru.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $credentials['email'] = Str::lower(trim($credentials['email']));

        $user = User::where('email', $credentials['email'])
            ->where('is_active', true)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
        }

        if ($user->role === 'siswa' && ! $user->siswa?->registered_at) {
            return back()
                ->withErrors(['email' => 'Akun siswa belum registrasi. Silakan registrasi siswa terlebih dahulu menggunakan NIS dan tanggal lahir.'])
                ->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        ActivityLog::record('Login', 'Autentikasi', 'User masuk ke sistem.', $request);

        return redirect()->intended($this->dashboardRoute($user));
    }

    public function showLoginOtp(Request $request): RedirectResponse
    {
        return redirect()->route('login')->with('info', 'Verifikasi kode sekarang hanya digunakan saat registrasi akun.');
    }

    public function verifyLoginOtp(Request $request): RedirectResponse
    {
        return redirect()->route('login')->with('info', 'Verifikasi kode sekarang hanya digunakan saat registrasi akun.');
    }

    public function resendLoginOtp(Request $request): RedirectResponse
    {
        return redirect()->route('login')->with('info', 'Verifikasi kode sekarang hanya digunakan saat registrasi akun.');
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLog::record('Logout', 'Autentikasi', 'User keluar dari sistem.', $request);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function sendRegisterOtp(string $email, string $name, string $code): void
    {
        Mail::raw(
            "Halo {$name},\n\nKode verifikasi registrasi akun Presensi Online SMAN 1 Mranggen Anda adalah {$code}.\n\nKode ini berlaku selama 10 menit. Jangan berikan kode ini kepada siapa pun.",
            function ($message) use ($email): void {
                $message->to($email)
                    ->subject('Kode Verifikasi Registrasi Presensi Online');
            }
        );
    }

    private function sendPasswordResetOtp(string $email, string $name, string $code): void
    {
        Mail::raw(
            "Halo {$name},\n\nKode reset kata sandi akun Presensi Online SMAN 1 Mranggen Anda adalah {$code}.\n\nKode ini berlaku selama 10 menit. Abaikan email ini jika Anda tidak meminta reset kata sandi.",
            function ($message) use ($email): void {
                $message->to($email)
                    ->subject('Kode Reset Kata Sandi Presensi Online');
            }
        );
    }

    private function findRegistrationTarget(array $payload): Siswa|Guru|null
    {
        if (($payload['role'] ?? 'siswa') === 'guru') {
            if (empty($payload['tanggal_lahir'])) {
                return null;
            }

            return Guru::where('nip', $payload['nis'])
                ->whereDate('tanggal_lahir', $payload['tanggal_lahir'])
                ->first();
        }

        if (empty($payload['tanggal_lahir'])) {
            return null;
        }

        return Siswa::where('nis', $payload['nis'])
            ->whereDate('tanggal_lahir', $payload['tanggal_lahir'])
            ->first();
    }

    private function targetAlreadyRegistered(Siswa|Guru $target): bool
    {
        if ($target instanceof Siswa) {
            return (bool) ($target->registered_at && $target->user_id);
        }

        return (bool) $target->user_id;
    }

    private function completeRegistration(array $payload): void
    {
        $target = $this->findRegistrationTarget($payload);

        if (! $target) {
            throw new \RuntimeException('Data registrasi tidak ditemukan.');
        }

        if ($this->targetAlreadyRegistered($target)) {
            throw new \RuntimeException('Data ini sudah memiliki akun.');
        }

        $emailDipakai = User::where('email', $payload['email'])
            ->when($target->user_id, fn ($query) => $query->whereKeyNot($target->user_id))
            ->exists();

        if ($emailDipakai) {
            throw new \RuntimeException('Email sudah digunakan oleh akun lain.');
        }

        DB::transaction(function () use ($payload, $target): void {
            $user = $target->user_id ? User::find($target->user_id) : null;
            $role = $target instanceof Guru ? 'guru' : 'siswa';

            if ($user) {
                $user->update([
                    'name' => $target->nama,
                    'email' => $payload['email'],
                    'password' => $payload['password_hash'],
                    'role' => $role,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]);
            } else {
                $user = User::create([
                    'name' => $target->nama,
                    'email' => $payload['email'],
                    'password' => $payload['password_hash'],
                    'role' => $role,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]);
            }

            $target->user_id = $user->id;

            if ($target instanceof Siswa) {
                $target->registered_at = now();
            }

            $target->save();
        });
    }

    private function dashboardRoute(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            'guru' => route('guru.dashboard'),
            default => route('siswa.dashboard'),
        };
    }

    private function maskedEmail(string $email): string
    {
        if (! str_contains($email, '@')) {
            return $email;
        }

        [$name, $domain] = explode('@', $email, 2);

        return Str::substr($name, 0, 2).'***@'.$domain;
    }
}
