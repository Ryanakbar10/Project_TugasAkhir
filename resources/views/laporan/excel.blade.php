{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<?mso-application progid="Excel.Sheet"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
    xmlns:o="urn:schemas-microsoft-com:office:office"
    xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
    <Styles>
        <Style ss:ID="Title">
            <Font ss:Bold="1" ss:Size="16" ss:Color="#0F172A"/>
            <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
        </Style>
        <Style ss:ID="Subtitle">
            <Font ss:Size="10" ss:Color="#475569"/>
            <Alignment ss:Horizontal="Center"/>
        </Style>
        <Style ss:ID="MetaLabel">
            <Font ss:Bold="1" ss:Color="#475569"/>
            <Interior ss:Color="#E2E8F0" ss:Pattern="Solid"/>
        </Style>
        <Style ss:ID="Header">
            <Font ss:Bold="1" ss:Color="#FFFFFF"/>
            <Interior ss:Color="#1E40AF" ss:Pattern="Solid"/>
            <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
            <Borders>
                <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1E3A8A"/>
            </Borders>
        </Style>
        <Style ss:ID="Cell">
            <Alignment ss:Vertical="Top" ss:WrapText="1"/>
            <Borders>
                <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CBD5E1"/>
            </Borders>
        </Style>
        <Style ss:ID="Center">
            <Alignment ss:Horizontal="Center" ss:Vertical="Top"/>
            <Borders>
                <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CBD5E1"/>
            </Borders>
        </Style>
        <Style ss:ID="Hadir"><Font ss:Bold="1" ss:Color="#047857"/></Style>
        <Style ss:ID="Izin"><Font ss:Bold="1" ss:Color="#1D4ED8"/></Style>
        <Style ss:ID="Sakit"><Font ss:Bold="1" ss:Color="#B45309"/></Style>
        <Style ss:ID="Alpha"><Font ss:Bold="1" ss:Color="#BE123C"/></Style>
    </Styles>
    <Worksheet ss:Name="Laporan Presensi">
        <Table>
            <Column ss:Width="95"/>
            <Column ss:Width="65"/>
            <Column ss:Width="170"/>
            <Column ss:Width="80"/>
            <Column ss:Width="150"/>
            <Column ss:Width="85"/>
            <Column ss:Width="85"/>
            <Column ss:Width="85"/>
            <Column ss:Width="260"/>

            <Row ss:Height="28">
                <Cell ss:MergeAcross="8" ss:StyleID="Title"><Data ss:Type="String">Laporan Presensi SMAN 1 Mranggen</Data></Cell>
            </Row>
            <Row>
                <Cell ss:MergeAcross="8" ss:StyleID="Subtitle"><Data ss:Type="String">Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}</Data></Cell>
            </Row>
            <Row/>

            @foreach($filters as $label => $value)
                <Row>
                    <Cell ss:StyleID="MetaLabel"><Data ss:Type="String">{{ $label }}</Data></Cell>
                    <Cell ss:MergeAcross="7" ss:StyleID="Cell"><Data ss:Type="String">{{ $value }}</Data></Cell>
                </Row>
            @endforeach
            <Row/>

            <Row ss:Height="24">
                <Cell ss:StyleID="Header"><Data ss:Type="String">Tanggal</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">Kelas</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">Siswa</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">NIS</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">Mata Pelajaran</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">Jam Sesi</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">Status</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">Waktu Presensi</Data></Cell>
                <Cell ss:StyleID="Header"><Data ss:Type="String">Keterangan</Data></Cell>
            </Row>

            @forelse($presensis as $p)
                @php
                    $statusStyle = [
                        'hadir' => 'Hadir',
                        'izin' => 'Izin',
                        'sakit' => 'Sakit',
                        'alpha' => 'Alpha',
                    ][$p->status] ?? 'Cell';
                @endphp
                <Row>
                    <Cell ss:StyleID="Center"><Data ss:Type="String">{{ $p->sesiPresensi->tanggal->format('d/m/Y') }}</Data></Cell>
                    <Cell ss:StyleID="Center"><Data ss:Type="String">{{ $p->siswa->kelas->nama }}</Data></Cell>
                    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $p->siswa->nama }}</Data></Cell>
                    <Cell ss:StyleID="Center"><Data ss:Type="String">{{ $p->siswa->nis }}</Data></Cell>
                    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $p->sesiPresensi->mataPelajaran->nama }}</Data></Cell>
                    <Cell ss:StyleID="Center"><Data ss:Type="String">{{ substr($p->sesiPresensi->jam_mulai, 0, 5) }} - {{ substr($p->sesiPresensi->jam_selesai, 0, 5) }}</Data></Cell>
                    <Cell ss:StyleID="{{ $statusStyle }}"><Data ss:Type="String">{{ ucfirst($p->status) }}</Data></Cell>
                    <Cell ss:StyleID="Center"><Data ss:Type="String">{{ optional($p->waktu_presensi)->format('H:i:s') ?? '-' }}</Data></Cell>
                    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $p->keterangan ?: '-' }}</Data></Cell>
                </Row>
            @empty
                <Row>
                    <Cell ss:MergeAcross="8" ss:StyleID="Cell"><Data ss:Type="String">Data presensi tidak ditemukan.</Data></Cell>
                </Row>
            @endforelse
        </Table>
        <WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">
            <FreezePanes/>
            <FrozenNoSplit/>
            <SplitHorizontal>7</SplitHorizontal>
            <TopRowBottomPane>7</TopRowBottomPane>
            <ActivePane>2</ActivePane>
            <ProtectObjects>False</ProtectObjects>
            <ProtectScenarios>False</ProtectScenarios>
        </WorksheetOptions>
    </Worksheet>
</Workbook>
