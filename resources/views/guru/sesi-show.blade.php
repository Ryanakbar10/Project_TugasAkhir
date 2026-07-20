@extends('layouts.app', ['title' => 'QR Sesi Presensi'])

@section('content')
@php
    $sesiBerakhirPada = \Illuminate\Support\Carbon::parse($sesi->tanggal->format('Y-m-d').' '.$sesi->jam_selesai)->toIso8601String();
@endphp
<div class="grid gap-5 xl:grid-cols-[0.9fr_1.1fr]">
    <section class="role-panel">
        <div class="mb-5">
            <h2 class="role-panel-title">{{ $sesi->kelas->nama }} - {{ $sesi->mataPelajaran->nama }}</h2>
            <p class="role-panel-subtitle">Tampilkan QR Code ini kepada siswa selama sesi presensi masih aktif.</p>
        </div>

        <div class="mb-5 grid gap-3 rounded-2xl bg-slate-50 p-4 text-sm sm:grid-cols-2">
            <div>
                <div class="font-semibold text-slate-500">Tanggal</div>
                <div class="mt-1 font-bold text-slate-950">{{ $sesi->tanggal->format('d/m/Y') }}</div>
            </div>
            <div>
                <div class="font-semibold text-slate-500">Jam</div>
                <div class="mt-1 font-bold text-slate-950">{{ substr($sesi->jam_mulai,0,5) }} - {{ substr($sesi->jam_selesai,0,5) }}</div>
            </div>
            <div class="sm:col-span-2">
                <div class="font-semibold text-slate-500">Token Manual</div>
                <div class="mt-1 inline-flex rounded-lg bg-white px-3 py-2 font-mono text-lg font-bold tracking-wide text-blue-700">{{ $sesi->token }}</div>
            </div>
        </div>

        <div id="sesi-active-area">
            <div class="flex justify-center rounded-2xl border border-slate-200 bg-white p-4">
                <img class="w-72 max-w-full rounded-xl bg-white" src="{{ $qr }}" alt="QR Code Presensi">
            </div>
        </div>

        <div id="sesi-expired-panel" class="hidden rounded-2xl border border-red-100 bg-red-50 p-5 text-center">
            <p class="text-base font-bold text-red-700">Sesi presensi sudah selesai.</p>
            <p class="mt-2 text-sm leading-relaxed text-red-600">QR Code otomatis ditutup karena waktu sesi telah berakhir.</p>
        </div>

        <div class="actions mt-5">
            @if($sesi->is_active)
                <form method="post" action="{{ route('guru.sesi.tutup', $sesi) }}">
                    @csrf
                    @method('patch')
                    <button class="btn danger" type="submit">Tutup Sesi</button>
                </form>
            @endif
            <form method="post" action="{{ route('guru.sesi.destroy', $sesi) }}" onsubmit="return confirm('Hapus sesi presensi ini? Data presensi pada sesi ini juga akan terhapus.')">
                @csrf
                @method('delete')
                <button class="btn danger" type="submit">Hapus Sesi</button>
            </form>
            <a class="btn light" href="{{ route('guru.sesi') }}">Kembali</a>
        </div>
    </section>

    <section class="role-panel">
        <div class="mb-5">
            <h2 class="role-panel-title">Presensi Masuk</h2>
            <p class="role-panel-subtitle">Daftar siswa yang sudah tercatat pada sesi ini.</p>
        </div>

        <div class="space-y-3">
            @forelse($sesi->presensis as $presensi)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Siswa</p>
                            <h3 class="mt-1 truncate text-base font-bold text-slate-950">{{ $presensi->siswa->nama }}</h3>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="status-badge bg-emerald-100 text-emerald-700">{{ ucfirst($presensi->status) }}</span>
                            <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-bold text-slate-600">
                                {{ optional($presensi->waktu_presensi)->format('H:i:s') ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                    <p class="font-semibold text-slate-700">Belum ada siswa yang presensi.</p>
                    <p class="mt-1 text-sm text-slate-500">Data akan muncul di sini setelah siswa berhasil scan QR atau memasukkan token.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>

<div id="sesi-expired-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 px-4 backdrop-blur-sm">
    <div class="w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-2xl shadow-slate-950/30">
        <h3 class="text-xl font-bold text-slate-950">Sesi Berakhir</h3>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">Waktu presensi sudah selesai. QR Code sudah tidak dapat digunakan.</p>
        <a class="btn mt-5 w-full" href="{{ route('guru.sesi') }}">Kembali ke Sesi</a>
    </div>
</div>

<script>
const sesiBerakhirPada = new Date(@json($sesiBerakhirPada)).getTime();
const sesiActiveArea = document.getElementById('sesi-active-area');
const sesiExpiredPanel = document.getElementById('sesi-expired-panel');
const sesiExpiredModal = document.getElementById('sesi-expired-modal');

function closeExpiredQrView() {
    sesiActiveArea?.classList.add('hidden');
    sesiExpiredPanel?.classList.remove('hidden');
    sesiExpiredModal?.classList.remove('hidden');
    sesiExpiredModal?.classList.add('flex');

    setTimeout(() => {
        window.location.href = @json(route('guru.sesi'));
    }, 3500);
}

if (Date.now() >= sesiBerakhirPada) {
    closeExpiredQrView();
} else {
    setTimeout(closeExpiredQrView, sesiBerakhirPada - Date.now());
}
</script>
@endsection
