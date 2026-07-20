@extends('layouts.app', ['title' => 'Data Presensi'])

@section('content')
<section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
    <form class="grid gap-3 lg:grid-cols-[1.2fr_1fr_1fr_auto]" method="get" action="{{ route('guru.presensi') }}">
        <div class="relative">
            <input id="presensi-kelas-search" class="input min-h-11 pr-10" value="{{ ($filters['kelas_id'] ?? '') ? ($kelasOptions[$filters['kelas_id']] ?? '') : '' }}" placeholder="Cari kelas" autocomplete="off">
            <input id="presensi-kelas-id" type="hidden" name="kelas_id" value="{{ $filters['kelas_id'] ?? '' }}">
            <button id="presensi-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['kelas_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
            <div id="presensi-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
        </div>

        <input class="input min-h-11" type="date" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}">

        <select class="min-h-11" name="status">
            <option value="">Semua status</option>
            <option value="hadir" @selected(($filters['status'] ?? '') === 'hadir')>Hadir</option>
            <option value="izin" @selected(($filters['status'] ?? '') === 'izin')>Izin</option>
            <option value="sakit" @selected(($filters['status'] ?? '') === 'sakit')>Sakit</option>
            <option value="alpha" @selected(($filters['status'] ?? '') === 'alpha')>Alpha</option>
        </select>

        <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
    </form>
</section>

<section class="role-panel">
    <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="role-panel-title">Data Presensi Siswa</h2>
            <p class="role-panel-subtitle">Rekap presensi siswa berdasarkan sesi yang dibuka oleh guru.</p>
        </div>
        @if(method_exists($presensis, 'total'))
            <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $presensis->total() }} data</span>
        @endif
    </div>

    <table class="table">
        <tr>
            <th>Tanggal</th>
            <th>Siswa</th>
            <th>Kelas</th>
            <th>Mapel</th>
            <th>Status</th>
            <th>Waktu</th>
        </tr>
        @forelse($presensis as $p)
            <tr>
                <td>{{ $p->sesiPresensi->tanggal->format('d/m/Y') }}</td>
                <td class="font-semibold text-slate-900">{{ $p->siswa->nama }}</td>
                <td>{{ $p->siswa->kelas->nama }}</td>
                <td>{{ $p->sesiPresensi->mataPelajaran->nama }}</td>
                <td><span class="status-badge bg-emerald-100 text-emerald-700">{{ ucfirst($p->status) }}</span></td>
                <td>{{ optional($p->waktu_presensi)->format('H:i:s') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="py-8 text-center text-slate-500">Belum ada presensi.</td>
            </tr>
        @endforelse
    </table>

    <div class="mt-5">{{ $presensis->links() }}</div>
</section>

@php
    $presensiKelasSearchOptions = $kelasOptions->map(function ($nama, $id) {
        return [
            'id' => $id,
            'nama' => $nama,
        ];
    })->values();
@endphp

<script>
const presensiKelasOptions = @json($presensiKelasSearchOptions);
const presensiKelasSearch = document.getElementById('presensi-kelas-search');
const presensiKelasId = document.getElementById('presensi-kelas-id');
const presensiKelasResults = document.getElementById('presensi-kelas-results');
const presensiKelasClear = document.getElementById('presensi-kelas-clear');

function normalizePresensiKelas(value) {
    return value.toLowerCase().replace(/\s+/g, ' ').trim();
}

function selectPresensiKelas(kelas) {
    presensiKelasSearch.value = kelas.nama;
    presensiKelasId.value = kelas.id;
    presensiKelasResults.classList.add('hidden');
    presensiKelasClear.classList.remove('hidden');
    presensiKelasClear.classList.add('flex');
}

function clearPresensiKelas() {
    presensiKelasSearch.value = '';
    presensiKelasId.value = '';
    presensiKelasResults.classList.add('hidden');
    presensiKelasClear.classList.add('hidden');
    presensiKelasClear.classList.remove('flex');
}

function renderPresensiKelasResults() {
    const keyword = normalizePresensiKelas(presensiKelasSearch.value);
    presensiKelasResults.innerHTML = '';
    presensiKelasId.value = '';
    presensiKelasClear.classList.toggle('hidden', presensiKelasSearch.value.length === 0);
    presensiKelasClear.classList.toggle('flex', presensiKelasSearch.value.length > 0);

    if (!keyword) {
        presensiKelasResults.classList.add('hidden');
        return;
    }

    const matches = presensiKelasOptions
        .filter((kelas) => normalizePresensiKelas(kelas.nama).includes(keyword))
        .slice(0, 10);

    if (!matches.length) {
        const empty = document.createElement('div');
        empty.className = 'px-3 py-2 text-sm text-slate-500';
        empty.textContent = 'Kelas tidak ditemukan';
        presensiKelasResults.appendChild(empty);
        presensiKelasResults.classList.remove('hidden');
        return;
    }

    matches.forEach((kelas) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
        button.textContent = kelas.nama;
        button.addEventListener('mousedown', (event) => {
            event.preventDefault();
            selectPresensiKelas(kelas);
        });
        presensiKelasResults.appendChild(button);
    });

    presensiKelasResults.classList.remove('hidden');
}

presensiKelasSearch.addEventListener('input', renderPresensiKelasResults);
presensiKelasSearch.addEventListener('focus', renderPresensiKelasResults);
presensiKelasSearch.addEventListener('blur', () => {
    setTimeout(() => presensiKelasResults.classList.add('hidden'), 120);
});
presensiKelasClear.addEventListener('click', clearPresensiKelas);
</script>
@endsection
