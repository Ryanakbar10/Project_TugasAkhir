@extends('layouts.app', ['title' => 'Sesi Presensi'])

@section('content')
<section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
        <form class="grid flex-1 gap-3 md:grid-cols-[1fr_1fr_1fr_auto]" method="get" action="{{ route('guru.sesi') }}">
            <div class="relative">
                <input id="filter-kelas-search" class="input min-h-11 pr-10" value="{{ ($filters['kelas_id'] ?? '') ? ($kelasOptions[$filters['kelas_id']] ?? '') : '' }}" placeholder="Cari kelas" autocomplete="off">
                <input id="filter-kelas-id" type="hidden" name="kelas_id" value="{{ $filters['kelas_id'] ?? '' }}">
                <button id="filter-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['kelas_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="filter-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>

            <input class="input min-h-11" type="date" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}">

            <select class="min-h-11" name="status">
                <option value="">Semua status</option>
                <option value="open" @selected(($filters['status'] ?? '') === 'open')>Open</option>
                <option value="closed" @selected(($filters['status'] ?? '') === 'closed')>Closed</option>
            </select>

            <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
        </form>

        <details class="group">
            <summary class="btn min-h-11 cursor-pointer list-none whitespace-nowrap rounded-xl px-5 marker:hidden group-open:bg-blue-700 [&::-webkit-details-marker]:hidden">+ Buka Sesi</summary>
            <form class="mt-4 rounded-2xl border border-blue-100 bg-blue-50/60 p-4 xl:absolute xl:right-8 xl:z-10 xl:w-[720px] xl:bg-white xl:shadow-xl xl:shadow-slate-950/10" method="post" action="{{ route('guru.sesi.store') }}">
                @csrf
                <div class="mb-4">
                    <h2 class="text-base font-bold text-slate-950">Buka Sesi Presensi</h2>
                    <p class="mt-1 text-sm text-slate-500">Pilih jadwal dan rentang waktu sesi presensi.</p>
                </div>
                <div class="grid gap-3 md:grid-cols-2">
                    <div class="form-row">
                        <label>Kelas</label>
                        <div class="relative">
                            <input id="kelas-search" class="input pr-10" placeholder="Cari kelas, contoh: X 1 atau XI 10" autocomplete="off">
                            <button id="kelas-clear" class="absolute inset-y-0 right-2 hidden items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                            <div id="kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
                        </div>
                        <input id="kelas-picker" type="hidden">
                        <p class="mt-2 text-xs text-slate-500">Ketik nama kelas agar lebih cepat memilih jadwal.</p>
                    </div>
                    <div class="form-row">
                        <label>Jadwal</label>
                        <select id="jadwal-picker" name="jadwal_id">
                            <option value="">Pilih kelas terlebih dahulu</option>
                        </select>
                        <p class="mt-2 text-xs text-slate-500">Jam mulai dan selesai akan mengikuti jadwal yang dipilih.</p>
                    </div>
                    <div class="form-row">
                        <label>Tanggal</label>
                        <input class="input" type="date" name="tanggal" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-row">
                        <label>Jam Mulai</label>
                        <input id="jam-mulai" class="input" type="time" name="jam_mulai" value="{{ date('H:i') }}">
                    </div>
                    <div class="form-row">
                        <label>Jam Selesai</label>
                        <input id="jam-selesai" class="input" type="time" name="jam_selesai" value="{{ now()->addHour()->format('H:i') }}">
                    </div>
                </div>
                <button class="btn w-full sm:w-auto" type="submit">Simpan Sesi</button>
            </form>
        </details>
    </div>
</section>

