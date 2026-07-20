@extends('layouts.app', ['title' => 'Detail Kehadiran'])

@section('content')
<section class="role-panel">
    <div class="mb-5">
        <a class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900" href="{{ route('siswa.riwayat') }}">
            <span class="text-xl">&lt;</span>
            Kembali
        </a>
    </div>

    <div class="mb-4">
        <h2 class="text-2xl font-bold uppercase leading-tight tracking-wide text-blue-950 sm:text-3xl">{{ $mataPelajaran->nama }}</h2>
        <p class="mt-2 text-sm font-semibold uppercase tracking-wide text-slate-400">{{ $jadwalText }}</p>
    </div>

    <div class="mb-5 grid grid-cols-2 gap-2 sm:gap-3">
        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3 py-3 sm:px-4">
            <span class="text-sm font-bold text-slate-700 sm:text-base">Hadir</span>
            <span class="rounded-xl bg-emerald-200 px-3 py-1.5 text-sm font-bold text-emerald-900 sm:px-4 sm:text-base">{{ $hadir }}</span>
        </div>
        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3 py-3 sm:px-4">
            <span class="text-sm font-bold text-slate-700 sm:text-base">Persentase</span>
            <span class="rounded-xl bg-emerald-200 px-3 py-1.5 text-sm font-bold text-emerald-900 sm:px-4 sm:text-base">{{ number_format($persentase, 1) }}%</span>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-4">
        <div class="mb-3 grid grid-cols-[1fr_auto] border-b-2 border-amber-300 pb-3 text-sm font-bold text-blue-950">
            <span>Pertemuan</span>
            <span>Kehadiran</span>
        </div>

        <div class="space-y-5">
            @forelse($details as $detail)
                <div class="grid grid-cols-[1fr_auto] items-center gap-4">
                    <div>
                        <div class="font-bold text-blue-950">{{ $detail['tanggal']->format('Y-m-d') }}</div>
                        <div class="text-sm font-semibold text-slate-500">Pertemuan ke-{{ $detail['pertemuan'] }}</div>
                    </div>

                    @if($detail['status'] === 'hadir')
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-lg font-bold text-white">✓</span>
                    @elseif($detail['status'] === 'izin')
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">I</span>
                    @elseif($detail['status'] === 'sakit')
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-500 text-sm font-bold text-white">S</span>
                    @else
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-rose-700 text-sm font-bold text-white">A</span>
                    @endif
                </div>
            @empty
                <div class="py-6 text-center text-slate-500">Belum ada pertemuan.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
