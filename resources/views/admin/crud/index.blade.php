@extends('layouts.app', ['title' => $title])

@section('content')
<section class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-950/5">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Data Master</p>
            <h2 class="mt-2 text-2xl font-bold text-slate-950">{{ $title }}</h2>
            <p class="mt-1 text-sm leading-relaxed text-slate-500">Kelola data {{ strtolower($title) }} yang digunakan pada sistem presensi.</p>
        </div>
        <a class="btn w-full sm:w-auto" href="{{ route($route.'.create') }}">Tambah {{ $title }}</a>
    </div>
</section>

@if($route === 'admin.jadwals')
    <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
        <form class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]" method="get" action="{{ route($route.'.index') }}">
            <div class="relative">
                <input id="admin-jadwal-kelas-search" class="input min-h-11 pr-10" value="{{ ($filters['kelas_id'] ?? '') ? ($kelasOptions[$filters['kelas_id']] ?? '') : '' }}" placeholder="Cari kelas, contoh: X 1" autocomplete="off">
                <input id="admin-jadwal-kelas-id" type="hidden" name="kelas_id" value="{{ $filters['kelas_id'] ?? '' }}">
                <button id="admin-jadwal-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['kelas_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-jadwal-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>

            <select class="min-h-11" name="hari">
                <option value="">Semua hari</option>
                @foreach($hariList as $hari)
                    <option value="{{ $hari }}" @selected(($filters['hari'] ?? '') === $hari)>{{ $hari }}</option>
                @endforeach
            </select>

            <div class="grid grid-cols-2 gap-3 lg:col-span-2 lg:ml-auto lg:w-fit">
                <button class="btn light min-h-11 min-w-32 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
                <a class="btn light min-h-11 min-w-32 bg-slate-100 text-slate-700 hover:bg-slate-200" href="{{ route($route.'.index') }}">Reset</a>
            </div>
        </form>
    </section>
@endif

@if($route === 'admin.mata-pelajarans')
    <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
        <form class="grid gap-3 sm:grid-cols-[1fr_auto_auto]" method="get" action="{{ route($route.'.index') }}">
            <div class="relative">
                <input id="admin-mapel-search" class="input min-h-11 pr-10" type="text" name="nama" value="{{ $filters['nama'] ?? '' }}" placeholder="Cari mata pelajaran, contoh: Matematika" autocomplete="off">
                <button id="admin-mapel-clear" class="absolute inset-y-0 right-2 {{ ($filters['nama'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-mapel-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
            <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
            <a class="btn light min-h-11 bg-slate-100 text-slate-700 hover:bg-slate-200" href="{{ route($route.'.index') }}">Reset</a>
        </form>
    </section>
@endif

@if($route === 'admin.kelas')
    <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
        <form class="grid gap-3 sm:grid-cols-[1fr_auto_auto]" method="get" action="{{ route($route.'.index') }}">
            <div class="relative">
                <input id="admin-kelas-search" class="input min-h-11 pr-10" type="text" name="nama" value="{{ $filters['nama'] ?? '' }}" placeholder="Cari kelas, contoh: X 1 atau XI 10" autocomplete="off">
                <button id="admin-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['nama'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
            <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
            <a class="btn light min-h-11 bg-slate-100 text-slate-700 hover:bg-slate-200" href="{{ route($route.'.index') }}">Reset</a>
        </form>
    </section>
@endif

@if($route === 'admin.siswas')
    <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
        <form class="grid gap-3 sm:grid-cols-[1fr_auto_auto]" method="get" action="{{ route($route.'.index') }}">
            <div class="relative">
                <input id="admin-siswa-kelas-search" class="input min-h-11 pr-10" value="{{ ($filters['kelas_id'] ?? '') ? ($kelasOptions[$filters['kelas_id']] ?? '') : '' }}" placeholder="Cari kelas, contoh: X 1 atau XI 10" autocomplete="off">
                <input id="admin-siswa-kelas-id" type="hidden" name="kelas_id" value="{{ $filters['kelas_id'] ?? '' }}">
                <button id="admin-siswa-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['kelas_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-siswa-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
            <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
            <a class="btn light min-h-11 bg-slate-100 text-slate-700 hover:bg-slate-200" href="{{ route($route.'.index') }}">Reset</a>
        </form>
    </section>
@endif