<section class="overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5 sm:p-5">
    <table class="table">
        <tr>
            <th>Tanggal</th>
            <th>Kelas</th>
            <th>Jenis</th>
            <th>Mapel</th>
            <th>Petugas</th>
            <th>Jam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @forelse($sesis as $sesi)
            <tr>
                <td class="font-semibold text-slate-900">{{ $sesi->tanggal->format('d/m/Y') }}</td>
                <td>{{ $sesi->kelas->nama }}</td>
                <td>Mapel</td>
                <td>{{ $sesi->mataPelajaran->nama }}</td>
                <td>{{ auth()->user()->name }}</td>
                <td>
                    <div>{{ $sesi->tanggal->format('d/m/Y') }} {{ substr($sesi->jam_mulai, 0, 5) }}</div>
                    <div class="text-xs text-slate-500">
                        @if($sesi->is_active)
                            Berjalan
                        @else
                            - {{ $sesi->tanggal->format('d/m/Y') }} {{ substr($sesi->jam_selesai, 0, 5) }}
                        @endif
                    </div>
                </td>
                <td>
                    @if($sesi->is_active)
                        <span class="status-badge bg-emerald-100 text-emerald-700">Open</span>
                    @else
                        <span class="status-badge bg-slate-200 text-slate-600">Closed</span>
                    @endif
                </td>
                <td>
                    <div class="flex flex-col items-start gap-2 sm:flex-row sm:flex-wrap">
                        @if($sesi->is_active)
                            <a class="inline-flex min-h-8 items-center justify-center rounded-md border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700 transition hover:bg-blue-100" href="{{ route('guru.sesi.show', $sesi) }}">QR</a>
                            <form method="post" action="{{ route('guru.sesi.tutup', $sesi) }}">
                                @csrf
                                @method('patch')
                                <button class="inline-flex min-h-8 items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50" type="submit">Tutup</button>
                            </form>
                        @else
                            <span class="inline-flex min-h-8 items-center justify-center rounded-md border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-500">QR ditutup</span>
                            <form method="post" action="{{ route('guru.sesi.destroy', $sesi) }}" onsubmit="return confirm('Hapus sesi presensi ini? Data presensi pada sesi ini juga akan terhapus.')">
                                @csrf
                                @method('delete')
                                <button class="inline-flex min-h-8 items-center justify-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-bold text-red-600 transition hover:bg-red-50" type="submit">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="py-8 text-center text-slate-500">Belum ada sesi presensi.</td>
            </tr>
        @endforelse
    </table>

    @if(method_exists($sesis, 'links'))
        <div class="mt-5">{{ $sesis->links() }}</div>
    @endif
</section>

@php
    $jadwalOptions = $jadwals->map(function ($jadwal) {
        return [
            'id' => $jadwal->id,
            'kelas_id' => $jadwal->kelas_id,
            'label' => $jadwal->hari.' - '.$jadwal->mataPelajaran->nama.' ('.substr((string) $jadwal->jam_mulai, 0, 5).' - '.substr((string) $jadwal->jam_selesai, 0, 5).')',
            'jam_mulai' => substr((string) $jadwal->jam_mulai, 0, 5),
            'jam_selesai' => substr((string) $jadwal->jam_selesai, 0, 5),
        ];
    })->values();
    $kelasSearchOptions = $kelasOptions->map(function ($nama, $id) {
        return [
            'id' => $id,
            'nama' => $nama,
        ];
    })->values();
@endphp

<script>
const jadwalOptions = @json($jadwalOptions);

const kelasPicker = document.getElementById('kelas-picker');
const kelasSearch = document.getElementById('kelas-search');
const kelasResults = document.getElementById('kelas-results');
const kelasClear = document.getElementById('kelas-clear');
const filterKelasSearch = document.getElementById('filter-kelas-search');
const filterKelasId = document.getElementById('filter-kelas-id');
const filterKelasResults = document.getElementById('filter-kelas-results');
const filterKelasClear = document.getElementById('filter-kelas-clear');
const jadwalPicker = document.getElementById('jadwal-picker');
const jamMulai = document.getElementById('jam-mulai');
const jamSelesai = document.getElementById('jam-selesai');
const kelasOptions = @json($kelasSearchOptions);

function syncTimeFromSelectedJadwal() {
    const selected = jadwalOptions.find((jadwal) => String(jadwal.id) === jadwalPicker.value);

    if (!selected) {
        return;
    }

    jamMulai.value = selected.jam_mulai;
    jamSelesai.value = selected.jam_selesai;
}

function renderJadwalOptions() {
    const kelasId = kelasPicker.value;
    const filtered = jadwalOptions.filter((jadwal) => String(jadwal.kelas_id) === kelasId);

    jadwalPicker.innerHTML = '';

    if (!kelasId) {
        jadwalPicker.add(new Option('Pilih kelas terlebih dahulu', ''));
        return;
    }

    if (!filtered.length) {
        jadwalPicker.add(new Option('Belum ada jadwal untuk kelas ini', ''));
        return;
    }

    filtered.forEach((jadwal) => {
        jadwalPicker.add(new Option(jadwal.label, jadwal.id));
    });

    syncTimeFromSelectedJadwal();
}

