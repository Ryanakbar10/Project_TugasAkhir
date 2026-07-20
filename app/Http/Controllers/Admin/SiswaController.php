<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\SesiPresensi;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['kelas_id']);
        $hasFilter = filled($filters['kelas_id'] ?? null);
        $naturalClassOrder = "FIELD(kelas.tingkat, 'X', 'XI', 'XII'), CAST(SUBSTRING_INDEX(kelas.nama, ' ', -1) AS UNSIGNED)";
        $kelasOptions = Kelas::query()
            ->orderByRaw("FIELD(tingkat, 'X', 'XI', 'XII'), CAST(SUBSTRING_INDEX(nama, ' ', -1) AS UNSIGNED)")
            ->orderBy('nama')
            ->pluck('nama', 'id');

        $query = Siswa::with(['kelas', 'user'])
            ->select('siswas.*')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->when($hasFilter, fn ($query) => $query->where('siswas.kelas_id', $filters['kelas_id']))
            ->orderByRaw($naturalClassOrder)
            ->orderBy('siswas.nama');

        return view('admin.crud.index', [
            'title' => 'Siswa',
            'route' => 'admin.siswas',
            'headers' => ['NIS', 'Nama', 'Kelas', 'Tanggal Lahir', 'User'],
            'rows' => $hasFilter ? $query->paginate(10)->withQueryString() : $query->whereRaw('1 = 0')->paginate(10),
            'columns' => ['nis', 'nama', 'kelas.nama', 'tanggal_lahir_text', 'user.name'],
            'filters' => $filters,
            'hasFilter' => $hasFilter,
            'kelasOptions' => $kelasOptions,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', $this->formData(new Siswa(), 'Tambah Siswa'));
    }

    public function store(Request $request): RedirectResponse
    {
        Siswa::create($this->validated($request));

        return redirect()->route('admin.siswas.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa): View
    {
        return view('admin.crud.form', $this->formData($siswa, 'Edit Siswa'));
    }

    public function rekap(Siswa $siswa): View
    {
        $siswa->load(['kelas', 'user']);

        $sessions = SesiPresensi::with([
            'mataPelajaran',
            'guru',
            'presensis' => fn ($query) => $query->where('siswa_id', $siswa->id),
        ])
            ->where('kelas_id', $siswa->kelas_id)
            ->orderBy('mata_pelajaran_id')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $ringkasan = [
            'total' => $sessions->count(),
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpha' => 0,
        ];

        $rekapMapel = $sessions
            ->groupBy('mata_pelajaran_id')
            ->map(function ($items) use (&$ringkasan) {
                $total = $items->count();
                $hadir = 0;
                $izin = 0;
                $sakit = 0;
                $alpha = 0;

                foreach ($items as $sesi) {
                    $status = $sesi->presensis->first()?->status ?? 'alpha';

                    match ($status) {
                        'hadir' => $hadir++,
                        'izin' => $izin++,
                        'sakit' => $sakit++,
                        default => $alpha++,
                    };
                }

                $ringkasan['hadir'] += $hadir;
                $ringkasan['izin'] += $izin;
                $ringkasan['sakit'] += $sakit;
                $ringkasan['alpha'] += $alpha;

                $first = $items->first();

                return [
                    'mapel' => $first?->mataPelajaran?->nama ?? '-',
                    'guru' => $first?->guru?->nama ?? '-',
                    'total' => $total,
                    'hadir' => $hadir,
                    'izin' => $izin,
                    'sakit' => $sakit,
                    'alpha' => $alpha,
                    'persentase' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0,
                ];
            })
            ->sortBy('mapel')
            ->values();

        $ringkasan['persentase'] = $ringkasan['total'] > 0
            ? round(($ringkasan['hadir'] / $ringkasan['total']) * 100, 1)
            : 0;

        return view('admin.siswas.rekap', compact('siswa', 'ringkasan', 'rekapMapel'));
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($this->validated($request, $siswa));

        return redirect()->route('admin.siswas.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return back()->with('success', 'Siswa berhasil dihapus.');
    }

    private function validated(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'nis' => ['required', Rule::unique('siswas')->ignore($siswa)],
            'nisn' => ['nullable', Rule::unique('siswas')->ignore($siswa)],
            'nama' => ['required'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable'],
            'no_hp' => ['nullable'],
            'alamat' => ['nullable'],
        ]);
    }

    private function formData(Siswa $siswa, string $title): array
    {
        return [
            'title' => $title,
            'route' => 'admin.siswas',
            'model' => $siswa,
            'fields' => [
                ['name' => 'akun_user_info', 'label' => 'Akun User', 'type' => 'readonly', 'value' => $siswa->user ? $siswa->user->name.' - '.$siswa->user->email : 'Belum registrasi', 'hint' => 'Akun dibuat otomatis saat siswa melakukan registrasi.'],
                ['name' => 'kelas_id', 'label' => 'Kelas', 'type' => 'select', 'searchable' => true, 'placeholder' => 'Cari kelas, contoh: X 1', 'options' => Kelas::orderByRaw("FIELD(tingkat, 'X', 'XI', 'XII'), CAST(SUBSTRING_INDEX(nama, ' ', -1) AS UNSIGNED)")->orderBy('nama')->pluck('nama', 'id')->all()],
                ['name' => 'nis', 'label' => 'NIS', 'type' => 'text'],
                ['name' => 'nisn', 'label' => 'NISN', 'type' => 'text'],
                ['name' => 'nama', 'label' => 'Nama', 'type' => 'text'],
                ['name' => 'tanggal_lahir', 'label' => 'Tanggal Lahir', 'type' => 'date', 'hint' => 'Dipakai untuk validasi registrasi akun siswa.'],
                ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['' => '-', 'Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']],
                ['name' => 'no_hp', 'label' => 'No HP', 'type' => 'text'],
                ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea'],
            ],
        ];
    }
}