@if($route === 'admin.gurus')
    <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
        <form class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto_auto]" method="get" action="{{ route($route.'.index') }}">
            <div class="relative">
                <input id="admin-guru-search" class="input min-h-11 pr-10" type="text" name="nama" value="{{ $filters['nama'] ?? '' }}" placeholder="Cari guru, contoh: Budi Santoso" autocomplete="off">
                <button id="admin-guru-clear" class="absolute inset-y-0 right-2 {{ ($filters['nama'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-guru-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
            <div class="relative">
                <input id="admin-guru-mapel-search" class="input min-h-11 pr-10" type="text" value="{{ ($filters['mata_pelajaran_id'] ?? '') ? ($mapelOptions[$filters['mata_pelajaran_id']] ?? '') : '' }}" placeholder="Cari mapel, contoh: Matematika" autocomplete="off">
                <input id="admin-guru-mapel-id" type="hidden" name="mata_pelajaran_id" value="{{ $filters['mata_pelajaran_id'] ?? '' }}">
                <button id="admin-guru-mapel-clear" class="absolute inset-y-0 right-2 {{ ($filters['mata_pelajaran_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-guru-mapel-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
            <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
            <a class="btn light min-h-11 bg-slate-100 text-slate-700 hover:bg-slate-200" href="{{ route($route.'.index') }}">Reset</a>
        </form>
    </section>
@endif

@if($route === 'admin.users')
    <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
        <form class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]" method="get" action="{{ route($route.'.index') }}">
            <div class="relative">
                <input id="admin-user-search" class="input min-h-11 pr-10" type="text" name="nama" value="{{ $filters['nama'] ?? '' }}" placeholder="Cari nama user" autocomplete="off">
                <button id="admin-user-clear" class="absolute inset-y-0 right-2 {{ ($filters['nama'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-user-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
            <select id="admin-user-role" class="min-h-11" name="role">
                <option value="">Semua role</option>
                @foreach($roleOptions ?? [] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <div id="admin-user-kelas-filter" class="relative {{ ($filters['role'] ?? '') === 'siswa' ? '' : 'hidden' }}">
                <input id="admin-user-kelas-search" class="input min-h-11 pr-10" value="{{ ($filters['kelas_id'] ?? '') ? ($kelasOptions[$filters['kelas_id']] ?? '') : '' }}" placeholder="Cari kelas siswa" autocomplete="off">
                <input id="admin-user-kelas-id" type="hidden" name="kelas_id" value="{{ $filters['kelas_id'] ?? '' }}">
                <button id="admin-user-kelas-clear" class="absolute inset-y-0 right-2 {{ ($filters['kelas_id'] ?? '') ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" type="button">x</button>
                <div id="admin-user-kelas-results" class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15"></div>
            </div>
            <div class="grid grid-cols-2 gap-3 lg:col-span-2 lg:ml-auto lg:w-fit">
                <button class="btn light min-h-11 min-w-32 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
                <a class="btn light min-h-11 min-w-32 bg-slate-100 text-slate-700 hover:bg-slate-200" href="{{ route($route.'.index') }}">Reset</a>
            </div>
        </form>
    </section>
@endif

<section class="admin-card">
    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="admin-section-title">Daftar {{ $title }}</h2>
            <p class="admin-section-subtitle">
                @if($route === 'admin.jadwals' && empty($hasFilter))
                    Pilih filter kelas atau hari terlebih dahulu untuk menampilkan jadwal.
                @elseif($route === 'admin.gurus' && empty($hasFilter))
                    Cari guru atau pilih mata pelajaran terlebih dahulu untuk menampilkan data.
                @elseif($route === 'admin.gurus')
                    Data guru ditampilkan berdasarkan nama atau mata pelajaran yang dicari.
                @elseif($route === 'admin.users' && empty($hasFilter))
                    Pilih role lalu cari nama user untuk menampilkan data.
                @elseif($route === 'admin.users')
                    Data user ditampilkan berdasarkan role, nama, dan kelas yang dipilih.
                @elseif($route === 'admin.siswas' && empty($hasFilter))
                    Cari kelas terlebih dahulu untuk menampilkan daftar siswa.
                @elseif($route === 'admin.siswas')
                    Data siswa ditampilkan berdasarkan kelas yang dipilih.
                @elseif($route === 'admin.kelas' && empty($hasFilter))
                    Cari kelas terlebih dahulu untuk menampilkan data.
                @elseif($route === 'admin.kelas')
                    Data ditampilkan berdasarkan kelas yang dicari.
                @elseif($route === 'admin.mata-pelajarans' && empty($hasFilter))
                    Cari mata pelajaran terlebih dahulu untuk menampilkan data.
                @elseif($route === 'admin.mata-pelajarans')
                    Data ditampilkan berdasarkan nama mata pelajaran yang dicari.
                @else
                    Data ditampilkan berdasarkan urutan terbaru.
                @endif
            </p>
        </div>
        <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $rows->total() }} data</span>
    </div>

    <table class="table">
        <tr>
            @foreach($headers as $header)
                <th>{{ $header }}</th>
            @endforeach
            <th>Aksi</th>
        </tr>

        @forelse($rows as $row)
            <tr>
                @foreach($columns as $column)
                    <td>{{ data_get($row, $column) === true ? 'Ya' : (data_get($row, $column) === false ? 'Tidak' : data_get($row, $column)) }}</td>
                @endforeach
                <td>
                    <div class="actions">
                        @if($route === 'admin.siswas')
                            <a class="btn light border border-blue-100 bg-blue-50 text-blue-700 hover:bg-blue-100" href="{{ route('admin.siswas.rekap', $row) }}">Rekap</a>
                        @endif
                        <a class="btn light" href="{{ route($route.'.edit', $row) }}">Edit</a>
                        <form method="post" action="{{ route($route.'.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('delete')
                            <button class="btn danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($headers) + 1 }}" class="py-8 text-center text-slate-500">
                    @if($route === 'admin.jadwals' && empty($hasFilter))
                        Silakan pilih kelas atau hari terlebih dahulu.
                    @elseif($route === 'admin.gurus' && empty($hasFilter))
                        Silakan cari nama guru atau pilih mata pelajaran terlebih dahulu.
                    @elseif($route === 'admin.gurus')
                        Guru tidak ditemukan.
                    @elseif($route === 'admin.users' && empty($hasFilter))
                        Silakan pilih role atau cari nama user terlebih dahulu.
                    @elseif($route === 'admin.users')
                        User tidak ditemukan.
                    @elseif($route === 'admin.siswas' && empty($hasFilter))
                        Silakan pilih kelas terlebih dahulu.
                    @elseif($route === 'admin.siswas')
                        Belum ada siswa pada kelas ini.
                    @elseif($route === 'admin.kelas' && empty($hasFilter))
                        Silakan cari kelas terlebih dahulu.
                    @elseif($route === 'admin.kelas')
                        Kelas tidak ditemukan.
                    @elseif($route === 'admin.mata-pelajarans' && empty($hasFilter))
                        Silakan cari nama mata pelajaran terlebih dahulu.
                    @elseif($route === 'admin.mata-pelajarans')
                        Mata pelajaran tidak ditemukan.
                    @else
                        Belum ada data.
                    @endif
                </td>
            </tr>
        @endforelse
    </table>

    <div class="mt-5">
        {{ $rows->links() }}
    </div>