function normalizeText(value) {
    return value.toLowerCase().replace(/\s+/g, ' ').trim();
}

function selectKelas(kelas) {
    kelasSearch.value = kelas.nama;
    kelasPicker.value = kelas.id;
    kelasResults.classList.add('hidden');
    kelasClear.classList.remove('hidden');
    kelasClear.classList.add('flex');
    renderJadwalOptions();
}

function clearKelas() {
    kelasSearch.value = '';
    kelasPicker.value = '';
    kelasResults.classList.add('hidden');
    kelasClear.classList.add('hidden');
    kelasClear.classList.remove('flex');
    renderJadwalOptions();
}

function renderKelasResults() {
    const keyword = kelasSearch.value.trim().toLowerCase();
    const normalizedKeyword = normalizeText(keyword);

    kelasResults.innerHTML = '';
    kelasPicker.value = '';
    kelasClear.classList.toggle('hidden', kelasSearch.value.length === 0);
    kelasClear.classList.toggle('flex', kelasSearch.value.length > 0);

    if (!normalizedKeyword) {
        kelasResults.classList.add('hidden');
        renderJadwalOptions();
        return;
    }

    const matches = kelasOptions
        .filter((kelas) => normalizeText(kelas.nama).includes(normalizedKeyword))
        .slice(0, 10);

    if (!matches.length) {
        const empty = document.createElement('div');
        empty.className = 'px-3 py-2 text-sm text-slate-500';
        empty.textContent = 'Kelas tidak ditemukan';
        kelasResults.appendChild(empty);
        kelasResults.classList.remove('hidden');
        renderJadwalOptions();
        return;
    }

    matches.forEach((kelas) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
        button.textContent = kelas.nama;
        button.addEventListener('mousedown', (event) => {
            event.preventDefault();
            selectKelas(kelas);
        });
        kelasResults.appendChild(button);
    });

    kelasResults.classList.remove('hidden');
}

kelasSearch.addEventListener('input', renderKelasResults);
kelasSearch.addEventListener('focus', renderKelasResults);
kelasSearch.addEventListener('blur', () => {
    setTimeout(() => kelasResults.classList.add('hidden'), 120);
});
kelasClear.addEventListener('click', clearKelas);
jadwalPicker.addEventListener('change', syncTimeFromSelectedJadwal);

function selectFilterKelas(kelas) {
    filterKelasSearch.value = kelas.nama;
    filterKelasId.value = kelas.id;
    filterKelasResults.classList.add('hidden');
    filterKelasClear.classList.remove('hidden');
    filterKelasClear.classList.add('flex');
}

function clearFilterKelas() {
    filterKelasSearch.value = '';
    filterKelasId.value = '';
    filterKelasResults.classList.add('hidden');
    filterKelasClear.classList.add('hidden');
    filterKelasClear.classList.remove('flex');
}

function renderFilterKelasResults() {
    const keyword = normalizeText(filterKelasSearch.value);
    filterKelasResults.innerHTML = '';
    filterKelasId.value = '';
    filterKelasClear.classList.toggle('hidden', filterKelasSearch.value.length === 0);
    filterKelasClear.classList.toggle('flex', filterKelasSearch.value.length > 0);

    if (!keyword) {
        filterKelasResults.classList.add('hidden');
        return;
    }

    const matches = kelasOptions
        .filter((kelas) => normalizeText(kelas.nama).includes(keyword))
        .slice(0, 10);

    if (!matches.length) {
        const empty = document.createElement('div');
        empty.className = 'px-3 py-2 text-sm text-slate-500';
        empty.textContent = 'Kelas tidak ditemukan';
        filterKelasResults.appendChild(empty);
        filterKelasResults.classList.remove('hidden');
        return;
    }

    matches.forEach((kelas) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
        button.textContent = kelas.nama;
        button.addEventListener('mousedown', (event) => {
            event.preventDefault();
            selectFilterKelas(kelas);
        });
        filterKelasResults.appendChild(button);
    });

    filterKelasResults.classList.remove('hidden');
}

filterKelasSearch.addEventListener('input', renderFilterKelasResults);
filterKelasSearch.addEventListener('focus', renderFilterKelasResults);
filterKelasSearch.addEventListener('blur', () => {
    setTimeout(() => filterKelasResults.classList.add('hidden'), 120);
});
filterKelasClear.addEventListener('click', clearFilterKelas);
</script>
@endsection
