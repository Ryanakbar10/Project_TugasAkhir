Add-Type -AssemblyName System.Drawing

$OutputDir = Join-Path (Get-Location) 'docs\diagrams'
New-Item -ItemType Directory -Force $OutputDir | Out-Null

$FontTitle = New-Object System.Drawing.Font('Arial', 24, [System.Drawing.FontStyle]::Bold)
$FontHead = New-Object System.Drawing.Font('Arial', 15, [System.Drawing.FontStyle]::Bold)
$FontBody = New-Object System.Drawing.Font('Arial', 12, [System.Drawing.FontStyle]::Regular)
$FontSmall = New-Object System.Drawing.Font('Arial', 10, [System.Drawing.FontStyle]::Regular)

$Colors = @{
    Bg = [System.Drawing.Color]::FromArgb(248, 250, 252)
    Ink = [System.Drawing.Color]::FromArgb(15, 23, 42)
    Muted = [System.Drawing.Color]::FromArgb(71, 85, 105)
    Blue = [System.Drawing.Color]::FromArgb(37, 99, 235)
    BlueLight = [System.Drawing.Color]::FromArgb(219, 234, 254)
    Green = [System.Drawing.Color]::FromArgb(22, 163, 74)
    GreenLight = [System.Drawing.Color]::FromArgb(220, 252, 231)
    YellowLight = [System.Drawing.Color]::FromArgb(254, 249, 195)
    RedLight = [System.Drawing.Color]::FromArgb(254, 226, 226)
    PurpleLight = [System.Drawing.Color]::FromArgb(237, 233, 254)
    Border = [System.Drawing.Color]::FromArgb(203, 213, 225)
    White = [System.Drawing.Color]::White
}

function New-Page($Width, $Height, $Title) {
    $bmp = New-Object System.Drawing.Bitmap($Width, $Height)
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::AntiAliasGridFit
    $g.Clear($Colors.Bg)
    Draw-Text $g $Title 40 28 $FontTitle $Colors.Ink
    return @{ Bitmap = $bmp; Graphics = $g }
}

function Save-Page($Page, $Name) {
    $path = Join-Path $OutputDir $Name
    $Page.Bitmap.Save($path, [System.Drawing.Imaging.ImageFormat]::Png)
    $Page.Graphics.Dispose()
    $Page.Bitmap.Dispose()
}

function Brush($Color) { return New-Object System.Drawing.SolidBrush($Color) }
function Pen($Color, $Width = 2) { return New-Object System.Drawing.Pen($Color, $Width) }

function Draw-Text($g, $Text, $X, $Y, $Font = $FontBody, $Color = $Colors.Ink, $MaxWidth = 0) {
    $brush = Brush $Color
    if ($MaxWidth -gt 0) {
        $rect = New-Object System.Drawing.RectangleF($X, $Y, $MaxWidth, 500)
        $g.DrawString($Text, $Font, $brush, $rect)
    } else {
        $g.DrawString($Text, $Font, $brush, $X, $Y)
    }
    $brush.Dispose()
}

function Draw-Box($g, $X, $Y, $W, $H, $Text, $Fill = $Colors.White, $Stroke = $Colors.Border, $Font = $FontBody) {
    $rect = New-Object System.Drawing.RectangleF([float]$X, [float]$Y, [float]$W, [float]$H)
    $path = New-Object System.Drawing.Drawing2D.GraphicsPath
    $radius = 16
    $path.AddArc($X, $Y, $radius, $radius, 180, 90)
    $path.AddArc($X + $W - $radius, $Y, $radius, $radius, 270, 90)
    $path.AddArc($X + $W - $radius, $Y + $H - $radius, $radius, $radius, 0, 90)
    $path.AddArc($X, $Y + $H - $radius, $radius, $radius, 90, 90)
    $path.CloseFigure()
    $b = Brush $Fill
    $p = Pen $Stroke 2
    $g.FillPath($b, $path)
    $g.DrawPath($p, $path)
    $b.Dispose(); $p.Dispose(); $path.Dispose()
    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $brush = Brush $Colors.Ink
    $g.DrawString($Text, $Font, $brush, $rect, $sf)
    $brush.Dispose(); $sf.Dispose()
}

function Draw-UseCase($g, $X, $Y, $W, $H, $Text, $Fill = $Colors.BlueLight, $Stroke = $Colors.Border) {
    $rect = New-Object System.Drawing.RectangleF([float]$X, [float]$Y, [float]$W, [float]$H)
    $b = Brush $Fill
    $p = Pen $Stroke 2
    $g.FillEllipse($b, $rect)
    $g.DrawEllipse($p, $rect)
    $b.Dispose(); $p.Dispose()
    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $brush = Brush $Colors.Ink
    $g.DrawString($Text, $FontSmall, $brush, $rect, $sf)
    $brush.Dispose(); $sf.Dispose()
}

