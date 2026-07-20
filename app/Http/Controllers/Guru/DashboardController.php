<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $guru = auth()->user()->guru;

        return view('guru.dashboard', [
            'guru' => $guru,
            'jadwals' => $guru ? Jadwal::with(['kelas', 'mataPelajaran'])->where('guru_id', $guru->id)->get() : collect(),
            'sesiAktif' => $guru ? SesiPresensi::with(['kelas', 'mataPelajaran'])->where('guru_id', $guru->id)->where('is_active', true)->latest()->get() : collect(),
            'presensiHariIni' => $guru ? Presensi::whereHas('sesiPresensi', fn ($q) => $q->where('guru_id', $guru->id)->whereDate('tanggal', today()))->count() : 0,
        ]);
    }
}
