@extends('layouts.app', ['title' => 'Dashboard Admin'])

@section('content')
@php
    $meta = [
        'siswa' => ['label' => 'Total Siswa', 'icon' => 'S', 'card' => 'border-blue-100', 'iconClass' => 'bg-blue-50 text-blue-700', 'accent' => 'bg-blue-500'],
        'guru' => ['label' => 'Total Guru', 'icon' => 'G', 'card' => 'border-emerald-100', 'iconClass' => 'bg-emerald-50 text-emerald-700', 'accent' => 'bg-emerald-500'],
        'kelas' => ['label' => 'Total Kelas', 'icon' => 'K', 'card' => 'border-violet-100', 'iconClass' => 'bg-violet-50 text-violet-700', 'accent' => 'bg-violet-500'],
        'hadir' => ['label' => 'Hadir Hari Ini', 'icon' => 'H', 'card' => 'border-teal-100', 'iconClass' => 'bg-teal-50 text-teal-700', 'accent' => 'bg-teal-500'],
        'izin' => ['label' => 'Izin Hari Ini', 'icon' => 'I', 'card' => 'border-amber-100', 'iconClass' => 'bg-amber-50 text-amber-700', 'accent' => 'bg-amber-500'],
        'sakit' => ['label' => 'Sakit Hari Ini', 'icon' => 'SK', 'card' => 'border-rose-100', 'iconClass' => 'bg-rose-50 text-rose-700', 'accent' => 'bg-rose-500'],
        'alpha' => ['label' => 'Alpha Hari Ini', 'icon' => 'A', 'card' => 'border-red-100', 'iconClass' => 'bg-red-50 text-red-700', 'accent' => 'bg-red-500'],
    ];
    $maxValue = max($values ?: [0]);
@endphp

<div class="mb-5 rounded-2xl bg-gradient-to-r from-slate-950 via-slate-900 to-blue-900 p-5 text-white shadow-sm shadow-slate-950/10 sm:p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-200">Ringkasan Hari Ini</p>
            <h2 class="mt-2 text-2xl font-bold tracking-normal sm:text-3xl">Pantau Presensi Siswa</h2>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-300">Data kehadiran, izin, sakit, alpha, dan siswa yang belum hadir ditampilkan dalam satu halaman agar mudah dipantau oleh admin.</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-sm font-semibold text-blue-50">
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>
</div>

<div class="admin-stats-grid mb-5">
    @foreach($stats as $label => $value)
        @php($item = $meta[$label] ?? ['label' => ucfirst($label), 'icon' => strtoupper(substr($label, 0, 1)), 'card' => 'border-slate-100', 'iconClass' => 'bg-slate-100 text-slate-700', 'accent' => 'bg-slate-500'])
        <div class="admin-stat-card {{ $item['card'] }}">
            <div class="absolute inset-x-0 top-0 h-1 {{ $item['accent'] }}"></div>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-500">{{ $item['label'] }}</p>
                    <div class="mt-2 text-3xl font-bold text-slate-950">{{ $value }}</div>
                    <p class="mt-1 text-xs font-medium text-slate-400">Data sistem presensi</p>
                </div>
                <div class="admin-stat-icon {{ $item['iconClass'] }}">{{ $item['icon'] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="admin-dashboard-panels">
    <section class="admin-card">
        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="admin-section-title">Grafik Kehadiran 7 Hari Terakhir</h2>
                <p class="admin-section-subtitle">Jumlah presensi hadir berdasarkan tanggal.</p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">Hadir</span>
        </div>

        <div class="chart">
            @foreach($values as $i => $value)
                @php($height = $maxValue > 0 ? max(10, ($value / $maxValue) * 180) : 10)
                <div class="flex flex-1 flex-col items-center justify-end">
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-700 to-sky-400 shadow-sm shadow-blue-500/20" style="height:{{ $height }}px"></div>
                    <div class="bar-label">{{ $labels[$i] }}<br><span class="font-bold text-slate-700">{{ $value }}</span></div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="admin-card">
        <div class="mb-5">
            <h2 class="admin-section-title">Siswa Belum Hadir Hari Ini</h2>
            <p class="admin-section-subtitle">Maksimal 10 data terbaru yang belum tercatat hadir.</p>
        </div>

        <table class="table">
            <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>NIS</th>
            </tr>
            @forelse($belumHadir as $siswa)
                <tr>
                    <td>
                        <div class="font-semibold text-slate-900">{{ $siswa->nama }}</div>
                    </td>
                    <td>{{ $siswa->kelas->nama }}</td>
                    <td>{{ $siswa->nis }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-slate-500">Semua siswa sudah tercatat.</td>
                </tr>
            @endforelse
        </table>
    </section>
</div>
@endsection
