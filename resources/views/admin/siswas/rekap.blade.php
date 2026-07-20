@extends('layouts.app', ['title' => 'Rekap Kehadiran Siswa'])

@section('content')
<section class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-950/5">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Rekap Individu</p>
            <h2 class="mt-2 text-2xl font-bold text-slate-950">{{ $siswa->nama }}</h2>
            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                NIS {{ $siswa->nis }} · {{ $siswa->kelas->nama ?? '-' }} · {{ $siswa->user->email ?? 'Belum registrasi akun' }}
            </p>
        </div>
        <a class="btn light w-full bg-slate-100 text-slate-700 hover:bg-slate-200 sm:w-auto" href="{{ route('admin.siswas.index', ['kelas_id' => $siswa->kelas_id]) }}">Kembali</a>
    </div>
</section>

<section class="mb-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    @php
        $cards = [
            ['label' => 'Total Pertemuan', 'value' => $ringkasan['total'], 'class' => 'border-slate-200 bg-white text-slate-950'],
            ['label' => 'Hadir', 'value' => $ringkasan['hadir'], 'class' => 'border-emerald-100 bg-emerald-50 text-emerald-800'],
            ['label' => 'Izin', 'value' => $ringkasan['izin'], 'class' => 'border-blue-100 bg-blue-50 text-blue-800'],
            ['label' => 'Sakit', 'value' => $ringkasan['sakit'], 'class' => 'border-amber-100 bg-amber-50 text-amber-800'],
            ['label' => 'Alpha', 'value' => $ringkasan['alpha'], 'class' => 'border-rose-100 bg-rose-50 text-rose-800'],
        ];
    @endphp

    @foreach($cards as $card)
        <div class="rounded-2xl border p-5 shadow-sm shadow-slate-950/5 {{ $card['class'] }}">
            <p class="text-xs font-bold uppercase tracking-wide opacity-70">{{ $card['label'] }}</p>
            <div class="mt-3 text-3xl font-bold">{{ $card['value'] }}</div>
        </div>
    @endforeach
</section>

<section class="mb-5 rounded-2xl border border-blue-100 bg-blue-50 p-5 text-blue-950 shadow-sm shadow-slate-950/5">
    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Persentase Kehadiran</p>
    <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="text-4xl font-bold">{{ number_format($ringkasan['persentase'], 1) }}%</div>
        <div class="h-3 flex-1 overflow-hidden rounded-full bg-white">
            <div class="h-full rounded-full bg-blue-600" style="width: {{ min(100, $ringkasan['persentase']) }}%"></div>
        </div>
    </div>
</section>

<section class="admin-card">
    <div class="mb-4">
        <h2 class="admin-section-title">Rekap Per Mata Pelajaran</h2>
        <p class="admin-section-subtitle">Ringkasan kehadiran siswa berdasarkan sesi presensi pada setiap mata pelajaran.</p>
    </div>

    <table class="table">
        <tr>
            <th>Mata Pelajaran</th>
            <th>Guru</th>
            <th>Total</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alpha</th>
            <th>Persentase</th>
        </tr>

        @forelse($rekapMapel as $item)
            <tr>
                <td>{{ $item['mapel'] }}</td>
                <td>{{ $item['guru'] }}</td>
                <td>{{ $item['total'] }}</td>
                <td>{{ $item['hadir'] }}</td>
                <td>{{ $item['izin'] }}</td>
                <td>{{ $item['sakit'] }}</td>
                <td>{{ $item['alpha'] }}</td>
                <td>
                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">{{ number_format($item['persentase'], 1) }}%</span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="py-8 text-center text-slate-500">Belum ada sesi presensi untuk kelas siswa ini.</td>
            </tr>
        @endforelse
    </table>
</section>
@endsection
