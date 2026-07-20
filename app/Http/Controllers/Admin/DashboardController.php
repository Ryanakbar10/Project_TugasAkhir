<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();
        $stats = [
            'siswa' => Siswa::count(),
            'guru' => Guru::count(),
            'kelas' => Kelas::count(),
            'hadir' => Presensi::whereDate('waktu_presensi', $today)->where('status', 'hadir')->count(),
            'izin' => Presensi::whereDate('created_at', $today)->where('status', 'izin')->count(),
            'sakit' => Presensi::whereDate('created_at', $today)->where('status', 'sakit')->count(),
            'alpha' => Presensi::whereDate('created_at', $today)->where('status', 'alpha')->count(),
        ];

        $labels = [];
        $values = [];
        foreach (CarbonPeriod::create(now()->subDays(6), now()) as $date) {
            $labels[] = $date->format('d/m');
            $values[] = Presensi::whereDate('waktu_presensi', $date)->where('status', 'hadir')->count();
        }

        $belumHadir = Siswa::with('kelas')
            ->whereDoesntHave('presensis', fn ($query) => $query->whereDate('waktu_presensi', Carbon::today()))
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'labels', 'values', 'belumHadir'));
    }
}
