<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\ProfileController as GuruProfileController;
use App\Http\Controllers\Guru\PresensiController as GuruPresensiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PresensiController as SiswaPresensiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route(auth()->user()->role.'.dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/login/verifikasi', [AuthController::class, 'showLoginOtp'])->name('login.otp');
    Route::post('/login/verifikasi', [AuthController::class, 'verifyLoginOtp'])->name('login.otp.verify');
    Route::post('/login/kirim-ulang-kode', [AuthController::class, 'resendLoginOtp'])->name('login.otp.resend');
    Route::get('/registrasi-siswa', [AuthController::class, 'showRegisterSiswa'])->name('siswa.register');
    Route::post('/registrasi-siswa', [AuthController::class, 'registerSiswa'])->name('siswa.register.store');
    Route::get('/registrasi-siswa/verifikasi', [AuthController::class, 'showRegisterOtp'])->name('siswa.register.otp');
    Route::post('/registrasi-siswa/verifikasi', [AuthController::class, 'verifyRegisterOtp'])->name('siswa.register.otp.verify');
    Route::post('/registrasi-siswa/kirim-ulang-kode', [AuthController::class, 'resendRegisterOtp'])->name('siswa.register.otp.resend');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/forgot-password/verifikasi', [AuthController::class, 'showResetOtp'])->name('password.otp');
    Route::post('/forgot-password/verifikasi', [AuthController::class, 'verifyResetOtp'])->name('password.otp.verify');
    Route::post('/forgot-password/kirim-ulang-kode', [AuthController::class, 'resendResetOtp'])->name('password.otp.resend');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::put('/password', [AccountController::class, 'updatePassword'])->middleware('auth')->name('password.update');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::resource('users', UserController::class)->except('show');
    Route::resource('gurus', GuruController::class)->except('show');
    Route::get('/siswas/{siswa}/rekap', [SiswaController::class, 'rekap'])->name('siswas.rekap');
    Route::resource('siswas', SiswaController::class)->except('show');
    Route::resource('kelas', KelasController::class)->except('show');
    Route::resource('mata-pelajarans', MataPelajaranController::class)->except('show');
    Route::resource('jadwals', JadwalController::class)->except('show');
});

Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function (): void {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa', [GuruPresensiController::class, 'siswa'])->name('siswa');
    Route::get('/jadwal', [GuruPresensiController::class, 'jadwal'])->name('jadwal');
    Route::get('/sesi', [GuruPresensiController::class, 'sesi'])->name('sesi');
    Route::post('/sesi', [GuruPresensiController::class, 'bukaSesi'])->name('sesi.store');
    Route::get('/sesi/{sesiPresensi}', [GuruPresensiController::class, 'show'])->name('sesi.show');
    Route::patch('/sesi/{sesiPresensi}/tutup', [GuruPresensiController::class, 'tutup'])->name('sesi.tutup');
    Route::delete('/sesi/{sesiPresensi}', [GuruPresensiController::class, 'destroy'])->name('sesi.destroy');
    Route::get('/presensi', [GuruPresensiController::class, 'presensi'])->name('presensi');
    Route::get('/profil', [GuruProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [GuruProfileController::class, 'update'])->name('profil.update');
});

Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function (): void {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [SiswaPresensiController::class, 'jadwal'])->name('jadwal');
    Route::get('/scan', [SiswaPresensiController::class, 'scanForm'])->name('scan');
    Route::post('/scan', [SiswaPresensiController::class, 'scanManual'])->name('scan.manual');
    Route::get('/scan/{token}', [SiswaPresensiController::class, 'scan'])->name('presensi.scan');
    Route::get('/riwayat', [SiswaPresensiController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/detail/{mataPelajaran}', [SiswaPresensiController::class, 'riwayatDetail'])->name('riwayat.detail');
    Route::get('/profil', [SiswaPresensiController::class, 'editProfil'])->name('profil');
    Route::put('/profil', [SiswaPresensiController::class, 'updateProfil'])->name('profil.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('laporan')->name('laporan.')->group(function (): void {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::patch('/presensi/{presensi}/status', [LaporanController::class, 'updateStatus'])->name('presensi.status');
    Route::get('/excel', [LaporanController::class, 'excel'])->name('excel');
    Route::get('/pdf', [LaporanController::class, 'pdf'])->name('pdf');
});
