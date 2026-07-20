<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Presensi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $siswa = auth()->user()->siswa;

        return view('siswa.dashboard', [
            'siswa' => $siswa,
            'jadwals' => $siswa ? Jadwal::with(['guru', 'mataPelajaran'])->where('kelas_id', $siswa->kelas_id)->get() : collect(),
            'riwayat' => $siswa ? Presensi::with('sesiPresensi.mataPelajaran')->where('siswa_id', $siswa->id)->latest()->limit(5)->get() : collect(),
        ]);
    }
}