function Draw-Table($g, $X, $Y, $W, $Title, $Fields, $Fill = $Colors.White) {
    $lineHeight = 24
    $H = 42 + ($Fields.Count * $lineHeight) + 12
    Draw-Box $g $X $Y $W $H '' $Fill $Colors.Border $FontBody
    Draw-Text $g $Title ($X + 12) ($Y + 10) $FontHead $Colors.Blue
    $p = Pen $Colors.Border 1
    $g.DrawLine($p, $X, ($Y + 42), ($X + $W), ($Y + 42))
    $p.Dispose()
    $i = 0
    foreach ($field in $Fields) {
        Draw-Text $g $field ($X + 12) ($Y + 50 + ($i * $lineHeight)) $FontSmall $Colors.Ink
        $i++
    }
    return @{ X=$X; Y=$Y; W=$W; H=$H }
}

function Draw-LineArrow($g, $X1, $Y1, $X2, $Y2, $Color = $Colors.Muted, $Text = '') {
    $p = Pen $Color 2
    $cap = New-Object System.Drawing.Drawing2D.AdjustableArrowCap(5, 6)
    $p.CustomEndCap = $cap
    $g.DrawLine($p, $X1, $Y1, $X2, $Y2)
    $p.Dispose(); $cap.Dispose()
    if ($Text -ne '') {
        Draw-Text $g $Text (($X1 + $X2) / 2 + 6) (($Y1 + $Y2) / 2 - 18) $FontSmall $Color
    }
}

function Draw-Line($g, $X1, $Y1, $X2, $Y2, $Color = $Colors.Muted, $Width = 2) {
    $p = Pen $Color $Width
    $g.DrawLine($p, $X1, $Y1, $X2, $Y2)
    $p.Dispose()
}

function Draw-Polyline($g, $Points, $Color = $Colors.Muted, $Width = 2) {
    for ($i = 0; $i -lt $Points.Count - 1; $i++) {
        Draw-Line $g $Points[$i][0] $Points[$i][1] $Points[$i + 1][0] $Points[$i + 1][1] $Color $Width
    }
}

function Draw-PolylineArrow($g, $Points, $Color = $Colors.Muted, $Text = '') {
    $p = Pen $Color 2
    for ($i = 0; $i -lt $Points.Count - 2; $i++) {
        $g.DrawLine($p, $Points[$i][0], $Points[$i][1], $Points[$i + 1][0], $Points[$i + 1][1])
    }
    $cap = New-Object System.Drawing.Drawing2D.AdjustableArrowCap(5, 6)
    $p.CustomEndCap = $cap
    $last = $Points.Count - 1
    $g.DrawLine($p, $Points[$last - 1][0], $Points[$last - 1][1], $Points[$last][0], $Points[$last][1])
    $p.Dispose(); $cap.Dispose()
    if ($Text -ne '') {
        $mid = [Math]::Floor($Points.Count / 2)
        Draw-Text $g $Text ($Points[$mid][0] + 8) ($Points[$mid][1] - 22) $FontSmall $Color
    }
}

function Draw-Start($g, $X, $Y) {
    $b = Brush $Colors.Ink
    $g.FillEllipse($b, $X, $Y, 24, 24)
    $b.Dispose()
}

function Draw-End($g, $X, $Y) {
    $p = Pen $Colors.Ink 2
    $b = Brush $Colors.Ink
    $g.DrawEllipse($p, $X, $Y, 30, 30)
    $g.FillEllipse($b, ($X + 7), ($Y + 7), 16, 16)
    $p.Dispose(); $b.Dispose()
}

function Draw-Decision($g, $X, $Y, $W, $H, $Text, $Fill = $Colors.YellowLight, $Stroke = $Colors.Border) {
    $points = @(
        (New-Object System.Drawing.PointF(($X + $W / 2), $Y)),
        (New-Object System.Drawing.PointF(($X + $W), ($Y + $H / 2))),
        (New-Object System.Drawing.PointF(($X + $W / 2), ($Y + $H))),
        (New-Object System.Drawing.PointF($X, ($Y + $H / 2)))
    )
    $b = Brush $Fill
    $p = Pen $Stroke 2
    $g.FillPolygon($b, $points)
    $g.DrawPolygon($p, $points)
    $b.Dispose(); $p.Dispose()
    $rect = New-Object System.Drawing.RectangleF([float]$X, [float]$Y, [float]$W, [float]$H)
    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $brush = Brush $Colors.Ink
    $g.DrawString($Text, $FontSmall, $brush, $rect, $sf)
    $brush.Dispose(); $sf.Dispose()
}

function Draw-Swimlane($g, $X, $Y, $W, $H, $Title, $Fill) {
    $b = Brush $Colors.White
    $p = Pen $Colors.Border 2
    $g.FillRectangle($b, $X, $Y, $W, $H)
    $g.DrawRectangle($p, $X, $Y, $W, $H)
    $b.Dispose()
    $hb = Brush $Fill
    $g.FillRectangle($hb, $X, $Y, $W, 44)
    $hb.Dispose()
    Draw-Text $g $Title ($X + 18) ($Y + 12) $FontHead $Colors.Ink
    $p.Dispose()
}

