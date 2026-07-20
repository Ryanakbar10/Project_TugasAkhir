<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MataPelajaranController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['nama']);
        $hasFilter = filled($filters['nama'] ?? null);
        $query = MataPelajaran::query()
            ->when($hasFilter, fn ($query) => $query->where('nama', 'like', '%'.$filters['nama'].'%'))
            ->orderBy('nama');

        return view('admin.crud.index', [
            'title' => 'Mata Pelajaran',
            'route' => 'admin.mata-pelajarans',
            'headers' => ['Kode', 'Nama'],
            'rows' => $hasFilter ? $query->paginate(10)->withQueryString() : $query->whereRaw('1 = 0')->paginate(10),
            'columns' => ['kode', 'nama'],
            'filters' => $filters,
            'hasFilter' => $hasFilter,
            'mataPelajaranOptions' => MataPelajaran::orderBy('nama')->pluck('nama')->values(),
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', $this->formData(new MataPelajaran(), 'Tambah Mata Pelajaran'));
    }

    public function store(Request $request): RedirectResponse
    {
        MataPelajaran::create($request->validate([
            'kode' => ['required', 'unique:mata_pelajarans,kode'],
            'nama' => ['required'],
        ]));

        return redirect()->route('admin.mata-pelajarans.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mataPelajaran): View
    {
        return view('admin.crud.form', $this->formData($mataPelajaran, 'Edit Mata Pelajaran'));
    }

    public function update(Request $request, MataPelajaran $mataPelajaran): RedirectResponse
    {
        $mataPelajaran->update($request->validate([
            'kode' => ['required', Rule::unique('mata_pelajarans')->ignore($mataPelajaran)],
            'nama' => ['required'],
        ]));

        return redirect()->route('admin.mata-pelajarans.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran): RedirectResponse
    {
        $mataPelajaran->delete();

        return back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    private function formData(MataPelajaran $mapel, string $title): array
    {
        return [
            'title' => $title,
            'route' => 'admin.mata-pelajarans',
            'model' => $mapel,
            'fields' => [
                ['name' => 'kode', 'label' => 'Kode', 'type' => 'text'],
                ['name' => 'nama', 'label' => 'Nama', 'type' => 'text'],
            ],
        ];
    }
}
