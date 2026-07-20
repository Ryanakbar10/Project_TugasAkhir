@extends('layouts.app', ['title' => 'Dashboard Guru'])

@section('content')
<section class="role-hero">
    <p class="role-hero-kicker">Panel Guru</p>
    <h2 class="role-hero-title">Kelola Sesi Presensi Kelas</h2>
    <p class="role-hero-text">Pantau jadwal mengajar, sesi presensi yang aktif, dan jumlah presensi hari ini dari satu halaman.</p>
</section>

<section class="role-stats-grid">
    <div class="role-stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="muted">Jadwal Mengajar</p>
                <div class="stat">{{ $jadwals->count() }}</div>
            </div>
            <div class="role-stat-icon bg-blue-50 text-blue-700">J</div>
        </div>
    </div>

    <div class="role-stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="muted">Sesi Aktif</p>
                <div class="stat">{{ $sesiAktif->count() }}</div>
            </div>
            <div class="role-stat-icon bg-emerald-50 text-emerald-700">A</div>
        </div>
    </div>

    <div class="role-stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="muted">Presensi Hari Ini</p>
                <div class="stat">{{ $presensiHariIni }}</div>
            </div>
            <div class="role-stat-icon bg-teal-50 text-teal-700">P</div>
        </div>
    </div>
</section>

<section class="role-panel">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="role-panel-title">Sesi Aktif</h2>
            <p class="role-panel-subtitle">Sesi yang masih bisa digunakan siswa untuk melakukan presensi.</p>
        </div>
        <a class="btn w-full sm:w-auto" href="{{ route('guru.sesi') }}">Buka Sesi</a>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($sesiAktif as $sesi)
            <a class="rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-blue-200 hover:bg-blue-50" href="{{ route('guru.sesi.show', $sesi) }}">
                <div class="font-bold text-slate-950">{{ $sesi->kelas->nama }}</div>
                <div class="mt-1 text-sm text-slate-600">{{ $sesi->mataPelajaran->nama }}</div>
                <div class="mt-3 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">{{ $sesi->tanggal->format('d/m/Y') }}</div>
            </a>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-sm text-slate-500 sm:col-span-2 xl:col-span-3">Belum ada sesi aktif.</div>
        @endforelse
    </div>
</section>
@endsection
