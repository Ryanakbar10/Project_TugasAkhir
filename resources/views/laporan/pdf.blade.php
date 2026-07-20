<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 24px 28px; }
        body {
            color: #0f172a;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.45;
        }
        .header {
            border-bottom: 3px solid #1d4ed8;
            margin-bottom: 16px;
            padding-bottom: 12px;
            text-align: center;
        }
        .school {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .title {
            color: #1d4ed8;
            font-size: 15px;
            font-weight: 700;
            margin-top: 4px;
        }
        .meta {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            margin-bottom: 14px;
            padding: 10px 12px;
        }
        .meta table {
            border-collapse: collapse;
            width: 100%;
        }
        .meta td {
            border: 0;
            padding: 2px 6px;
        }
        .meta .label {
            color: #475569;
            font-weight: 700;
            width: 110px;
        }
        table.report {
            border-collapse: collapse;
            width: 100%;
        }
        .report th {
            background: #1e40af;
            border: 1px solid #1e3a8a;
            color: #ffffff;
            font-size: 10px;
            padding: 7px 6px;
            text-align: left;
            text-transform: uppercase;
        }
        .report td {
            border: 1px solid #cbd5e1;
            padding: 7px 6px;
            vertical-align: top;
        }
        .report tr:nth-child(even) td {
            background: #f8fafc;
        }
        .center { text-align: center; }
        .status {
            border-radius: 999px;
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            min-width: 44px;
            padding: 3px 8px;
            text-align: center;
        }
        .hadir { background: #dcfce7; color: #047857; }
        .izin { background: #dbeafe; color: #1d4ed8; }
        .sakit { background: #fef3c7; color: #b45309; }
        .alpha { background: #ffe4e6; color: #be123c; }
        .empty {
            color: #64748b;
            padding: 24px;
            text-align: center;
        }
        .footer {
            color: #64748b;
            font-size: 9px;
            margin-top: 12px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school">SMA Negeri 1 Mranggen</div>
        <div class="title">Laporan Presensi Siswa</div>
    </div>

    <div class="meta">
        <table>
            @foreach($filters as $label => $value)
                <tr>
                    <td class="label">{{ $label }}</td>
                    <td>: {{ $value }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="label">Dicetak</td>
                <td>: {{ $generatedAt->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Jumlah Data</td>
                <td>: {{ $presensis->count() }} presensi</td>
            </tr>
        </table>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th style="width: 72px;">Tanggal</th>
                <th style="width: 46px;">Kelas</th>
                <th>Siswa</th>
                <th style="width: 70px;">NIS</th>
                <th>Mapel</th>
                <th style="width: 76px;">Jam Sesi</th>
                <th style="width: 62px;">Status</th>
                <th style="width: 58px;">Waktu Presensi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($presensis as $p)
                <tr>
                    <td class="center">{{ $p->sesiPresensi->tanggal->format('d/m/Y') }}</td>
                    <td class="center">{{ $p->siswa->kelas->nama }}</td>
                    <td>{{ $p->siswa->nama }}</td>
                    <td class="center">{{ $p->siswa->nis }}</td>
                    <td>{{ $p->sesiPresensi->mataPelajaran->nama }}</td>
                    <td class="center">{{ substr($p->sesiPresensi->jam_mulai, 0, 5) }} - {{ substr($p->sesiPresensi->jam_selesai, 0, 5) }}</td>
                    <td class="center">
                        <span class="status {{ $p->status }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td class="center">{{ optional($p->waktu_presensi)->format('H:i:s') ?? '-' }}</td>
                    <td>{{ $p->keterangan ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="9">Data presensi tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Sistem Presensi Online SMAN 1 Mranggen</div>
</body>
</html>