</section>

@if($route === 'admin.jadwals')
    @php
        $adminJadwalKelasSearchOptions = $kelasOptions->map(function ($nama, $id) {
            return [
                'id' => $id,
                'nama' => $nama,
            ];
        })->values();
    @endphp

    <script>
    const adminJadwalKelasOptions = @json($adminJadwalKelasSearchOptions);
    const adminJadwalKelasSearch = document.getElementById('admin-jadwal-kelas-search');
    const adminJadwalKelasId = document.getElementById('admin-jadwal-kelas-id');
    const adminJadwalKelasResults = document.getElementById('admin-jadwal-kelas-results');
    const adminJadwalKelasClear = document.getElementById('admin-jadwal-kelas-clear');

    function normalizeAdminJadwalKelas(value) {
        return value.toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function compareAdminJadwalKelas(a, b) {
        const parse = (value) => {
            const match = value.nama.match(/^(X|XI|XII)\s+(\d+)$/i);
            const tingkat = { x: 1, xi: 2, xii: 3 };

            return match ? [tingkat[match[1].toLowerCase()] || 99, Number(match[2])] : [99, value.nama];
        };
        const left = parse(a);
        const right = parse(b);

        return left[0] === right[0] ? left[1] - right[1] : left[0] - right[0];
    }

    function selectAdminJadwalKelas(kelas) {
        adminJadwalKelasSearch.value = kelas.nama;
        adminJadwalKelasId.value = kelas.id;
        adminJadwalKelasResults.classList.add('hidden');
        adminJadwalKelasClear.classList.remove('hidden');
        adminJadwalKelasClear.classList.add('flex');
    }

    function clearAdminJadwalKelas() {
        adminJadwalKelasSearch.value = '';
        adminJadwalKelasId.value = '';
        adminJadwalKelasResults.classList.add('hidden');
        adminJadwalKelasClear.classList.add('hidden');
        adminJadwalKelasClear.classList.remove('flex');
    }

    function renderAdminJadwalKelasResults() {
        const keyword = normalizeAdminJadwalKelas(adminJadwalKelasSearch.value);
        adminJadwalKelasResults.innerHTML = '';
        adminJadwalKelasId.value = '';
        adminJadwalKelasClear.classList.toggle('hidden', adminJadwalKelasSearch.value.length === 0);
        adminJadwalKelasClear.classList.toggle('flex', adminJadwalKelasSearch.value.length > 0);

        if (!keyword) {
            adminJadwalKelasResults.classList.add('hidden');
            return;
        }

        const matches = adminJadwalKelasOptions
            .filter((kelas) => normalizeAdminJadwalKelas(kelas.nama).includes(keyword))
            .sort(compareAdminJadwalKelas)
            .slice(0, 10);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Kelas tidak ditemukan';
            adminJadwalKelasResults.appendChild(empty);
            adminJadwalKelasResults.classList.remove('hidden');
            return;
        }

        matches.forEach((kelas) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            button.textContent = kelas.nama;
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminJadwalKelas(kelas);
            });
            adminJadwalKelasResults.appendChild(button);
        });

        adminJadwalKelasResults.classList.remove('hidden');
    }

    adminJadwalKelasSearch.addEventListener('input', renderAdminJadwalKelasResults);
    adminJadwalKelasSearch.addEventListener('focus', renderAdminJadwalKelasResults);
    adminJadwalKelasSearch.addEventListener('blur', () => {
        setTimeout(() => adminJadwalKelasResults.classList.add('hidden'), 120);
    });
    adminJadwalKelasClear.addEventListener('click', clearAdminJadwalKelas);
    </script>
