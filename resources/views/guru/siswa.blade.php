@extends('layouts.app', ['title' => 'Data Siswa'])

@section('content')
<section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
    <form class="grid gap-3 sm:grid-cols-[1fr_auto]" method="get" action="{{ route('guru.siswa') }}">
        <div class="relative">
            <input id="siswa-kelas-search" class="input min-h-11 pr-10" value="{{ ($filters['kelas_id'] ?? '') ? ($kelasOptions[$filters['kelas_id']] ?? '') : '' }}" placeholder="Cari kelas, contoh: X 1 atau XI 10" autocomplete="off">
            <input id="siswa-kelas-id" type="hidden" name="kelas_id" value="{{ $filters['kelas_id'] ?? '' }}">
            <button id="siswa-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['kelas_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
            <div id="siswa-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
        </div>

        <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
    </form>
</section>

<section class="role-panel">
    <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="role-panel-title">Data Siswa</h2>
            <p class="role-panel-subtitle">Daftar siswa dapat difilter berdasarkan kelas yang diajar.</p>
        </div>
        @if(method_exists($siswas, 'total'))
            <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $siswas->total() }} siswa</span>
        @endif
    </div>

    <table class="table">
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
        </tr>
        @forelse($siswas as $siswa)
            <tr>
                <td>{{ $siswa->nis }}</td>
                <td class="font-semibold text-slate-900">{{ $siswa->nama }}</td>
                <td><span class="status-badge bg-blue-100 text-blue-700">{{ $siswa->kelas->nama }}</span></td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="py-8 text-center text-slate-500">Belum ada siswa pada kelas ini.</td>
            </tr>
        @endforelse
    </table>

    @if(method_exists($siswas, 'links'))
        <div class="mt-5">{{ $siswas->links() }}</div>
    @endif
</section>

@php
    $siswaKelasSearchOptions = $kelasOptions->map(function ($nama, $id) {
        return [
            'id' => $id,
            'nama' => $nama,
        ];
    })->values();
@endphp

<script>
const siswaKelasOptions = @json($siswaKelasSearchOptions);
const siswaKelasSearch = document.getElementById('siswa-kelas-search');
const siswaKelasId = document.getElementById('siswa-kelas-id');
const siswaKelasResults = document.getElementById('siswa-kelas-results');
const siswaKelasClear = document.getElementById('siswa-kelas-clear');

function normalizeSiswaKelas(value) {
    return value.toLowerCase().replace(/\s+/g, ' ').trim();
}

function selectSiswaKelas(kelas) {
    siswaKelasSearch.value = kelas.nama;
    siswaKelasId.value = kelas.id;
    siswaKelasResults.classList.add('hidden');
    siswaKelasClear.classList.remove('hidden');
    siswaKelasClear.classList.add('flex');
}

function clearSiswaKelas() {
    siswaKelasSearch.value = '';
    siswaKelasId.value = '';
    siswaKelasResults.classList.add('hidden');
    siswaKelasClear.classList.add('hidden');
    siswaKelasClear.classList.remove('flex');
}

function renderSiswaKelasResults() {
    const keyword = normalizeSiswaKelas(siswaKelasSearch.value);
    siswaKelasResults.innerHTML = '';
    siswaKelasId.value = '';
    siswaKelasClear.classList.toggle('hidden', siswaKelasSearch.value.length === 0);
    siswaKelasClear.classList.toggle('flex', siswaKelasSearch.value.length > 0);

    if (!keyword) {
        siswaKelasResults.classList.add('hidden');
        return;
    }

    const matches = siswaKelasOptions
        .filter((kelas) => normalizeSiswaKelas(kelas.nama).includes(keyword))
        .slice(0, 10);

    if (!matches.length) {
        const empty = document.createElement('div');
        empty.className = 'px-3 py-2 text-sm text-slate-500';
        empty.textContent = 'Kelas tidak ditemukan';
        siswaKelasResults.appendChild(empty);
        siswaKelasResults.classList.remove('hidden');
        return;
    }

    matches.forEach((kelas) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
        button.textContent = kelas.nama;
        button.addEventListener('mousedown', (event) => {
            event.preventDefault();
            selectSiswaKelas(kelas);
        });
        siswaKelasResults.appendChild(button);
    });

    siswaKelasResults.classList.remove('hidden');
}

siswaKelasSearch.addEventListener('input', renderSiswaKelasResults);
siswaKelasSearch.addEventListener('focus', renderSiswaKelasResults);
siswaKelasSearch.addEventListener('blur', () => {
    setTimeout(() => siswaKelasResults.classList.add('hidden'), 120);
});
siswaKelasClear.addEventListener('click', clearSiswaKelas);
</script>
@endsection
