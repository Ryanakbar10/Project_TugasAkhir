@extends('layouts.app', ['title' => 'Jadwal Mengajar'])

@section('content')
<section class="role-panel">
    <div class="mb-5 flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <h2 class="role-panel-title">Jadwal Mengajar</h2>
            <p class="role-panel-subtitle">Pilih hari untuk melihat jadwal mengajar sesuai urutan jam pelajaran.</p>
        </div>

        <div class="flex gap-2 overflow-x-auto pb-1">
            @foreach($hariList as $hari)
                <a class="inline-flex min-h-10 shrink-0 items-center gap-2 rounded-xl border px-4 py-2 text-sm font-bold transition {{ $hariAktif === $hari ? 'border-blue-600 bg-blue-600 text-white shadow-sm shadow-blue-600/20' : 'border-slate-200 bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}" href="{{ route('guru.jadwal', ['hari' => $hari]) }}">
                    {{ $hari }}
                    <span class="rounded-full {{ $hariAktif === $hari ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }} px-2 py-0.5 text-xs">{{ $jumlahPerHari[$hari] ?? 0 }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="mb-4 rounded-2xl bg-slate-50 p-4">
        <p class="text-sm font-semibold text-slate-500">Hari aktif</p>
        <h3 class="mt-1 text-2xl font-bold text-slate-950">{{ $hariAktif }}</h3>
    </div>

    <table class="table">
        <tr>
            <th>Jam</th>
            <th>Kelas</th>
            <th>Mata Pelajaran</th>
        </tr>
        @forelse($jadwals as $jadwal)
            <tr>
                <td><span class="status-badge bg-blue-100 text-blue-700">{{ $jadwal->jam_range }}</span></td>
                <td class="font-semibold text-slate-900">{{ $jadwal->kelas->nama }}</td>
                <td>{{ $jadwal->mataPelajaran->nama }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="py-8 text-center text-slate-500">Belum ada jadwal pada hari {{ $hariAktif }}.</td>
            </tr>
        @endforelse
    </table>
</section>
@endsection