@endif

@if($route === 'admin.mata-pelajarans')
    <script>
    const adminMapelOptions = @json($mataPelajaranOptions ?? []);
    const adminMapelSearch = document.getElementById('admin-mapel-search');
    const adminMapelResults = document.getElementById('admin-mapel-results');
    const adminMapelClear = document.getElementById('admin-mapel-clear');

    function normalizeAdminMapel(value) {
        return value.toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function selectAdminMapel(nama) {
        adminMapelSearch.value = nama;
        adminMapelResults.classList.add('hidden');
        adminMapelClear.classList.remove('hidden');
        adminMapelClear.classList.add('flex');
    }

    function clearAdminMapel() {
        adminMapelSearch.value = '';
        adminMapelResults.classList.add('hidden');
        adminMapelClear.classList.add('hidden');
        adminMapelClear.classList.remove('flex');
        adminMapelSearch.focus();
    }

    function renderAdminMapelResults() {
        const keyword = normalizeAdminMapel(adminMapelSearch.value);
        adminMapelResults.innerHTML = '';
        adminMapelClear.classList.toggle('hidden', adminMapelSearch.value.length === 0);
        adminMapelClear.classList.toggle('flex', adminMapelSearch.value.length > 0);

        if (!keyword) {
            adminMapelResults.classList.add('hidden');
            return;
        }

        const matches = adminMapelOptions
            .filter((nama) => normalizeAdminMapel(nama).includes(keyword))
            .slice(0, 10);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Mata pelajaran tidak ditemukan';
            adminMapelResults.appendChild(empty);
            adminMapelResults.classList.remove('hidden');
            return;
        }

        matches.forEach((nama) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            button.textContent = nama;
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminMapel(nama);
            });
            adminMapelResults.appendChild(button);
        });

        adminMapelResults.classList.remove('hidden');
    }

    adminMapelSearch.addEventListener('input', renderAdminMapelResults);
    adminMapelSearch.addEventListener('focus', renderAdminMapelResults);
    adminMapelSearch.addEventListener('blur', () => {
        setTimeout(() => adminMapelResults.classList.add('hidden'), 120);
    });
    adminMapelClear.addEventListener('click', clearAdminMapel);
    </script>
@endif

@if($route === 'admin.kelas')
    <script>
    const adminKelasOptions = @json($kelasSearchOptions ?? []);
    const adminKelasSearch = document.getElementById('admin-kelas-search');
    const adminKelasResults = document.getElementById('admin-kelas-results');
    const adminKelasClear = document.getElementById('admin-kelas-clear');

    function normalizeAdminKelas(value) {
        return value.toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function matchesAdminKelas(nama, keyword) {
        const normalizedNama = normalizeAdminKelas(nama);

        if (['x', 'xi', 'xii'].includes(keyword)) {
            return normalizedNama.startsWith(`${keyword} `);
        }

        return normalizedNama.includes(keyword);
    }

    function compareAdminKelas(a, b) {
        const parse = (value) => {
            const match = value.match(/^(X|XI|XII)\s+(\d+)$/i);
            const tingkat = { x: 1, xi: 2, xii: 3 };

            return match ? [tingkat[match[1].toLowerCase()] || 99, Number(match[2])] : [99, value];
        };
        const left = parse(a);
        const right = parse(b);

        return left[0] === right[0] ? left[1] - right[1] : left[0] - right[0];
    }

    function selectAdminKelas(nama) {
        adminKelasSearch.value = nama;
        adminKelasResults.classList.add('hidden');
        adminKelasClear.classList.remove('hidden');
        adminKelasClear.classList.add('flex');
    }

    function clearAdminKelas() {
        adminKelasSearch.value = '';
        adminKelasResults.classList.add('hidden');
        adminKelasClear.classList.add('hidden');
        adminKelasClear.classList.remove('flex');
        adminKelasSearch.focus();
    }

    function renderAdminKelasResults() {
        const keyword = normalizeAdminKelas(adminKelasSearch.value);
        adminKelasResults.innerHTML = '';
        adminKelasClear.classList.toggle('hidden', adminKelasSearch.value.length === 0);
        adminKelasClear.classList.toggle('flex', adminKelasSearch.value.length > 0);

        if (!keyword) {
            adminKelasResults.classList.add('hidden');
            return;
        }

        const matches = adminKelasOptions
            .filter((nama) => matchesAdminKelas(nama, keyword))
            .sort(compareAdminKelas)
            .slice(0, 10);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Kelas tidak ditemukan';
            adminKelasResults.appendChild(empty);
            adminKelasResults.classList.remove('hidden');
            return;
        }

        matches.forEach((nama) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            button.textContent = nama;
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminKelas(nama);
            });
            adminKelasResults.appendChild(button);
        });

        adminKelasResults.classList.remove('hidden');
    }

    adminKelasSearch.addEventListener('input', renderAdminKelasResults);
    adminKelasSearch.addEventListener('focus', renderAdminKelasResults);
    adminKelasSearch.addEventListener('blur', () => {
        setTimeout(() => adminKelasResults.classList.add('hidden'), 120);
    });
    adminKelasClear.addEventListener('click', clearAdminKelas);
    </script>
