@extends('layouts.app', ['title' => 'Riwayat Kehadiran'])

@section('content')
<section class="role-panel">
    <div class="mb-5">
        <h2 class="role-panel-title">Detail Kehadiran Siswa</h2>
        <p class="role-panel-subtitle">Pilih mata pelajaran untuk melihat detail pertemuan.</p>
    </div>

    <div class="space-y-4">
        @forelse($riwayatMapel as $item)
            <a class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5 transition hover:border-blue-200 hover:bg-blue-50 hover:shadow-lg hover:shadow-slate-950/10"
                href="{{ route('siswa.riwayat.detail', $item['id']) }}">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="text-base font-bold uppercase leading-snug tracking-wide text-blue-950 sm:text-lg">{{ $item['mapel'] }}</h3>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-400 sm:text-sm">{{ $item['jadwal'] }}</p>
                    </div>
                    <span class="mt-1 shrink-0 text-3xl font-bold leading-none text-blue-950">&gt;</span>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2 sm:gap-3">
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3 py-3 sm:px-4">
                        <span class="text-sm font-bold text-slate-700 sm:text-base">Hadir</span>
                        <span class="rounded-xl bg-emerald-200 px-3 py-1.5 text-sm font-bold text-emerald-900 sm:px-4 sm:text-base">{{ $item['hadir'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3 py-3 sm:px-4">
                        <span class="text-sm font-bold text-slate-700 sm:text-base">Persentase</span>
                        <span class="rounded-xl bg-emerald-200 px-3 py-1.5 text-sm font-bold text-emerald-900 sm:px-4 sm:text-base">{{ number_format($item['persentase'], 1) }}%</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">
                Belum ada riwayat kehadiran.
            </div>
        @endforelse
    </div>
</section>
@endsection
