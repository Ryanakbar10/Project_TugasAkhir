<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\ActivityLog;
use App\Models\MataPelajaran;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $this->syncAlphaPresensi();

        return view('laporan.index', [
            'kelas' => Kelas::query()
                ->orderByRaw("FIELD(tingkat, 'X', 'XI', 'XII'), CAST(SUBSTRING_INDEX(nama, ' ', -1) AS UNSIGNED)")
                ->orderBy('nama')
                ->pluck('nama', 'id'),
            'mataPelajarans' => MataPelajaran::query()
                ->orderBy('nama')
                ->pluck('nama', 'id'),
            'presensis' => $this->query($request)->paginate(20)->withQueryString(),
            'filters' => $request->all(),
        ]);
    }

    public function updateStatus(Request $request, Presensi $presensi): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:hadir,izin,sakit,alpha'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $presensi->update([
            'status' => $data['status'],
            'waktu_presensi' => $data['status'] === 'hadir'
                ? ($presensi->waktu_presensi ?? now())
                : null,
            'latitude' => $data['status'] === 'hadir' ? $presensi->latitude : null,
            'longitude' => $data['status'] === 'hadir' ? $presensi->longitude : null,
            'jarak_meter' => $data['status'] === 'hadir' ? $presensi->jarak_meter : null,
            'keterangan' => $data['keterangan'] ?? null,
        ]);
        ActivityLog::record(
            'Ubah Status',
            'Laporan Presensi',
            'Admin mengubah status presensi '.$presensi->siswa->nama.' menjadi '.ucfirst($data['status']).'.',
            $request
        );

        return back()->with('success', 'Status presensi berhasil diperbarui.');
    }

    public function excel(Request $request): Response
    {
        $this->syncAlphaPresensi();

        $rows = $this->query($request)->get();
        $content = view('laporan.excel', [
            'presensis' => $rows,
            'filters' => $this->readableFilters($request),
            'generatedAt' => now(),
        ])->render();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-presensi.xls"',
        ]);
    }

    public function pdf(Request $request): Response
    {
        $this->syncAlphaPresensi();

        $html = view('laporan.pdf', [
            'presensis' => $this->query($request)->get(),
            'filters' => $this->readableFilters($request),
            'generatedAt' => now(),
        ])->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-presensi.pdf"',
        ]);
    }

    private function query(Request $request)
    {
        $query = Presensi::with(['siswa.kelas', 'sesiPresensi.mataPelajaran'])
            ->join('sesi_presensis', 'presensis.sesi_presensi_id', '=', 'sesi_presensis.id')
            ->join('siswas', 'presensis.siswa_id', '=', 'siswas.id')
            ->when($request->kelas_id, fn ($q, $kelas) => $q->where('siswas.kelas_id', $kelas))
            ->when($request->tanggal, fn ($q, $tanggal) => $q->whereDate('sesi_presensis.tanggal', $tanggal))
            ->when($request->mata_pelajaran_id, fn ($q, $mapel) => $q->where('sesi_presensis.mata_pelajaran_id', $mapel))
            ->when($request->semester, function ($q, $semester) {
                $months = $semester === 'ganjil' ? [7, 8, 9, 10, 11, 12] : [1, 2, 3, 4, 5, 6];
                $q->whereIn(DB::raw('MONTH(sesi_presensis.tanggal)'), $months);
            });

        return $query
            ->select('presensis.*')
            ->orderByDesc('sesi_presensis.tanggal')
            ->orderBy('sesi_presensis.jam_mulai')
            ->orderBy('siswas.nama');
    }

    /**
     * @return array<string, string>
     */
    private function readableFilters(Request $request): array
    {
        $filters = [];

        if ($request->kelas_id) {
            $filters['Kelas'] = Kelas::find($request->kelas_id)?->nama ?? '-';
        }

        if ($request->tanggal) {
            $filters['Tanggal'] = Carbon::parse($request->tanggal)->format('d/m/Y');
        }

        if ($request->mata_pelajaran_id) {
            $filters['Mata Pelajaran'] = MataPelajaran::find($request->mata_pelajaran_id)?->nama ?? '-';
        }

        if ($request->semester) {
            $filters['Semester'] = ucfirst($request->semester);
        }

        return $filters ?: ['Filter' => 'Semua data'];
    }

    private function syncAlphaPresensi(): void
    {
        $sessions = SesiPresensi::with(['kelas.siswas'])
            ->where(function ($query): void {
                $query->whereDate('tanggal', '<', today())
                    ->orWhere(function ($query): void {
                        $query->whereDate('tanggal', today())
                            ->whereTime('jam_selesai', '<=', now()->format('H:i:s'));
                    });
            })
            ->get();

        foreach ($sessions as $session) {
            $sessionEndedAt = Carbon::parse($session->tanggal->format('Y-m-d').' '.$session->jam_selesai);

            if (now()->lessThan($sessionEndedAt)) {
                continue;
            }

            foreach ($session->kelas->siswas as $siswa) {
                Presensi::firstOrCreate(
                    [
                        'sesi_presensi_id' => $session->id,
                        'siswa_id' => $siswa->id,
                    ],
                    [
                        'status' => 'alpha',
                        'waktu_presensi' => null,
                        'keterangan' => 'Tidak melakukan presensi sampai sesi selesai.',
                    ],
                );
            }
        }
    }
}