function Draw-Actor($g, $X, $Y, $Name) {
    $p = Pen $Colors.Ink 2
    $g.DrawEllipse($p, $X + 24, $Y, 32, 32)
    $g.DrawLine($p, $X + 40, $Y + 32, $X + 40, $Y + 82)
    $g.DrawLine($p, $X + 10, $Y + 48, $X + 70, $Y + 48)
    $g.DrawLine($p, $X + 40, $Y + 82, $X + 12, $Y + 122)
    $g.DrawLine($p, $X + 40, $Y + 82, $X + 68, $Y + 122)
    $p.Dispose()
    Draw-Text $g $Name ($X - 5) ($Y + 132) $FontHead $Colors.Ink 100
}

function Draw-Flow($g, $X, $Y, $Items, $Color) {
    $boxW = 390; $boxH = 58; $gap = 34
    for ($i = 0; $i -lt $Items.Count; $i++) {
        Draw-Box $g $X ($Y + ($i * ($boxH + $gap))) $boxW $boxH $Items[$i] $Color $Colors.Border $FontBody
        if ($i -lt $Items.Count - 1) {
            Draw-LineArrow $g ($X + $boxW / 2) ($Y + ($i * ($boxH + $gap)) + $boxH) ($X + $boxW / 2) ($Y + (($i + 1) * ($boxH + $gap))) $Colors.Muted
        }
    }
}

function Draw-Lifeline($g, $X, $Y, $H, $Name, $Fill = $Colors.White, $Stroke = $Colors.Ink) {
    Draw-Box $g ($X - 70) $Y 140 42 $Name $Fill $Stroke $FontSmall
    $p = Pen $Stroke 2
    $p.DashStyle = [System.Drawing.Drawing2D.DashStyle]::Dash
    $g.DrawLine($p, $X, ($Y + 42), $X, ($Y + $H))
    $p.Dispose()
}

function Draw-Message($g, $X1, $X2, $Y, $Text, $Dashed = $false, $Color = $Colors.Ink) {
    $p = Pen $Color 2
    if ($Dashed) { $p.DashStyle = [System.Drawing.Drawing2D.DashStyle]::Dash }
    $cap = New-Object System.Drawing.Drawing2D.AdjustableArrowCap(5, 6)
    $p.CustomEndCap = $cap
    $g.DrawLine($p, $X1, $Y, $X2, $Y)
    $p.Dispose(); $cap.Dispose()
    Draw-Text $g $Text ([Math]::Min($X1, $X2) + 8) ($Y - 24) $FontSmall $Color
}

# 1. Use Case Diagram
$page = New-Page 1500 1600 'Use Case Diagram Sistem Presensi QR Code'
$g = $page.Graphics
$black = [System.Drawing.Color]::Black
Draw-Text $g 'Sistem Presensi Online SMAN 1 Mranggen' 520 125 $FontHead $black

$useCasesList = @(
    @{id='Login';x=590;y=190;t='Login'},
    @{id='Dashboard';x=590;y=265;t='Dashboard Statistik'},
    @{id='DataMaster';x=590;y=340;t='Kelola Data Master'},
    @{id='Jadwal';x=590;y=415;t='Kelola Jadwal'},
    @{id='Laporan';x=590;y=490;t='Kelola Laporan'},
    @{id='Export';x=590;y=565;t='Export Excel / PDF'},
    @{id='DataSiswa';x=590;y=640;t='Lihat Data Siswa'},
    @{id='LihatJadwal';x=590;y=715;t='Lihat Jadwal'},
    @{id='BukaSesi';x=590;y=790;t='Buka Sesi Presensi'},
    @{id='Qr';x=590;y=865;t='Generate QR Code'},
    @{id='DataPresensi';x=590;y=940;t='Lihat Data Presensi'},
    @{id='TutupSesi';x=590;y=1015;t='Tutup / Hapus Sesi'},
    @{id='Scan';x=590;y=1090;t='Scan QR / Input Token'},
    @{id='Riwayat';x=590;y=1165;t='Riwayat Kehadiran'},
    @{id='Profil';x=590;y=1240;t='Edit Profil / Password'},
    @{id='Logout';x=590;y=1315;t='Logout'}
)
$useCases = @{}
foreach ($uc in $useCasesList) { $useCases[$uc.id] = $uc }

$adminActor = @{x=95;y=430;anchorX=175;anchorY=510}
$guruActor = @{x=1275;y=780;anchorX=1275;anchorY=860}
$siswaActor = @{x=95;y=1120;anchorX=175;anchorY=1200}

$adminKeys = @('Login','Dashboard','DataMaster','Jadwal','Laporan','Export','Logout')
$guruKeys = @('Login','DataSiswa','LihatJadwal','BukaSesi','Qr','DataPresensi','TutupSesi','Profil','Logout')
$siswaKeys = @('Login','LihatJadwal','Scan','Riwayat','Profil','Logout')

foreach ($key in $adminKeys) {
    $uc = $useCases[$key]
    Draw-Line $g $adminActor.anchorX $adminActor.anchorY $uc.x ($uc.y + 29) $black 2
}
foreach ($key in $guruKeys) {
    $uc = $useCases[$key]
    Draw-Line $g $guruActor.anchorX $guruActor.anchorY ($uc.x + 320) ($uc.y + 29) $black 2
}
foreach ($key in $siswaKeys) {
    $uc = $useCases[$key]
    Draw-Line $g $siswaActor.anchorX $siswaActor.anchorY $uc.x ($uc.y + 29) $black 2
}