@endif

@if($route === 'admin.siswas')
    @php
        $adminSiswaKelasSearchOptions = $kelasOptions->map(function ($nama, $id) {
            return [
                'id' => $id,
                'nama' => $nama,
            ];
        })->values();
    @endphp

    <script>
    const adminSiswaKelasOptions = @json($adminSiswaKelasSearchOptions);
    const adminSiswaKelasSearch = document.getElementById('admin-siswa-kelas-search');
    const adminSiswaKelasId = document.getElementById('admin-siswa-kelas-id');
    const adminSiswaKelasResults = document.getElementById('admin-siswa-kelas-results');
    const adminSiswaKelasClear = document.getElementById('admin-siswa-kelas-clear');

    function normalizeAdminSiswaKelas(value) {
        return value.toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function matchesAdminSiswaKelas(nama, keyword) {
        const normalizedNama = normalizeAdminSiswaKelas(nama);

        if (['x', 'xi', 'xii'].includes(keyword)) {
            return normalizedNama.startsWith(`${keyword} `);
        }

        return normalizedNama.includes(keyword);
    }

    function compareAdminSiswaKelas(a, b) {
        const parse = (value) => {
            const match = value.nama.match(/^(X|XI|XII)\s+(\d+)$/i);
            const tingkat = { x: 1, xi: 2, xii: 3 };

            return match ? [tingkat[match[1].toLowerCase()] || 99, Number(match[2])] : [99, value.nama];
        };
        const left = parse(a);
        const right = parse(b);

        return left[0] === right[0] ? left[1] - right[1] : left[0] - right[0];
    }

    function selectAdminSiswaKelas(kelas) {
        adminSiswaKelasSearch.value = kelas.nama;
        adminSiswaKelasId.value = kelas.id;
        adminSiswaKelasResults.classList.add('hidden');
        adminSiswaKelasClear.classList.remove('hidden');
        adminSiswaKelasClear.classList.add('flex');
    }

    function clearAdminSiswaKelas() {
        adminSiswaKelasSearch.value = '';
        adminSiswaKelasId.value = '';
        adminSiswaKelasResults.classList.add('hidden');
        adminSiswaKelasClear.classList.add('hidden');
        adminSiswaKelasClear.classList.remove('flex');
        adminSiswaKelasSearch.focus();
    }

    function renderAdminSiswaKelasResults() {
        const keyword = normalizeAdminSiswaKelas(adminSiswaKelasSearch.value);
        adminSiswaKelasResults.innerHTML = '';
        adminSiswaKelasId.value = '';
        adminSiswaKelasClear.classList.toggle('hidden', adminSiswaKelasSearch.value.length === 0);
        adminSiswaKelasClear.classList.toggle('flex', adminSiswaKelasSearch.value.length > 0);

        if (!keyword) {
            adminSiswaKelasResults.classList.add('hidden');
            return;
        }

        const matches = adminSiswaKelasOptions
            .filter((kelas) => matchesAdminSiswaKelas(kelas.nama, keyword))
            .sort(compareAdminSiswaKelas)
            .slice(0, 10);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Kelas tidak ditemukan';
            adminSiswaKelasResults.appendChild(empty);
            adminSiswaKelasResults.classList.remove('hidden');
            return;
        }

        matches.forEach((kelas) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            button.textContent = kelas.nama;
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminSiswaKelas(kelas);
            });
            adminSiswaKelasResults.appendChild(button);
        });

        adminSiswaKelasResults.classList.remove('hidden');
    }

    adminSiswaKelasSearch.addEventListener('input', renderAdminSiswaKelasResults);
    adminSiswaKelasSearch.addEventListener('focus', renderAdminSiswaKelasResults);
    adminSiswaKelasSearch.addEventListener('blur', () => {
        setTimeout(() => adminSiswaKelasResults.classList.add('hidden'), 120);
    });
    adminSiswaKelasClear.addEventListener('click', clearAdminSiswaKelas);
    </script>
