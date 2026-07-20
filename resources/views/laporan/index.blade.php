@extends('layouts.app', ['title' => 'Laporan Presensi'])
@section('content')
<form class="card" method="get">
    <div class="grid">
        <div class="form-row">
            <label>Kelas</label>
            <div class="relative">
                <input id="laporan-kelas-search" class="input min-h-11 pr-10" value="{{ ($filters['kelas_id'] ?? '') ? ($kelas[$filters['kelas_id']] ?? '') : '' }}" placeholder="Cari kelas, contoh: X 1 atau XI 10" autocomplete="off">
                <input id="laporan-kelas-id" type="hidden" name="kelas_id" value="{{ $filters['kelas_id'] ?? '' }}">
                <button id="laporan-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['kelas_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="laporan-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
        </div>
        <div class="form-row"><label>Tanggal</label><input class="input" type="date" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}"></div>
        <div class="form-row">
            <label>Mata Pelajaran</label>
            <select name="mata_pelajaran_id">
                <option value="">Semua mapel</option>
                @foreach($mataPelajarans as $id => $nama)
                    <option value="{{ $id }}" @selected(($filters['mata_pelajaran_id'] ?? '') == $id)>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-row"><label>Semester</label><select name="semester"><option value="">Semua</option><option value="ganjil" @selected(($filters['semester'] ?? '') === 'ganjil')>Ganjil</option><option value="genap" @selected(($filters['semester'] ?? '') === 'genap')>Genap</option></select></div>
    </div>
    <div class="actions"><button class="btn">Filter</button><a class="btn light" href="{{ route('laporan.excel', request()->query()) }}">Export Excel</a><a class="btn light" href="{{ route('laporan.pdf', request()->query()) }}">Export PDF</a></div>
</form>
<div class="card">
    <div class="mb-4">
        <h2 class="text-xl font-bold text-slate-950">Daftar Presensi</h2>
        <p class="mt-1 text-sm text-slate-500">Admin dapat memperbarui status siswa yang tidak hadir menjadi izin, sakit, atau alpha.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="table min-w-[1100px]">
            <tr>
                <th>Tanggal</th>
                <th>Kelas</th>
                <th>Siswa</th>
                <th>Mapel</th>
                <th>Jam Sesi</th>
                <th>Waktu</th>
                <th>Status & Keterangan</th>
                <th>Aksi</th>
            </tr>
            @forelse($presensis as $p)
                <tr>
                    <td>{{ $p->sesiPresensi->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $p->siswa->kelas->nama }}</td>
                    <td>
                        <div class="font-bold text-slate-950">{{ $p->siswa->nama }}</div>
                        <div class="text-xs font-semibold text-slate-500">NIS: {{ $p->siswa->nis }}</div>
                    </td>
                    <td>{{ $p->sesiPresensi->mataPelajaran->nama }}</td>
                    <td>{{ substr($p->sesiPresensi->jam_mulai, 0, 5) }} - {{ substr($p->sesiPresensi->jam_selesai, 0, 5) }}</td>
                    <td>{{ optional($p->waktu_presensi)->format('H:i:s') ?? '-' }}</td>
                    <td>
                        <form id="status-form-{{ $p->id }}" method="post" action="{{ route('laporan.presensi.status', $p) }}" class="grid min-w-96 gap-2 sm:grid-cols-[140px_1fr]">
                            @csrf
                            @method('patch')
                            <select name="status" class="input min-h-11">
                                <option value="hadir" @selected($p->status === 'hadir')>Hadir</option>
                                <option value="izin" @selected($p->status === 'izin')>Izin</option>
                                <option value="sakit" @selected($p->status === 'sakit')>Sakit</option>
                                <option value="alpha" @selected($p->status === 'alpha')>Alpha</option>
                            </select>
                            <input class="input min-h-11" name="keterangan" value="{{ $p->keterangan }}" placeholder="Keterangan izin/sakit/alpha">
                        </form>
                    </td>
                    <td>
                        <button class="btn min-h-11" type="submit" form="status-form-{{ $p->id }}">Simpan</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Data tidak ditemukan.</td></tr>
            @endforelse
        </table>
    </div>

    <div class="mt-5">{{ $presensis->links() }}</div>
