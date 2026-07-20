@extends('layouts.app', ['title' => 'Log Aktivitas'])

@section('content')
<section class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-950/5">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Audit Sistem</p>
        <h2 class="mt-2 text-2xl font-bold text-slate-950">Log Aktivitas</h2>
        <p class="mt-1 text-sm leading-relaxed text-slate-500">Pantau aktivitas penting pengguna pada sistem presensi.</p>
    </div>
</section>

<section class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-950/5">
    <form class="grid gap-3 lg:grid-cols-[1fr_1fr_1fr_auto_auto]" method="get" action="{{ route('admin.activity-logs.index') }}">
        <select class="min-h-11" name="role">
            <option value="">Semua role</option>
            <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
            <option value="guru" @selected(($filters['role'] ?? '') === 'guru')>Guru</option>
            <option value="siswa" @selected(($filters['role'] ?? '') === 'siswa')>Siswa</option>
        </select>

        <select class="min-h-11" name="modul">
            <option value="">Semua modul</option>
            @foreach($modulOptions as $modul)
                <option value="{{ $modul }}" @selected(($filters['modul'] ?? '') === $modul)>{{ $modul }}</option>
            @endforeach
        </select>

        <input class="input min-h-11" type="date" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}">

        <button class="btn light min-h-11 border border-blue-200 bg-white text-blue-700 hover:bg-blue-50" type="submit">Filter</button>
        <a class="btn light min-h-11 bg-slate-100 text-slate-700 hover:bg-slate-200" href="{{ route('admin.activity-logs.index') }}">Reset</a>
    </form>
</section>

<section class="admin-card">
    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="admin-section-title">Daftar Aktivitas</h2>
            <p class="admin-section-subtitle">Data ditampilkan berdasarkan aktivitas terbaru.</p>
        </div>
        <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $logs->total() }} data</span>
    </div>

    <table class="table">
        <tr>
            <th>Waktu</th>
            <th>User</th>
            <th>Role</th>
            <th>Modul</th>
            <th>Aksi</th>
            <th>Deskripsi</th>
            <th>IP</th>
        </tr>

        @forelse($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                <td>{{ $log->user->name ?? '-' }}</td>
                <td>{{ $log->role ? ucfirst($log->role) : '-' }}</td>
                <td>{{ $log->modul ?? '-' }}</td>
                <td><span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $log->aksi }}</span></td>
                <td>{{ $log->deskripsi ?? '-' }}</td>
                <td>{{ $log->ip_address ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="py-8 text-center text-slate-500">Belum ada log aktivitas.</td>
            </tr>
        @endforelse
    </table>

    <div class="mt-5">{{ $logs->links() }}</div>
</section>
@endsection