foreach ($uc in $useCasesList) {
    Draw-UseCase $g $uc.x $uc.y 320 58 $uc.t $Colors.White $black
}

Draw-Actor $g $adminActor.x $adminActor.y 'Admin'
Draw-Actor $g $guruActor.x $guruActor.y 'Guru'
Draw-Actor $g $siswaActor.x $siswaActor.y 'Siswa'

Save-Page $page '01_use_case_diagram.png'

# 2. Activity Admin
$page = New-Page 1100 1200 'Activity Diagram Admin'
$g = $page.Graphics
$black = [System.Drawing.Color]::Black
Draw-Start $g 538 120
Draw-Box $g 400 180 300 60 'Login Admin' $Colors.White $black $FontBody
Draw-Decision $g 430 285 240 100 'Login valid?' $Colors.White $black
Draw-Box $g 400 430 300 60 'Dashboard Admin' $Colors.White $black $FontBody
Draw-Decision $g 430 535 240 100 'Pilih menu?' $Colors.White $black
Draw-Box $g 90 700 260 60 'Kelola Data Master' $Colors.White $black $FontSmall
Draw-Box $g 420 700 260 60 'Kelola Laporan' $Colors.White $black $FontSmall
Draw-Box $g 750 700 260 60 'Export Excel / PDF' $Colors.White $black $FontSmall
Draw-Box $g 400 895 300 60 'Logout' $Colors.White $black $FontBody
Draw-End $g 535 1030
Draw-LineArrow $g 550 144 550 180 $black
Draw-LineArrow $g 550 240 550 285 $black
Draw-LineArrow $g 550 385 550 430 $black 'Ya'
Draw-PolylineArrow $g @(@(430,335),@(250,335),@(250,210),@(400,210)) $black 'Tidak'
Draw-LineArrow $g 550 490 550 535 $black
Draw-PolylineArrow $g @(@(430,585),@(220,585),@(220,700)) $black 'Data master'
Draw-LineArrow $g 550 635 550 700 $black 'Laporan'
Draw-PolylineArrow $g @(@(670,585),@(880,585),@(880,700)) $black 'Export'
Draw-PolylineArrow $g @(@(220,760),@(220,835),@(550,835),@(550,895)) $black
Draw-LineArrow $g 550 760 550 895 $black
Draw-PolylineArrow $g @(@(880,760),@(880,835),@(550,835)) $black
Draw-LineArrow $g 550 955 550 1030 $black
Save-Page $page '02_activity_admin.png'

# 3. Activity Guru
$page = New-Page 1100 1350 'Activity Diagram Guru'
$g = $page.Graphics
$black = [System.Drawing.Color]::Black
Draw-Start $g 538 115
Draw-Box $g 400 170 300 60 'Login Guru' $Colors.White $black $FontBody
Draw-Decision $g 430 270 240 100 'Login valid?' $Colors.White $black
Draw-Box $g 400 410 300 60 'Lihat Jadwal Mengajar' $Colors.White $black $FontBody
Draw-Box $g 400 510 300 60 'Pilih Kelas dan Jadwal' $Colors.White $black $FontBody
Draw-Box $g 400 610 300 60 'Buka Sesi Presensi' $Colors.White $black $FontBody
Draw-Box $g 400 710 300 60 'Generate QR Code' $Colors.White $black $FontBody
Draw-Box $g 400 810 300 60 'Siswa Melakukan Presensi' $Colors.White $black $FontBody
Draw-Box $g 400 910 300 60 'Lihat Data Presensi' $Colors.White $black $FontBody
Draw-Decision $g 430 1010 240 100 'Sesi selesai?' $Colors.White $black
Draw-Box $g 400 1150 300 60 'Tutup / Hapus Sesi' $Colors.White $black $FontBody
Draw-End $g 535 1260
Draw-LineArrow $g 550 139 550 170 $black
Draw-LineArrow $g 550 230 550 270 $black
Draw-LineArrow $g 550 370 550 410 $black 'Ya'
Draw-PolylineArrow $g @(@(430,320),@(250,320),@(250,200),@(400,200)) $black 'Tidak'
Draw-LineArrow $g 550 470 550 510 $black
Draw-LineArrow $g 550 570 550 610 $black
Draw-LineArrow $g 550 670 550 710 $black
Draw-LineArrow $g 550 770 550 810 $black
Draw-LineArrow $g 550 870 550 910 $black
Draw-LineArrow $g 550 970 550 1010 $black
Draw-LineArrow $g 550 1110 550 1150 $black 'Ya'
Draw-PolylineArrow $g @(@(430,1060),@(250,1060),@(250,940),@(400,940)) $black 'Tidak'
Draw-LineArrow $g 550 1210 550 1260 $black
Save-Page $page '03_activity_guru.png'

