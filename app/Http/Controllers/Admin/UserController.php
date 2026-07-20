<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['nama', 'role', 'kelas_id']);
        $hasFilter = filled($filters['nama'] ?? null) || filled($filters['role'] ?? null) || filled($filters['kelas_id'] ?? null);
        $selectedRole = $filters['role'] ?? null;
        $naturalClassOrder = "FIELD(tingkat, 'X', 'XI', 'XII'), CAST(SUBSTRING_INDEX(nama, ' ', -1) AS UNSIGNED)";

        $query = User::with(['guru', 'siswa.kelas'])
            ->when($selectedRole, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['nama'] ?? null, function ($query, $nama) use ($selectedRole) {
                if ($selectedRole === 'guru') {
                    return $query->where(function ($query) use ($nama) {
                        $query->where('name', 'like', '%'.$nama.'%')
                            ->orWhereHas('guru', fn ($query) => $query->where('nama', 'like', '%'.$nama.'%'));
                    });
                }

                if ($selectedRole === 'siswa') {
                    return $query->where(function ($query) use ($nama) {
                        $query->where('name', 'like', '%'.$nama.'%')
                            ->orWhereHas('siswa', fn ($query) => $query->where('nama', 'like', '%'.$nama.'%'));
                    });
                }

                return $query->where(function ($query) use ($nama) {
                    $query->where('name', 'like', '%'.$nama.'%')
                        ->orWhereHas('guru', fn ($query) => $query->where('nama', 'like', '%'.$nama.'%'))
                        ->orWhereHas('siswa', fn ($query) => $query->where('nama', 'like', '%'.$nama.'%'));
                });
            })
            ->when(($filters['kelas_id'] ?? null) && $selectedRole === 'siswa', function ($query) use ($filters) {
                return $query->whereHas('siswa', fn ($query) => $query->where('kelas_id', $filters['kelas_id']));
            })
            ->orderBy('name')
            ->orderBy('email');

        $userSearchOptions = match ($selectedRole) {
            'guru' => User::where('role', 'guru')->orderBy('name')->pluck('name')->merge(Guru::orderBy('nama')->pluck('nama'))->unique()->values(),
            'siswa' => User::where('role', 'siswa')->orderBy('name')->pluck('name')->merge(Siswa::orderBy('nama')->pluck('nama'))->unique()->values(),
            default => User::whereIn('role', ['guru', 'siswa'])->orderBy('name')->pluck('name')
                ->merge(Guru::orderBy('nama')->pluck('nama'))
                ->merge(Siswa::orderBy('nama')->pluck('nama'))
                ->unique()
                ->values(),
        };

        $userSearchOptionsByRole = [
            'guru' => User::where('role', 'guru')->orderBy('name')->pluck('name')->merge(Guru::orderBy('nama')->pluck('nama'))->unique()->values(),
            'siswa' => User::where('role', 'siswa')->orderBy('name')->pluck('name')->merge(Siswa::orderBy('nama')->pluck('nama'))->unique()->values(),
        ];

        $kelasOptions = Kelas::query()
            ->orderByRaw($naturalClassOrder)
            ->orderBy('nama')
            ->pluck('nama', 'id');

        return view('admin.crud.index', [
            'title' => 'User',
            'route' => 'admin.users',
            'headers' => ['Nama', 'Email', 'Role', 'Aktif'],
            'rows' => $hasFilter ? $query->paginate(10)->withQueryString() : $query->whereRaw('1 = 0')->paginate(10),
            'columns' => ['name', 'email', 'role', 'is_active'],
            'filters' => $filters,
            'hasFilter' => $hasFilter,
            'userSearchOptions' => $userSearchOptions,
            'userSearchOptionsByRole' => $userSearchOptionsByRole,
            'kelasOptions' => $kelasOptions,
            'roleOptions' => ['guru' => 'Guru', 'siswa' => 'Siswa'],
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', $this->formData(new User(), 'Tambah User'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->fillGeneratedEmail($request);

        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.crud.form', $this->formData($user, 'Edit User'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->fillGeneratedEmail($request, $user);

        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user)],
            'password' => ['nullable', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'is_active' => ['nullable', 'boolean'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if(auth()->id() === $user->id, 422, 'Tidak bisa menghapus akun sendiri.');
        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }

    private function formData(User $user, string $title): array
    {
        $fields = [
            ['name' => 'name', 'label' => 'Nama', 'type' => 'text'],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'auto_email' => true, 'hint' => 'Email otomatis mengikuti nama dan tetap bisa diedit manual.'],
        ];

        if (! $user->exists) {
            $fields[] = ['name' => 'password', 'label' => 'Password', 'type' => 'password'];
        }

        $fields = array_merge($fields, [
            ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['admin' => 'Admin', 'guru' => 'Guru', 'siswa' => 'Siswa']],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
        ]);

        return [
            'title' => $title,
            'route' => 'admin.users',
            'model' => $user,
            'fields' => $fields,
        ];
    }

    private function fillGeneratedEmail(Request $request, ?User $ignore = null): void
    {
        if ($request->filled('email') || ! $request->filled('name')) {
            return;
        }

        $request->merge([
            'email' => $this->generateEmail($request->string('name')->toString(), $ignore),
        ]);
    }

    private function generateEmail(string $name, ?User $ignore = null): string
    {
        $domain = 'sman1mranggen.sch.id';
        $base = (string) Str::of($name)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '.')
            ->trim('.');

        if ($base === '') {
            $base = 'user';
        }

        $candidate = $base.'@'.$domain;
        $number = 2;

        while (User::where('email', $candidate)->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))->exists()) {
            $candidate = $base.'.'.$number.'@'.$domain;
            $number++;
        }

        return $candidate;
    }
}
