<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['nama', 'mata_pelajaran_id']);
        $hasFilter = filled($filters['nama'] ?? null) || filled($filters['mata_pelajaran_id'] ?? null);
        $query = Guru::with(['user', 'jadwals.mataPelajaran'])
            ->when(filled($filters['nama'] ?? null), fn ($query) => $query->where('nama', 'like', '%'.$filters['nama'].'%'))
            ->when(filled($filters['mata_pelajaran_id'] ?? null), function ($query) use ($filters): void {
                $query->whereHas('jadwals', fn ($query) => $query->where('mata_pelajaran_id', $filters['mata_pelajaran_id']));
            })
            ->orderBy('nama');

        return view('admin.crud.index', [
            'title' => 'Guru',
            'route' => 'admin.gurus',
            'headers' => ['NIP', 'Nama', 'Mapel', 'User', 'No HP'],
            'rows' => $hasFilter ? $query->paginate(10)->withQueryString() : $query->whereRaw('1 = 0')->paginate(10),
            'columns' => ['nip', 'nama', 'mapel_list', 'user.name', 'no_hp'],
            'filters' => $filters,
            'hasFilter' => $hasFilter,
            'guruSearchOptions' => Guru::orderBy('nama')->pluck('nama')->values(),
            'mapelOptions' => MataPelajaran::orderBy('nama')->pluck('nama', 'id'),
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', $this->formData(new Guru(), 'Tambah Guru'));
    }

    public function store(Request $request): RedirectResponse
    {
        Guru::create($this->validated($request));

        return redirect()->route('admin.gurus.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru): View
    {
        return view('admin.crud.form', $this->formData($guru, 'Edit Guru'));
    }

    public function update(Request $request, Guru $guru): RedirectResponse
    {
        $guru->update($this->validated($request, $guru));

        return redirect()->route('admin.gurus.index')->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        $guru->delete();

        return back()->with('success', 'Guru berhasil dihapus.');
    }

    private function validated(Request $request, ?Guru $guru = null): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nip' => ['required', Rule::unique('gurus')->ignore($guru)],
            'nama' => ['required'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable'],
            'no_hp' => ['nullable'],
            'alamat' => ['nullable'],
        ]);
    }

    private function formData(Guru $guru, string $title): array
    {
        return [
            'title' => $title,
            'route' => 'admin.gurus',
            'model' => $guru,
            'fields' => [
                ['name' => 'user_id', 'label' => 'Akun User', 'type' => 'select', 'options' => User::where('role', 'guru')->pluck('name', 'id')->prepend('-', '')->all()],
                ['name' => 'nip', 'label' => 'NIP', 'type' => 'text'],
                ['name' => 'nama', 'label' => 'Nama', 'type' => 'text'],
                ['name' => 'tanggal_lahir', 'label' => 'Tanggal Lahir', 'type' => 'date', 'hint' => 'Dipakai untuk validasi registrasi akun guru.'],
                ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['' => '-', 'Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']],
                ['name' => 'no_hp', 'label' => 'No HP', 'type' => 'text'],
                ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea'],
            ],
        ];
    }
}
