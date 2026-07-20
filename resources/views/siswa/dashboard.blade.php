@extends('layouts.app', ['title' => 'Dashboard Siswa'])

@section('content')
<section class="role-hero">
    <p class="role-hero-kicker">Panel Siswa</p>
    <h2 class="role-hero-title">Presensi Lebih Cepat dengan QR</h2>
    <p class="role-hero-text">Lihat jadwal, lakukan scan QR presensi, dan pantau riwayat kehadiran pribadi dari HP maupun desktop.</p>
    <a class="mt-5 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-white px-4 py-3 text-sm font-bold text-blue-800 shadow-sm transition hover:bg-blue-50 sm:w-auto" href="{{ route('siswa.scan') }}">Scan QR Presensi</a>
</section>

<section class="role-stats-grid">
    <div class="role-stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="muted">Kelas</p>
                <div class="stat text-xl sm:text-2xl">{{ $siswa->kelas->nama ?? '-' }}</div>
            </div>
            <div class="role-stat-icon bg-blue-50 text-blue-700">K</div>
        </div>
    </div>

    <div class="role-stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="muted">Jadwal</p>
                <div class="stat">{{ $jadwals->count() }}</div>
            </div>
            <div class="role-stat-icon bg-emerald-50 text-emerald-700">J</div>
        </div>
    </div>

    <div class="role-stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="muted">Riwayat</p>
                <div class="stat">{{ $riwayat->count() }}</div>
            </div>
            <div class="role-stat-icon bg-teal-50 text-teal-700">R</div>
        </div>
    </div>
</section>

<section class="role-panel">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="role-panel-title">Aksi Cepat</h2>
            <p class="role-panel-subtitle">Gunakan tombol ini saat guru menampilkan QR Code presensi.</p>
        </div>
        <a class="btn w-full sm:w-auto" href="{{ route('siswa.scan') }}">Mulai Scan QR</a>
    </div>
</section>
@endsection