# 4. Activity Siswa
$page = New-Page 1100 1450 'Activity Diagram Siswa'
$g = $page.Graphics
$black = [System.Drawing.Color]::Black
Draw-Start $g 538 115
Draw-Box $g 400 170 300 60 'Login Siswa' $Colors.White $black $FontBody
Draw-Decision $g 430 270 240 100 'Login valid?' $Colors.White $black
Draw-Box $g 400 410 300 60 'Lihat Jadwal Pelajaran' $Colors.White $black $FontBody
Draw-Box $g 400 510 300 60 'Scan QR / Input Token' $Colors.White $black $FontBody
Draw-Decision $g 430 610 240 100 'Sesi aktif?' $Colors.White $black
Draw-Decision $g 430 760 240 110 'Kelas sesuai dan belum presensi?' $Colors.White $black
Draw-Box $g 400 930 300 60 'Simpan Presensi Hadir' $Colors.White $black $FontBody
Draw-Box $g 760 760 250 60 'Tampilkan Pesan Gagal' $Colors.White $black $FontSmall
Draw-Box $g 400 1030 300 60 'Tampilkan Pesan Berhasil' $Colors.White $black $FontBody
Draw-Box $g 400 1130 300 60 'Lihat Riwayat Kehadiran' $Colors.White $black $FontBody
Draw-Box $g 400 1230 300 60 'Logout' $Colors.White $black $FontBody
Draw-End $g 535 1350
Draw-LineArrow $g 550 139 550 170 $black
Draw-LineArrow $g 550 230 550 270 $black
Draw-LineArrow $g 550 370 550 410 $black 'Ya'
Draw-PolylineArrow $g @(@(430,320),@(250,320),@(250,200),@(400,200)) $black 'Tidak'
Draw-LineArrow $g 550 470 550 510 $black
Draw-LineArrow $g 550 570 550 610 $black
Draw-LineArrow $g 550 710 550 760 $black 'Ya'
Draw-PolylineArrow $g @(@(670,660),@(760,660),@(760,790)) $black 'Tidak'
Draw-LineArrow $g 550 870 550 930 $black 'Ya'
Draw-PolylineArrow $g @(@(670,815),@(760,815),@(760,820)) $black 'Tidak'
Draw-PolylineArrow $g @(@(885,820),@(885,1320),@(550,1320),@(550,1350)) $black
Draw-LineArrow $g 550 990 550 1030 $black
Draw-LineArrow $g 550 1090 550 1130 $black
Draw-LineArrow $g 550 1190 550 1230 $black
Draw-LineArrow $g 550 1290 550 1350 $black
Save-Page $page '04_activity_siswa.png'

# 5. Sequence Diagram
$page = New-Page 1500 1000 'Sequence Diagram Presensi QR Code'
$g = $page.Graphics
$black = [System.Drawing.Color]::Black
$g.Clear($Colors.White)
Draw-Text $g 'Sequence Diagram Presensi QR Code' 40 28 $FontTitle $black
$lifelines = @(
    @{x=130;n='Guru'},
    @{x=350;n='Web App'},
    @{x=580;n='Database'},
    @{x=840;n='QR Code'},
    @{x=1080;n='Siswa'},
    @{x=1320;n='Presensi'}
)
foreach ($l in $lifelines) { Draw-Lifeline $g $l.x 120 800 $l.n $Colors.White $black }
Draw-Message $g 130 350 220 'Buka sesi presensi' $false $black
Draw-Message $g 350 580 280 'Simpan sesi_presensis(token, kelas, mapel, waktu)' $false $black
Draw-Message $g 580 350 340 'Sesi tersimpan' $true $black
Draw-Message $g 350 840 400 'Generate QR dari token' $false $black
Draw-Message $g 840 130 460 'QR ditampilkan ke guru' $true $black
Draw-Message $g 1080 840 540 'Scan QR / baca token' $false $black
Draw-Message $g 1080 350 600 'Kirim token presensi' $false $black
Draw-Message $g 350 580 660 'Validasi sesi aktif, kelas sesuai, belum presensi' $false $black
Draw-Message $g 580 350 720 'Data valid' $true $black
Draw-Message $g 350 1320 780 'Simpan presensi: status hadir + waktu' $false $black
Draw-Message $g 1320 1080 840 'Tampilkan riwayat / sukses' $true $black
Save-Page $page '05_sequence_diagram.png'

# 6. Class Diagram
$page = New-Page 1900 1550 'Class Diagram Model Laravel'
$g = $page.Graphics
$black = [System.Drawing.Color]::Black
$g.Clear($Colors.White)
Draw-Text $g 'Class Diagram Model Laravel' 40 28 $FontTitle $black

function Draw-ClassBox($g, $X, $Y, $W, $Title, $Attributes, $Methods) {
    $headerH = 38
    $lineH = 22
    $attrH = [Math]::Max(64, ($Attributes.Count * $lineH) + 18)
    $methodH = [Math]::Max(52, ($Methods.Count * $lineH) + 18)
    $H = $headerH + $attrH + $methodH
    $p = Pen ([System.Drawing.Color]::Black) 2
    $g.DrawRectangle($p, $X, $Y, $W, $H)
    $g.DrawLine($p, $X, ($Y + $headerH), ($X + $W), ($Y + $headerH))
    $g.DrawLine($p, $X, ($Y + $headerH + $attrH), ($X + $W), ($Y + $headerH + $attrH))
    $p.Dispose()

    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $brush = Brush ([System.Drawing.Color]::Black)
    $rect = New-Object System.Drawing.RectangleF([float]$X, [float]$Y, [float]$W, [float]$headerH)
    $g.DrawString($Title, $FontHead, $brush, $rect, $sf)
    $sf.Dispose()

    $i = 0
    foreach ($attr in $Attributes) {
        $g.DrawString($attr, $FontSmall, $brush, ($X + 14), ($Y + $headerH + 10 + ($i * $lineH)))
        $i++
    }
    $i = 0
    foreach ($method in $Methods) {
        $g.DrawString($method, $FontSmall, $brush, ($X + 14), ($Y + $headerH + $attrH + 10 + ($i * $lineH)))
        $i++
    }
    $brush.Dispose()
    return @{ X=$X; Y=$Y; W=$W; H=$H; CX=($X + ($W / 2)); CY=($Y + ($H / 2)) }
}

