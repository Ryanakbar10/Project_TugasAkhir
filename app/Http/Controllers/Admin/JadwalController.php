<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['kelas_id', 'hari']);
        $hasFilter = filled($filters['kelas_id'] ?? null) || filled($filters['hari'] ?? null);
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $kelasOptions = Kelas::orderBy('nama')->pluck('nama', 'id');
        $rows = $hasFilter
            ? Jadwal::with(['kelas', 'guru', 'mataPelajaran'])
                ->when($filters['kelas_id'] ?? null, fn ($query, $kelasId) => $query->where('kelas_id', $kelasId))
                ->when($filters['hari'] ?? null, fn ($query, $hari) => $query->where('hari', $hari))
                ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                ->orderBy('jam_mulai')
                ->orderBy('kelas_id')
                ->paginate(10)
                ->withQueryString()
            : Jadwal::whereRaw('1 = 0')->paginate(10);

        return view('admin.crud.index', [
            'title' => 'Jadwal',
            'route' => 'admin.jadwals',
            'headers' => ['Kelas', 'Guru', 'Mapel', 'Hari', 'Jam'],
            'rows' => $rows,
            'columns' => ['kelas.nama', 'guru.nama', 'mataPelajaran.nama', 'hari', 'jam_range'],
            'filters' => $filters,
            'hasFilter' => $hasFilter,
            'hariList' => $hariList,
            'kelasOptions' => $kelasOptions,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', $this->formData(new Jadwal(), 'Tambah Jadwal'));
    }

    public function store(Request $request): RedirectResponse
    {
        Jadwal::create($this->validated($request));

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal): View
    {
        return view('admin.crud.form', $this->formData($jadwal, 'Edit Jadwal'));
    }

    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($this->validated($request));

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'guru_id' => ['required', 'exists:gurus,id'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajarans,id'],
            'hari' => ['required'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
        ]);
    }

    private function formData(Jadwal $jadwal, string $title): array
    {
        return [
            'title' => $title,
            'route' => 'admin.jadwals',
            'model' => $jadwal,
            'fields' => [
                ['name' => 'kelas_id', 'label' => 'Kelas', 'type' => 'select', 'options' => Kelas::pluck('nama', 'id')->all()],
                ['name' => 'guru_id', 'label' => 'Guru', 'type' => 'select', 'options' => Guru::pluck('nama', 'id')->all()],
                ['name' => 'mata_pelajaran_id', 'label' => 'Mata Pelajaran', 'type' => 'select', 'options' => MataPelajaran::pluck('nama', 'id')->all()],
                ['name' => 'hari', 'label' => 'Hari', 'type' => 'select', 'options' => array_combine(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'], ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])],
                ['name' => 'jam_mulai', 'label' => 'Jam Mulai', 'type' => 'time'],
                ['name' => 'jam_selesai', 'label' => 'Jam Selesai', 'type' => 'time'],
            ],
        ];
    }
}