@endif

@if($route === 'admin.gurus')
    @php
        $adminGuruMapelSearchOptions = collect($mapelOptions ?? [])->map(function ($nama, $id) {
            return [
                'id' => $id,
                'nama' => $nama,
            ];
        })->values();
    @endphp
    <script>
    const adminGuruOptions = @json($guruSearchOptions ?? []);
    const adminGuruMapelOptions = @json($adminGuruMapelSearchOptions);
    const adminGuruSearch = document.getElementById('admin-guru-search');
    const adminGuruResults = document.getElementById('admin-guru-results');
    const adminGuruClear = document.getElementById('admin-guru-clear');
    const adminGuruMapelSearch = document.getElementById('admin-guru-mapel-search');
    const adminGuruMapelId = document.getElementById('admin-guru-mapel-id');
    const adminGuruMapelResults = document.getElementById('admin-guru-mapel-results');
    const adminGuruMapelClear = document.getElementById('admin-guru-mapel-clear');

    function normalizeAdminGuru(value) {
        return value.toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function adminGuruWords(value) {
        return normalizeAdminGuru(value).split(/[\s._@-]+/).filter(Boolean);
    }

    function matchesAdminGuru(nama, keyword) {
        return adminGuruWords(nama).some((word) => word.startsWith(keyword)) || normalizeAdminGuru(nama).includes(keyword);
    }

    function matchesAdminGuruMapel(nama, keyword) {
        return adminGuruWords(nama).some((word) => word.startsWith(keyword)) || normalizeAdminGuru(nama).includes(keyword);
    }

    function appendAdminGuruHighlight(parent, label, keyword) {
        const normalizedLabel = label.toLowerCase();
        const normalizedKeyword = keyword.toLowerCase();
        const index = normalizedLabel.indexOf(normalizedKeyword);

        if (index === -1) {
            parent.textContent = label;
            return;
        }

        if (index > 0) {
            parent.appendChild(document.createTextNode(label.slice(0, index)));
        }

        const mark = document.createElement('span');
        mark.className = 'rounded bg-blue-100 px-0.5 font-bold text-blue-700';
        mark.textContent = label.slice(index, index + keyword.length);
        parent.appendChild(mark);

        if (index + keyword.length < label.length) {
            parent.appendChild(document.createTextNode(label.slice(index + keyword.length)));
        }
    }

    function selectAdminGuru(nama) {
        adminGuruSearch.value = nama;
        adminGuruResults.classList.add('hidden');
        adminGuruClear.classList.remove('hidden');
        adminGuruClear.classList.add('flex');
    }

    function clearAdminGuru() {
        adminGuruSearch.value = '';
        adminGuruResults.classList.add('hidden');
        adminGuruClear.classList.add('hidden');
        adminGuruClear.classList.remove('flex');
        adminGuruSearch.focus();
    }

    function selectAdminGuruMapel(mapel) {
        adminGuruMapelSearch.value = mapel.nama;
        adminGuruMapelId.value = mapel.id;
        adminGuruMapelResults.classList.add('hidden');
        adminGuruMapelClear.classList.remove('hidden');
        adminGuruMapelClear.classList.add('flex');
    }

    function clearAdminGuruMapel() {
        adminGuruMapelSearch.value = '';
        adminGuruMapelId.value = '';
        adminGuruMapelResults.classList.add('hidden');
        adminGuruMapelClear.classList.add('hidden');
        adminGuruMapelClear.classList.remove('flex');
        adminGuruMapelSearch.focus();
    }

    function renderAdminGuruResults() {
        const keyword = normalizeAdminGuru(adminGuruSearch.value);
        adminGuruResults.innerHTML = '';
        adminGuruClear.classList.toggle('hidden', adminGuruSearch.value.length === 0);
        adminGuruClear.classList.toggle('flex', adminGuruSearch.value.length > 0);

        if (!keyword) {
            adminGuruResults.classList.add('hidden');
            return;
        }

        const matches = adminGuruOptions
            .filter((nama) => matchesAdminGuru(nama, keyword))
            .slice(0, 10);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Guru tidak ditemukan';
            adminGuruResults.appendChild(empty);
            adminGuruResults.classList.remove('hidden');
            return;
        }

        matches.forEach((nama) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            appendAdminGuruHighlight(button, nama, keyword);
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminGuru(nama);
            });
            adminGuruResults.appendChild(button);
        });

        adminGuruResults.classList.remove('hidden');
    }

    function renderAdminGuruMapelResults() {
        const keyword = normalizeAdminGuru(adminGuruMapelSearch.value);
        adminGuruMapelId.value = '';
        adminGuruMapelResults.innerHTML = '';
        adminGuruMapelClear.classList.toggle('hidden', adminGuruMapelSearch.value.length === 0);
        adminGuruMapelClear.classList.toggle('flex', adminGuruMapelSearch.value.length > 0);

        const matches = adminGuruMapelOptions
            .filter((mapel) => !keyword || matchesAdminGuruMapel(mapel.nama, keyword))
            .slice(0, 12);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Mapel tidak ditemukan';
            adminGuruMapelResults.appendChild(empty);
            adminGuruMapelResults.classList.remove('hidden');
            return;
        }

        matches.forEach((mapel) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';

            if (keyword) {
                appendAdminGuruHighlight(button, mapel.nama, keyword);
            } else {
                button.textContent = mapel.nama;
            }

            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminGuruMapel(mapel);
            });
            adminGuruMapelResults.appendChild(button);
        });

        adminGuruMapelResults.classList.remove('hidden');
    }

    adminGuruSearch.addEventListener('input', renderAdminGuruResults);
    adminGuruSearch.addEventListener('focus', renderAdminGuruResults);
    adminGuruSearch.addEventListener('blur', () => {
        setTimeout(() => adminGuruResults.classList.add('hidden'), 120);
    });
    adminGuruClear.addEventListener('click', clearAdminGuru);

    adminGuruMapelSearch.addEventListener('input', renderAdminGuruMapelResults);
    adminGuruMapelSearch.addEventListener('focus', renderAdminGuruMapelResults);
    adminGuruMapelSearch.addEventListener('blur', () => {
        setTimeout(() => adminGuruMapelResults.classList.add('hidden'), 120);
    });
    adminGuruMapelClear.addEventListener('click', clearAdminGuruMapel);
    </script>