$box = @{}
$box.User = Draw-ClassBox $g 790 100 320 'User' @('- id : bigint', '- name : varchar(255)', '- email : varchar(255)', '- password : varchar(255)', '- role : enum', '- is_active : boolean') @('+ guru()', '+ siswa()')
$box.Guru = Draw-ClassBox $g 160 390 330 'Guru' @('- id : bigint', '- user_id : bigint', '- nip : varchar(50)', '- nama : varchar(255)', '- no_hp : varchar(20)') @('+ user()', '+ jadwals()', '+ sesiPresensis()')
$box.Kelas = Draw-ClassBox $g 745 430 330 'Kelas' @('- id : bigint', '- nama : varchar(50)', '- tingkat : varchar(10)', '- wali_kelas : varchar(255)') @('+ siswas()', '+ jadwals()', '+ sesiPresensis()')
$box.Siswa = Draw-ClassBox $g 1320 390 330 'Siswa' @('- id : bigint', '- user_id : bigint', '- kelas_id : bigint', '- nis : varchar(30)', '- nama : varchar(255)', '- no_hp : varchar(20)') @('+ user()', '+ kelas()', '+ presensis()')
$box.Jadwal = Draw-ClassBox $g 160 820 330 'Jadwal' @('- id : bigint', '- kelas_id : bigint', '- guru_id : bigint', '- mata_pelajaran_id : bigint', '- hari : varchar(20)', '- jam_mulai : time', '- jam_selesai : time') @('+ kelas()', '+ guru()', '+ mataPelajaran()', '+ sesiPresensis()')
$box.Sesi = Draw-ClassBox $g 745 900 330 'SesiPresensi' @('- id : bigint', '- jadwal_id : bigint', '- guru_id : bigint', '- kelas_id : bigint', '- mata_pelajaran_id : bigint', '- tanggal : date', '- token : varchar(255)', '- is_active : boolean') @('+ jadwal()', '+ guru()', '+ kelas()', '+ mataPelajaran()', '+ presensis()')
$box.Presensi = Draw-ClassBox $g 1320 820 330 'Presensi' @('- id : bigint', '- sesi_presensi_id : bigint', '- siswa_id : bigint', '- status : enum', '- waktu_presensi : time', '- keterangan : text') @('+ sesiPresensi()', '+ siswa()')
$box.Mapel = Draw-ClassBox $g 160 1220 330 'MataPelajaran' @('- id : bigint', '- kode : varchar(20)', '- nama : varchar(255)') @('+ jadwals()', '+ sesiPresensis()')

Draw-PolylineArrow $g @(@(790,220),@(610,220),@(610,515),@(490,515)) $black
Draw-Text $g '1' 760 198 $FontSmall $black
Draw-Text $g '0..1' 505 490 $FontSmall $black
Draw-PolylineArrow $g @(@(1110,220),@(1210,220),@(1210,515),@(1320,515)) $black
Draw-Text $g '1' 1125 198 $FontSmall $black
Draw-Text $g '0..1' 1280 490 $FontSmall $black

Draw-PolylineArrow $g @(@(1075,530),@(1320,530)) $black
Draw-Text $g '1' 1090 508 $FontSmall $black
Draw-Text $g '*' 1298 508 $FontSmall $black
Draw-PolylineArrow $g @(@(325,640),@(325,820)) $black
Draw-Text $g '1' 340 658 $FontSmall $black
Draw-Text $g '*' 340 795 $FontSmall $black
Draw-PolylineArrow $g @(@(745,600),@(650,600),@(650,900),@(490,900)) $black
Draw-Text $g '1' 720 578 $FontSmall $black
Draw-Text $g '*' 505 878 $FontSmall $black
Draw-PolylineArrow $g @(@(325,1220),@(325,1136)) $black
Draw-Text $g '1' 340 1195 $FontSmall $black
Draw-Text $g '*' 340 1148 $FontSmall $black
Draw-PolylineArrow $g @(@(490,980),@(745,980)) $black
Draw-Text $g '1' 505 958 $FontSmall $black
Draw-Text $g '*' 723 958 $FontSmall $black
Draw-PolylineArrow $g @(@(1075,980),@(1320,980)) $black
Draw-Text $g '1' 1090 958 $FontSmall $black
Draw-Text $g '*' 1298 958 $FontSmall $black
Draw-PolylineArrow $g @(@(1485,662),@(1485,820)) $black
Draw-Text $g '1' 1500 680 $FontSmall $black
Draw-Text $g '*' 1500 795 $FontSmall $black
Save-Page $page '06_class_diagram.png'

