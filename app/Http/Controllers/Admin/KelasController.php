<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['nama']);
        $hasFilter = filled($filters['nama'] ?? null);
        $keyword = trim((string) ($filters['nama'] ?? ''));
        $normalizedKeyword = strtoupper(preg_replace('/\s+/', ' ', $keyword));
        $naturalClassOrder = "FIELD(tingkat, 'X', 'XI', 'XII'), CAST(SUBSTRING_INDEX(nama, ' ', -1) AS UNSIGNED)";
        $query = Kelas::query()
            ->when($hasFilter, function ($query) use ($keyword, $normalizedKeyword) {
                if (in_array($normalizedKeyword, ['X', 'XI', 'XII'], true)) {
                    return $query->where('nama', 'like', $normalizedKeyword.' %');
                }

                return $query->where('nama', 'like', '%'.$keyword.'%');
            })
            ->orderByRaw($naturalClassOrder)
            ->orderBy('nama');

        return view('admin.crud.index', [
            'title' => 'Kelas',
            'route' => 'admin.kelas',
            'headers' => ['Kelas', 'Tingkat', 'Wali Kelas'],
            'rows' => $hasFilter ? $query->paginate(10)->withQueryString() : $query->whereRaw('1 = 0')->paginate(10),
            'columns' => ['nama', 'tingkat', 'wali_kelas'],
            'filters' => $filters,
            'hasFilter' => $hasFilter,
            'kelasSearchOptions' => Kelas::orderByRaw($naturalClassOrder)->orderBy('nama')->pluck('nama')->values(),
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', $this->formData(new Kelas(), 'Tambah Kelas'));
    }

    public function store(Request $request): RedirectResponse
    {
        Kelas::create($request->validate([
            'nama' => ['required'],
            'tingkat' => ['required'],
            'wali_kelas' => ['nullable'],
        ]));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela): View
    {
        return view('admin.crud.form', $this->formData($kela, 'Edit Kelas'));
    }

    public function update(Request $request, Kelas $kela): RedirectResponse
    {
        $kela->update($request->validate([
            'nama' => ['required'],
            'tingkat' => ['required'],
            'wali_kelas' => ['nullable'],
        ]));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela): RedirectResponse
    {
        $kela->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    private function formData(Kelas $kelas, string $title): array
    {
        return [
            'title' => $title,
            'route' => 'admin.kelas',
            'model' => $kelas,
            'fields' => [
                ['name' => 'nama', 'label' => 'Kelas', 'type' => 'text'],
                ['name' => 'tingkat', 'label' => 'Tingkat', 'type' => 'text'],
                ['name' => 'wali_kelas', 'label' => 'Wali Kelas', 'type' => 'text'],
            ],
        ];
    }
}
