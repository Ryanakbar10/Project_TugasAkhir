<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PresensiController extends Controller
{
    public function jadwal(Request $request): View
    {
        $siswa = auth()->user()->siswa;
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $hariSekarang = now()->locale('id')->translatedFormat('l');
        $hariAktif = $request->query('hari', in_array($hariSekarang, $hariList, true) ? $hariSekarang : 'Senin');

        if (! in_array($hariAktif, $hariList, true)) {
            $hariAktif = 'Senin';
        }

        $jadwals = $siswa
            ? \App\Models\Jadwal::with(['guru', 'mataPelajaran'])
                ->where('kelas_id', $siswa->kelas_id)
                ->where('hari', $hariAktif)
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        $jumlahPerHari = $siswa
            ? \App\Models\Jadwal::query()
                ->selectRaw('hari, count(*) as total')
                ->where('kelas_id', $siswa->kelas_id)
                ->whereIn('hari', $hariList)
                ->groupBy('hari')
                ->pluck('total', 'hari')
            : collect();

        return view('siswa.jadwal', compact('jadwals', 'hariList', 'hariAktif', 'jumlahPerHari'));
    }

    public function scanForm(): View
    {
        return view('siswa.scan');
    }

    public function scan(Request $request, string $token): RedirectResponse
    {
        return $this->storeByToken($request, $token);
    }

    public function scanManual(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_accuracy' => ['nullable', 'numeric', 'min:0'],
        ]);

        return $this->storeByToken($request, $data['token']);
    }

    public function riwayat(Request $request): View
    {
        $siswa = auth()->user()->siswa;
        $sessions = $siswa
            ? SesiPresensi::with(['mataPelajaran', 'guru', 'presensis' => fn ($query) => $query->where('siswa_id', $siswa->id)])
                ->where('kelas_id', $siswa->kelas_id)
                ->orderBy('mata_pelajaran_id')
                ->orderByDesc('tanggal')
                ->orderByDesc('jam_mulai')
                ->get()
            : collect();

        $jadwalMap = $siswa
            ? Jadwal::with(['mataPelajaran', 'guru'])
                ->where('kelas_id', $siswa->kelas_id)
                ->get()
                ->groupBy('mata_pelajaran_id')
            : collect();

        $mapelGroups = $siswa
            ? $jadwalMap->map(fn ($items, $mapelId) => $items)->union($sessions->groupBy('mata_pelajaran_id'))
            : collect();

        $riwayatMapel = $mapelGroups
            ->map(function ($items, $mapelId) use ($jadwalMap, $sessions) {
                $items = $sessions->where('mata_pelajaran_id', $mapelId);
                $total = $items->count();
                $hadir = 0;
                $izin = 0;
                $sakit = 0;
                $alpha = 0;
                $belumPresensi = 0;

                $details = $items->map(function ($sesi) use (&$hadir, &$izin, &$sakit, &$alpha, &$belumPresensi) {
                    $presensi = $sesi->presensis->first();
                    $status = $presensi?->status ?? 'alpha';

                    match ($status) {
                        'hadir' => $hadir++,
                        'izin' => $izin++,
                        'sakit' => $sakit++,
                        'alpha' => $alpha++,
                        default => $belumPresensi++,
                    };

                    return [
                        'tanggal' => $sesi->tanggal,
                        'hari' => $sesi->tanggal->locale('id')->translatedFormat('l'),
                        'jam' => substr($sesi->jam_mulai, 0, 5).' - '.substr($sesi->jam_selesai, 0, 5),
                        'guru' => $sesi->guru->nama ?? '-',
                        'status' => $status,
                        'waktu' => optional($presensi?->waktu_presensi)->format('H:i:s'),
                    ];
                });

                $jadwal = ($jadwalMap[$mapelId] ?? collect())->first();

                return [
                    'id' => $mapelId,
                    'mapel' => $jadwal?->mataPelajaran?->nama ?? $items->first()?->mataPelajaran?->nama ?? '-',
                    'jadwal' => $jadwal
                        ? $jadwal->hari.', '.$jadwal->jam_range
                        : 'Jadwal belum tersedia',
                    'total' => $total,
                    'hadir' => $hadir,
                    'izin' => $izin,
                    'sakit' => $sakit,
                    'alpha' => $alpha,
                    'persentase' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0,
                    'details' => $details,
                ];
            })
            ->sortBy('mapel')
            ->values();

        return view('siswa.riwayat', compact('riwayatMapel'));
    }

    public function riwayatDetail(Request $request, MataPelajaran $mataPelajaran): View
    {
        $siswa = auth()->user()->siswa;
        abort_if(! $siswa, 403);

        $sessions = SesiPresensi::with(['guru', 'presensis' => fn ($query) => $query->where('siswa_id', $siswa->id)])
            ->where('kelas_id', $siswa->kelas_id)
            ->where('mata_pelajaran_id', $mataPelajaran->id)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $jadwal = Jadwal::with('guru')
            ->where('kelas_id', $siswa->kelas_id)
            ->where('mata_pelajaran_id', $mataPelajaran->id)
            ->first();

        $hadir = 0;
        $details = $sessions->values()->map(function ($sesi, $index) use (&$hadir) {
            $presensi = $sesi->presensis->first();
            $status = $presensi?->status ?? 'alpha';

            if ($status === 'hadir') {
                $hadir++;
            }

            return [
                'pertemuan' => $index + 1,
                'tanggal' => $sesi->tanggal,
                'jam' => substr($sesi->jam_mulai, 0, 5).' - '.substr($sesi->jam_selesai, 0, 5),
                'status' => $status,
                'waktu' => optional($presensi?->waktu_presensi)->format('H:i:s'),
            ];
        });

        $total = $sessions->count();
        $persentase = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;
        $jadwalText = $jadwal
            ? $jadwal->jam_range
            : 'Jadwal belum tersedia';

        return view('siswa.riwayat-detail', compact('mataPelajaran', 'details', 'hadir', 'total', 'persentase', 'jadwalText'));
    }

    public function editProfil(): View
    {
        return view('siswa.profil', ['siswa' => auth()->user()->siswa]);
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $siswa = auth()->user()->siswa;
        $user = auth()->user();
        abort_if(! $siswa, 403);

        $data = $request->validate([
            'no_hp' => ['nullable'],
            'alamat' => ['nullable'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $siswa->update([
            'no_hp' => $data['no_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $user->update([
                'profile_photo' => $request->file('profile_photo')->store('profile-photos', 'public'),
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    private function storeByToken(Request $request, string $token): RedirectResponse
    {
        $siswa = auth()->user()->siswa;
        abort_if(! $siswa, 403);

        $location = $this->validatedLocation($request);
        if (! $location) {
            return redirect()
                ->route('siswa.scan')
                ->withErrors(['lokasi' => 'Lokasi belum terdeteksi. Aktifkan GPS/lokasi browser lalu coba presensi lagi.']);
        }

        $distance = $this->distanceInMeters(
            $location['latitude'],
            $location['longitude'],
            (float) config('presensi.school_latitude'),
            (float) config('presensi.school_longitude'),
        );
        $allowedRadius = (int) config('presensi.allowed_radius_meters', 15);

        if ($distance > $allowedRadius) {
            return redirect()
                ->route('siswa.scan')
                ->withErrors(['lokasi' => 'Anda sedang di luar lingkup sekolah.']);
        }

        $sesi = SesiPresensi::where('token', trim($token))->firstOrFail();
        $selesai = Carbon::parse($sesi->tanggal->format('Y-m-d').' '.$sesi->jam_selesai);

        if (! $sesi->is_active || now()->greaterThan($selesai)) {
            return redirect()->route('siswa.scan')->withErrors(['token' => 'Waktu sesi sudah ditutup. Presensi tidak dapat dilakukan.']);
        }

        if ($sesi->kelas_id !== $siswa->kelas_id) {
            return redirect()->route('siswa.scan')->withErrors(['token' => 'Sesi ini bukan untuk kelas Anda.']);
        }

        $created = Presensi::firstOrCreate(
            ['sesi_presensi_id' => $sesi->id, 'siswa_id' => $siswa->id],
            [
                'status' => 'hadir',
                'waktu_presensi' => now(),
                'latitude' => $location['latitude'],
                'longitude' => $location['longitude'],
                'jarak_meter' => (int) round($distance),
            ]
        );

        if (! $created->wasRecentlyCreated) {
            return redirect()->route('siswa.riwayat')->with('success', 'Anda sudah presensi pada sesi ini.');
        }
        ActivityLog::record(
            'Presensi',
            'Scan QR',
            'Siswa melakukan presensi '.$sesi->mataPelajaran->nama.' pada kelas '.$sesi->kelas->nama.'.',
            $request
        );

        return redirect()->route('siswa.riwayat')->with('success', 'Presensi berhasil disimpan.');
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    private function validatedLocation(Request $request): ?array
    {
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        if ($latitude === null || $longitude === null || $latitude === '' || $longitude === '') {
            return null;
        }

        if (! is_numeric($latitude) || ! is_numeric($longitude)) {
            return null;
        }

        return [
            'latitude' => (float) $latitude,
            'longitude' => (float) $longitude,
        ];
    }

    private function distanceInMeters(float $fromLatitude, float $fromLongitude, float $toLatitude, float $toLongitude): float
    {
        $earthRadius = 6371000;
        $latFrom = deg2rad($fromLatitude);
        $latTo = deg2rad($toLatitude);
        $latDelta = deg2rad($toLatitude - $fromLatitude);
        $lonDelta = deg2rad($toLongitude - $fromLongitude);

        $angle = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lonDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($angle), sqrt(1 - $angle));
    }
}