# 7. Implementasi Database MySQL
$page = New-Page 1700 1050 'Implementasi Database MySQL'
$g = $page.Graphics
$tableX = 70
$tableY = 130
$colW = @(270, 610, 660)
$rowH = @(58, 82, 82, 82, 82, 82, 92, 106, 96)
$headerBrush = Brush ([System.Drawing.Color]::FromArgb(219, 234, 254))
$whiteBrush = Brush $Colors.White
$linePen = Pen ([System.Drawing.Color]::FromArgb(100, 116, 139)) 2
$textBrush = Brush $Colors.Ink
$mutedBrush = Brush $Colors.Muted
$sfCenter = New-Object System.Drawing.StringFormat
$sfCenter.Alignment = [System.Drawing.StringAlignment]::Center
$sfCenter.LineAlignment = [System.Drawing.StringAlignment]::Center
$sfLeft = New-Object System.Drawing.StringFormat
$sfLeft.Alignment = [System.Drawing.StringAlignment]::Near
$sfLeft.LineAlignment = [System.Drawing.StringAlignment]::Center

$rows = @(
    @('Tabel', 'Fungsi', 'Relasi'),
    @('users', 'Menyimpan akun pengguna yang dapat login ke sistem, termasuk role admin, guru, dan siswa.', 'Berelasi dengan gurus dan siswas melalui user_id.'),
    @('gurus', 'Menyimpan data identitas guru seperti NIP, nama, nomor HP, dan alamat.', 'Berelasi dengan users, jadwals, dan sesi_presensis.'),
    @('siswas', 'Menyimpan data identitas siswa seperti NIS, NISN, nama, kelas, nomor HP, dan alamat.', 'Berelasi dengan users, kelas, dan presensis.'),
    @('kelas', 'Menyimpan data master kelas, tingkat, jurusan, dan wali kelas.', 'Berelasi dengan siswas, jadwals, dan sesi_presensis.'),
    @('mata_pelajarans', 'Menyimpan data master mata pelajaran beserta kode dan nama mata pelajaran.', 'Berelasi dengan jadwals dan sesi_presensis.'),
    @('jadwals', 'Menyimpan jadwal pembelajaran berdasarkan kelas, guru, mata pelajaran, hari, jam mulai, dan jam selesai.', 'Berelasi dengan kelas, gurus, mata_pelajarans, dan menjadi dasar pembuatan sesi_presensis.'),
    @('sesi_presensis', 'Menyimpan sesi presensi yang dibuka guru berdasarkan jadwal, kelas, mata pelajaran, tanggal, jam, token, dan status aktif.', 'Berelasi dengan jadwals, gurus, kelas, mata_pelajarans, dan memiliki banyak presensis.'),
    @('presensis', 'Menyimpan data kehadiran siswa pada setiap sesi, termasuk status hadir, izin, sakit, alpha, waktu presensi, dan keterangan.', 'Berelasi dengan sesi_presensis dan siswas. Memiliki unique key sesi_presensi_id + siswa_id agar siswa tidak presensi dua kali.')
)

$currentY = $tableY
for ($r = 0; $r -lt $rows.Count; $r++) {
    $currentX = $tableX
    for ($c = 0; $c -lt 3; $c++) {
        $rect = New-Object System.Drawing.RectangleF([float]$currentX, [float]$currentY, [float]$colW[$c], [float]$rowH[$r])
        $g.FillRectangle($(if ($r -eq 0) { $headerBrush } else { $whiteBrush }), $rect)
        $g.DrawRectangle($linePen, $currentX, $currentY, $colW[$c], $rowH[$r])
        if ($r -eq 0) {
            $g.DrawString($rows[$r][$c], $FontHead, $textBrush, $rect, $sfCenter)
        } elseif ($c -eq 0) {
            $g.DrawString($rows[$r][$c], $FontBody, $textBrush, $rect, $sfCenter)
        } else {
            $textRect = New-Object System.Drawing.RectangleF([float]($currentX + 14), [float]$currentY, [float]($colW[$c] - 28), [float]$rowH[$r])
            $g.DrawString($rows[$r][$c], $FontBody, $textBrush, $textRect, $sfLeft)
        }
        $currentX += $colW[$c]
    }
    $currentY += $rowH[$r]
}

Draw-Text $g 'Database: presensi_sman1_mranggen | DBMS: MySQL Laragon | Relasi menggunakan foreign key sesuai migration Laravel.' 70 940 $FontHead $Colors.Muted 1500
$headerBrush.Dispose(); $whiteBrush.Dispose(); $linePen.Dispose(); $textBrush.Dispose(); $mutedBrush.Dispose(); $sfCenter.Dispose(); $sfLeft.Dispose()
Save-Page $page '07_implementasi_database_mysql.png'

# 8. ERD Database
$page = New-Page 1800 1500 'ERD Database Sistem Presensi'
$g = $page.Graphics
$black = [System.Drawing.Color]::Black
$g.Clear($Colors.White)
Draw-Text $g 'ERD Database Sistem Presensi' 40 28 $FontTitle $black