@endif

@if($route === 'admin.users')
    @php
        $adminUserKelasSearchOptions = $kelasOptions->map(function ($nama, $id) {
            return [
                'id' => $id,
                'nama' => $nama,
            ];
        })->values();
    @endphp

    <script>
    const adminUserOptions = @json($userSearchOptions ?? []);
    const adminUserOptionsByRole = @json($userSearchOptionsByRole ?? []);
    const adminUserKelasOptions = @json($adminUserKelasSearchOptions ?? []);
    const adminUserSearch = document.getElementById('admin-user-search');
    const adminUserRole = document.getElementById('admin-user-role');
    const adminUserResults = document.getElementById('admin-user-results');
    const adminUserClear = document.getElementById('admin-user-clear');
    const adminUserKelasFilter = document.getElementById('admin-user-kelas-filter');
    const adminUserKelasSearch = document.getElementById('admin-user-kelas-search');
    const adminUserKelasId = document.getElementById('admin-user-kelas-id');
    const adminUserKelasResults = document.getElementById('admin-user-kelas-results');
    const adminUserKelasClear = document.getElementById('admin-user-kelas-clear');

    function normalizeAdminUser(value) {
        return value.toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function adminUserWords(value) {
        return normalizeAdminUser(value).split(/[\s._@-]+/).filter(Boolean);
    }

    function matchesAdminUser(label, keyword) {
        return adminUserWords(label).some((word) => word.startsWith(keyword)) || normalizeAdminUser(label).includes(keyword);
    }

    function currentAdminUserOptions() {
        return adminUserOptionsByRole[adminUserRole.value] || adminUserOptions;
    }

    function appendAdminUserHighlight(parent, label, keyword) {
        const normalizedLabel = label.toLowerCase();
        const normalizedKeyword = keyword.toLowerCase();
        const index = normalizedLabel.indexOf(normalizedKeyword);

        if (index === -1) {
            parent.textContent = label;
            return;
        }

        if (index > 0) {
            parent.appendChild(document.createTextNode(label.slice(0, index)));
        }

        const mark = document.createElement('span');
        mark.className = 'rounded bg-blue-100 px-0.5 font-bold text-blue-700';
        mark.textContent = label.slice(index, index + keyword.length);
        parent.appendChild(mark);

        if (index + keyword.length < label.length) {
            parent.appendChild(document.createTextNode(label.slice(index + keyword.length)));
        }
    }

    function selectAdminUser(label) {
        adminUserSearch.value = label;
        adminUserResults.classList.add('hidden');
        adminUserClear.classList.remove('hidden');
        adminUserClear.classList.add('flex');
    }

    function clearAdminUser() {
        adminUserSearch.value = '';
        adminUserResults.classList.add('hidden');
        adminUserClear.classList.add('hidden');
        adminUserClear.classList.remove('flex');
        adminUserSearch.focus();
    }

    function renderAdminUserResults() {
        const keyword = normalizeAdminUser(adminUserSearch.value);
        adminUserResults.innerHTML = '';
        adminUserClear.classList.toggle('hidden', adminUserSearch.value.length === 0);
        adminUserClear.classList.toggle('flex', adminUserSearch.value.length > 0);

        if (!keyword) {
            adminUserResults.classList.add('hidden');
            return;
        }

        const matches = currentAdminUserOptions()
            .filter((label) => matchesAdminUser(label, keyword))
            .slice(0, 10);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'User tidak ditemukan';
            adminUserResults.appendChild(empty);
            adminUserResults.classList.remove('hidden');
            return;
        }

        matches.forEach((label) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            appendAdminUserHighlight(button, label, keyword);
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminUser(label);
            });
            adminUserResults.appendChild(button);
        });

        adminUserResults.classList.remove('hidden');
    }

    adminUserSearch.addEventListener('input', renderAdminUserResults);
    adminUserSearch.addEventListener('focus', renderAdminUserResults);
    adminUserSearch.addEventListener('blur', () => {
        setTimeout(() => adminUserResults.classList.add('hidden'), 120);
    });
    adminUserClear.addEventListener('click', clearAdminUser);

    function matchesAdminUserKelas(nama, keyword) {
        const normalizedNama = normalizeAdminUser(nama);

        if (['x', 'xi', 'xii'].includes(keyword)) {
            return normalizedNama.startsWith(`${keyword} `);
        }

        return normalizedNama.includes(keyword);
    }

    function compareAdminUserKelas(a, b) {
        const parse = (value) => {
            const match = value.nama.match(/^(X|XI|XII)\s+(\d+)$/i);
            const tingkat = { x: 1, xi: 2, xii: 3 };

            return match ? [tingkat[match[1].toLowerCase()] || 99, Number(match[2])] : [99, value.nama];
        };
        const left = parse(a);
        const right = parse(b);

        return left[0] === right[0] ? left[1] - right[1] : left[0] - right[0];
    }

    function selectAdminUserKelas(kelas) {
        adminUserKelasSearch.value = kelas.nama;
        adminUserKelasId.value = kelas.id;
        adminUserKelasResults.classList.add('hidden');
        adminUserKelasClear.classList.remove('hidden');
        adminUserKelasClear.classList.add('flex');
    }

    function clearAdminUserKelas() {
        adminUserKelasSearch.value = '';
        adminUserKelasId.value = '';
        adminUserKelasResults.classList.add('hidden');
        adminUserKelasClear.classList.add('hidden');
        adminUserKelasClear.classList.remove('flex');
    }

    function renderAdminUserKelasResults() {
        const keyword = normalizeAdminUser(adminUserKelasSearch.value);
        adminUserKelasResults.innerHTML = '';
        adminUserKelasId.value = '';
        adminUserKelasClear.classList.toggle('hidden', adminUserKelasSearch.value.length === 0);
        adminUserKelasClear.classList.toggle('flex', adminUserKelasSearch.value.length > 0);

        if (!keyword) {
            adminUserKelasResults.classList.add('hidden');
            return;
        }

        const matches = adminUserKelasOptions
            .filter((kelas) => matchesAdminUserKelas(kelas.nama, keyword))
            .sort(compareAdminUserKelas)
            .slice(0, 10);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Kelas tidak ditemukan';
            adminUserKelasResults.appendChild(empty);
            adminUserKelasResults.classList.remove('hidden');
            return;
        }

        matches.forEach((kelas) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            button.textContent = kelas.nama;
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectAdminUserKelas(kelas);
            });
            adminUserKelasResults.appendChild(button);
        });

        adminUserKelasResults.classList.remove('hidden');
    }

    function syncAdminUserRole() {
        const isSiswa = adminUserRole.value === 'siswa';
        adminUserKelasFilter.classList.toggle('hidden', !isSiswa);

        if (!isSiswa) {
            clearAdminUserKelas();
        }

        adminUserSearch.value = '';
        adminUserResults.classList.add('hidden');
        adminUserClear.classList.add('hidden');
        adminUserClear.classList.remove('flex');
    }

    adminUserRole.addEventListener('change', syncAdminUserRole);
    adminUserKelasSearch.addEventListener('input', renderAdminUserKelasResults);
    adminUserKelasSearch.addEventListener('focus', renderAdminUserKelasResults);
    adminUserKelasSearch.addEventListener('blur', () => {
        setTimeout(() => adminUserKelasResults.classList.add('hidden'), 120);
    });
    adminUserKelasClear.addEventListener('click', () => {
        clearAdminUserKelas();
        adminUserKelasSearch.focus();
    });
    </script>
@endif
@endsection