</div>

@php
    $laporanKelasOptions = $kelas->map(function ($nama, $id) {
        return [
            'id' => $id,
            'nama' => $nama,
        ];
    })->values();
@endphp

<script>
const laporanKelasOptions = @json($laporanKelasOptions);
const laporanKelasSearch = document.getElementById('laporan-kelas-search');
const laporanKelasId = document.getElementById('laporan-kelas-id');
const laporanKelasResults = document.getElementById('laporan-kelas-results');
const laporanKelasClear = document.getElementById('laporan-kelas-clear');

function normalizeLaporanKelas(value) {
    return value.toLowerCase().replace(/\s+/g, ' ').trim();
}

function matchesLaporanKelas(nama, keyword) {
    const normalizedNama = normalizeLaporanKelas(nama);

    if (['x', 'xi', 'xii'].includes(keyword)) {
        return normalizedNama.startsWith(`${keyword} `);
    }

    return normalizedNama.includes(keyword);
}

function compareLaporanKelas(a, b) {
    const parse = (value) => {
        const match = value.nama.match(/^(X|XI|XII)\s+(\d+)$/i);
        const tingkat = { x: 1, xi: 2, xii: 3 };

        return match ? [tingkat[match[1].toLowerCase()] || 99, Number(match[2])] : [99, value.nama];
    };
    const left = parse(a);
    const right = parse(b);

    return left[0] === right[0] ? left[1] - right[1] : left[0] - right[0];
}

function selectLaporanKelas(kelas) {
    laporanKelasSearch.value = kelas.nama;
    laporanKelasId.value = kelas.id;
    laporanKelasResults.classList.add('hidden');
    laporanKelasClear.classList.remove('hidden');
    laporanKelasClear.classList.add('flex');
}

function clearLaporanKelas() {
    laporanKelasSearch.value = '';
    laporanKelasId.value = '';
    laporanKelasResults.classList.add('hidden');
    laporanKelasClear.classList.add('hidden');
    laporanKelasClear.classList.remove('flex');
}

function renderLaporanKelasResults() {
    const keyword = normalizeLaporanKelas(laporanKelasSearch.value);
    laporanKelasResults.innerHTML = '';
    laporanKelasId.value = '';
    laporanKelasClear.classList.toggle('hidden', laporanKelasSearch.value.length === 0);
    laporanKelasClear.classList.toggle('flex', laporanKelasSearch.value.length > 0);

    if (!keyword) {
        laporanKelasResults.classList.add('hidden');
        return;
    }

    const matches = laporanKelasOptions
        .filter((kelas) => matchesLaporanKelas(kelas.nama, keyword))
        .sort(compareLaporanKelas)
        .slice(0, 10);

    if (!matches.length) {
        const empty = document.createElement('div');
        empty.className = 'px-3 py-2 text-sm text-slate-500';
        empty.textContent = 'Kelas tidak ditemukan';
        laporanKelasResults.appendChild(empty);
        laporanKelasResults.classList.remove('hidden');
        return;
    }

    matches.forEach((kelas) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
        button.textContent = kelas.nama;
        button.addEventListener('mousedown', (event) => {
            event.preventDefault();
            selectLaporanKelas(kelas);
        });
        laporanKelasResults.appendChild(button);
    });

    laporanKelasResults.classList.remove('hidden');
}

laporanKelasSearch.addEventListener('input', renderLaporanKelasResults);
laporanKelasSearch.addEventListener('focus', renderLaporanKelasResults);
laporanKelasSearch.addEventListener('blur', () => {
    setTimeout(() => laporanKelasResults.classList.add('hidden'), 120);
});
laporanKelasClear.addEventListener('click', () => {
    clearLaporanKelas();
    laporanKelasSearch.focus();
});
</script>
@endsection