function Draw-ErdTable($g, $X, $Y, $W, $Title, $Fields) {
    $headerH = 42
    $lineH = 26
    $H = $headerH + ($Fields.Count * $lineH) + 18
    $p = Pen ([System.Drawing.Color]::Black) 2
    $g.DrawRectangle($p, $X, $Y, $W, $H)
    $g.DrawLine($p, $X, ($Y + $headerH), ($X + $W), ($Y + $headerH))
    $p.Dispose()

    $brush = Brush ([System.Drawing.Color]::Black)
    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $rect = New-Object System.Drawing.RectangleF([float]$X, [float]$Y, [float]$W, [float]$headerH)
    $g.DrawString($Title, $FontHead, $brush, $rect, $sf)
    $sf.Dispose()

    for ($i = 0; $i -lt $Fields.Count; $i++) {
        $g.DrawString($Fields[$i], $FontSmall, $brush, ($X + 16), ($Y + $headerH + 10 + ($i * $lineH)))
    }
    $brush.Dispose()
    return @{ X=$X; Y=$Y; W=$W; H=$H }
}

$erd = @{}
$erd.Users = Draw-ErdTable $g 750 120 300 'users' @('PK id', 'name', 'email', 'password', 'role', 'is_active')
$erd.Gurus = Draw-ErdTable $g 130 390 300 'gurus' @('PK id', 'FK user_id', 'nip', 'nama', 'no_hp')
$erd.Kelas = Draw-ErdTable $g 750 390 300 'kelas' @('PK id', 'nama', 'tingkat', 'wali_kelas')
$erd.Siswas = Draw-ErdTable $g 1370 390 300 'siswas' @('PK id', 'FK user_id', 'FK kelas_id', 'nis', 'nama', 'no_hp')
$erd.Mapel = Draw-ErdTable $g 130 800 300 'mata_pelajarans' @('PK id', 'kode', 'nama')
$erd.Jadwals = Draw-ErdTable $g 750 800 300 'jadwals' @('PK id', 'FK kelas_id', 'FK guru_id', 'FK mata_pelajaran_id', 'hari', 'jam_mulai', 'jam_selesai')
$erd.Sesi = Draw-ErdTable $g 1370 800 300 'sesi_presensis' @('PK id', 'FK jadwal_id', 'FK guru_id', 'FK kelas_id', 'FK mata_pelajaran_id', 'tanggal', 'token', 'is_active')
$erd.Presensi = Draw-ErdTable $g 1370 1140 300 'presensis' @('PK id', 'FK sesi_presensi_id', 'FK siswa_id', 'status', 'waktu_presensi', 'keterangan')

Draw-PolylineArrow $g @(@(750,230),@(540,230),@(540,500),@(430,500)) $black
Draw-Text $g '1' 720 208 $FontSmall $black
Draw-Text $g '0..1' 445 476 $FontSmall $black
Draw-PolylineArrow $g @(@(1050,230),@(1230,230),@(1230,500),@(1370,500)) $black
Draw-Text $g '1' 1065 208 $FontSmall $black
Draw-Text $g '0..1' 1330 476 $FontSmall $black
Draw-PolylineArrow $g @(@(1050,472),@(1370,472)) $black
Draw-Text $g '1' 1065 448 $FontSmall $black
Draw-Text $g '*' 1348 448 $FontSmall $black
Draw-PolylineArrow $g @(@(900,554),@(900,800)) $black
Draw-Text $g '1' 915 574 $FontSmall $black
Draw-Text $g '*' 915 774 $FontSmall $black
Draw-PolylineArrow $g @(@(280,580),@(280,710),@(720,710),@(720,850),@(750,850)) $black
Draw-Text $g '1' 295 600 $FontSmall $black
Draw-Text $g '*' 728 825 $FontSmall $black
Draw-PolylineArrow $g @(@(430,870),@(750,870)) $black
Draw-Text $g '1' 445 846 $FontSmall $black
Draw-Text $g '*' 728 846 $FontSmall $black
Draw-PolylineArrow $g @(@(1050,900),@(1370,900)) $black
Draw-Text $g '1' 1065 876 $FontSmall $black
Draw-Text $g '*' 1348 876 $FontSmall $black
Draw-PolylineArrow $g @(@(1520,1068),@(1520,1140)) $black
Draw-Text $g '1' 1535 1084 $FontSmall $black
Draw-Text $g '*' 1535 1115 $FontSmall $black
Draw-PolylineArrow $g @(@(1670,500),@(1720,500),@(1720,1250),@(1670,1250)) $black
Draw-Text $g '1' 1682 476 $FontSmall $black
Draw-Text $g '*' 1682 1226 $FontSmall $black

Draw-Text $g 'Kardinalitas utama: User memiliki profil Guru/Siswa. Kelas memiliki banyak Siswa dan Jadwal. Jadwal membentuk banyak Sesi Presensi. Sesi Presensi memiliki banyak Presensi, dan satu siswa hanya boleh satu presensi per sesi.' 80 1415 $FontHead $black 1580
Save-Page $page '08_erd_database_sistem.png'

Write-Host "Diagram PNG berhasil dibuat di $OutputDir"
