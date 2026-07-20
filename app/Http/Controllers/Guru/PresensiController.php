<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Jadwal;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PresensiController extends Controller
{
    public function siswa(Request $request): View
    {
        $guru = auth()->user()->guru;
        $kelasOptions = $guru
            ? $guru->jadwals()->with('kelas')->get()->pluck('kelas.nama', 'kelas.id')->filter()->unique()
            : collect();
        $filters = $request->only(['kelas_id']);
        $kelasIds = $kelasOptions->keys();
        $siswas = $guru
            ? Siswa::with('kelas')
                ->whereIn('kelas_id', $kelasIds)
                ->when($filters['kelas_id'] ?? null, fn ($query, $kelasId) => $query->where('kelas_id', $kelasId))
                ->orderBy('kelas_id')
                ->orderBy('nama')
                ->paginate(15)
                ->withQueryString()
            : collect();

        return view('guru.siswa', compact('siswas', 'kelasOptions', 'filters'));
    }

    public function jadwal(Request $request): View
    {
        $guru = auth()->user()->guru;
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $hariSekarang = now()->locale('id')->translatedFormat('l');
        $hariAktif = $request->query('hari', in_array($hariSekarang, $hariList, true) ? $hariSekarang : 'Senin');

        if (! in_array($hariAktif, $hariList, true)) {
            $hariAktif = 'Senin';
        }

        $jadwals = $guru
            ? $guru->jadwals()
                ->with(['kelas', 'mataPelajaran'])
                ->where('hari', $hariAktif)
                ->orderBy('jam_mulai')
                ->orderBy('kelas_id')
                ->get()
            : collect();

        $jumlahPerHari = $guru
            ? $guru->jadwals()
                ->selectRaw('hari, count(*) as total')
                ->whereIn('hari', $hariList)
                ->groupBy('hari')
                ->pluck('total', 'hari')
            : collect();

        return view('guru.jadwal', compact('jadwals', 'hariList', 'hariAktif', 'jumlahPerHari'));
    }

    public function sesi(Request $request): View
    {
        $guru = auth()->user()->guru;
        if ($guru) {
            $this->closeExpiredSessions($guru->id);
        }

        $jadwals = $guru ? Jadwal::with(['kelas', 'mataPelajaran'])->where('guru_id', $guru->id)->get() : collect();
        $kelasOptions = $jadwals->pluck('kelas.nama', 'kelas.id')->filter()->unique();
        $filters = $request->only(['kelas_id', 'tanggal', 'status']);
        $sesis = $guru
            ? SesiPresensi::with(['kelas', 'mataPelajaran'])
                ->where('guru_id', $guru->id)
                ->when($filters['kelas_id'] ?? null, fn ($query, $kelasId) => $query->where('kelas_id', $kelasId))
                ->when($filters['tanggal'] ?? null, fn ($query, $tanggal) => $query->whereDate('tanggal', $tanggal))
                ->when(($filters['status'] ?? null) === 'open', fn ($query) => $query->where('is_active', true))
                ->when(($filters['status'] ?? null) === 'closed', fn ($query) => $query->where('is_active', false))
                ->latest()
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('guru.sesi', compact('jadwals', 'kelasOptions', 'filters', 'sesis'));
    }

    public function bukaSesi(Request $request): RedirectResponse
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru, 403);

        $data = $request->validate([
            'jadwal_id' => ['required', 'exists:jadwals,id'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
        ]);

        $jadwal = Jadwal::where('guru_id', $guru->id)->findOrFail($data['jadwal_id']);
        $sesi = SesiPresensi::create([
            'jadwal_id' => $jadwal->id,
            'guru_id' => $guru->id,
            'kelas_id' => $jadwal->kelas_id,
            'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'token' => Str::upper(Str::random(10)),
            'is_active' => true,
        ]);
        ActivityLog::record(
            'Buka Sesi',
            'Sesi Presensi',
            'Guru membuka sesi '.$jadwal->kelas->nama.' - '.$jadwal->mataPelajaran->nama.' tanggal '.Carbon::parse($data['tanggal'])->format('d/m/Y').'.',
            $request
        );

        return redirect()->route('guru.sesi.show', $sesi)->with('success', 'Sesi presensi berhasil dibuka.');
    }

    public function show(SesiPresensi $sesiPresensi): View|RedirectResponse
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru || $sesiPresensi->guru_id !== $guru->id, 403);

        if ($this->isExpired($sesiPresensi)) {
            $sesiPresensi->update(['is_active' => false]);
        }

        if (! $sesiPresensi->fresh()->is_active) {
            return redirect()
                ->route('guru.sesi')
                ->withErrors('QR Code tidak bisa diakses karena sesi presensi sudah ditutup.');
        }

        $sesiPresensi->load(['kelas.siswas', 'mataPelajaran', 'presensis.siswa']);
        $qr = (new \chillerlan\QRCode\QRCode())->render($sesiPresensi->token);

        return view('guru.sesi-show', ['sesi' => $sesiPresensi, 'qr' => $qr]);
    }

    public function tutup(SesiPresensi $sesiPresensi): RedirectResponse
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru || $sesiPresensi->guru_id !== $guru->id, 403);
        $sesiPresensi->update(['is_active' => false]);
        ActivityLog::record(
            'Tutup Sesi',
            'Sesi Presensi',
            'Guru menutup sesi '.$sesiPresensi->kelas->nama.' - '.$sesiPresensi->mataPelajaran->nama.' tanggal '.$sesiPresensi->tanggal->format('d/m/Y').'.',
            request()
        );

        return back()->with('success', 'Sesi presensi ditutup.');
    }

    public function destroy(SesiPresensi $sesiPresensi): RedirectResponse
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru || $sesiPresensi->guru_id !== $guru->id, 403);
        ActivityLog::record(
            'Hapus Sesi',
            'Sesi Presensi',
            'Guru menghapus sesi '.$sesiPresensi->kelas->nama.' - '.$sesiPresensi->mataPelajaran->nama.' tanggal '.$sesiPresensi->tanggal->format('d/m/Y').'.',
            request()
        );

        $sesiPresensi->delete();

        return redirect()->route('guru.sesi')->with('success', 'Sesi presensi berhasil dihapus.');
    }

    public function presensi(Request $request): View
    {
        $guru = auth()->user()->guru;
        $kelasOptions = $guru
            ? $guru->jadwals()->with('kelas')->get()->pluck('kelas.nama', 'kelas.id')->filter()->unique()
            : collect();
        $filters = $request->only(['kelas_id', 'tanggal', 'status']);
        $presensis = Presensi::with(['siswa.kelas', 'sesiPresensi.mataPelajaran'])
            ->whereHas('sesiPresensi', fn ($query) => $query->where('guru_id', optional($guru)->id))
            ->when($filters['kelas_id'] ?? null, fn ($query, $kelasId) => $query->whereHas('siswa', fn ($query) => $query->where('kelas_id', $kelasId)))
            ->when($filters['tanggal'] ?? null, fn ($query, $tanggal) => $query->whereHas('sesiPresensi', fn ($query) => $query->whereDate('tanggal', $tanggal)))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('guru.presensi', compact('presensis', 'kelasOptions', 'filters'));
    }

    private function closeExpiredSessions(int $guruId): void
    {
        SesiPresensi::where('guru_id', $guruId)
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereDate('tanggal', '<', today())
                    ->orWhere(function ($query): void {
                        $query->whereDate('tanggal', today())
                            ->whereTime('jam_selesai', '<=', now()->format('H:i:s'));
                    });
            })
            ->update(['is_active' => false]);
    }

    private function isExpired(SesiPresensi $sesiPresensi): bool
    {
        $selesai = Carbon::parse($sesiPresensi->tanggal->format('Y-m-d').' '.$sesiPresensi->jam_selesai);

        return now()->greaterThanOrEqualTo($selesai);
    }
}
