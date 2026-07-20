<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private const DOMAIN = '@sman1mranggen.sch.id';

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        User::updateOrCreate(
            ['email' => 'admin@sman1mranggen.sch.id'],
            [
                'name' => 'Admin Presensi',
                'password' => $password,
                'role' => 'admin',
                'is_active' => true,
            ],
        );

        $mapels = $this->seedMataPelajaran();
        $gurus = $this->seedGuru($password, $mapels);
        $kelasList = $this->seedKelas($gurus);
        $this->seedSiswa($password, $kelasList);
        $this->seedJadwal($kelasList, $mapels, $gurus);
    }

    /**
     * @return array<string, MataPelajaran>
     */
    private function seedMataPelajaran(): array
    {
        $data = [
            ['kode' => 'MTK', 'nama' => 'Matematika'],
            ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia'],
            ['kode' => 'BIG', 'nama' => 'Bahasa Inggris'],
            ['kode' => 'BJW', 'nama' => 'Bahasa Jawa'],
            ['kode' => 'FIS', 'nama' => 'Fisika'],
            ['kode' => 'KIM', 'nama' => 'Kimia'],
            ['kode' => 'BIO', 'nama' => 'Biologi'],
            ['kode' => 'SEJ', 'nama' => 'Sejarah'],
            ['kode' => 'GEO', 'nama' => 'Geografi'],
            ['kode' => 'EKO', 'nama' => 'Ekonomi'],
            ['kode' => 'SOS', 'nama' => 'Sosiologi'],
            ['kode' => 'PAI', 'nama' => 'Pendidikan Agama'],
            ['kode' => 'PPKN', 'nama' => 'Pendidikan Pancasila'],
            ['kode' => 'PJOK', 'nama' => 'PJOK'],
            ['kode' => 'SBD', 'nama' => 'Seni Budaya'],
            ['kode' => 'INF', 'nama' => 'Informatika'],
            ['kode' => 'KKA', 'nama' => 'KKA'],
            ['kode' => 'BK', 'nama' => 'BK'],
            ['kode' => 'PKWU', 'nama' => 'Prakarya & Kewirausahaan'],
        ];

        $mapels = [];
        foreach ($data as $item) {
            $mapels[$item['kode']] = MataPelajaran::updateOrCreate(
                ['kode' => $item['kode']],
                ['nama' => $item['nama']],
            );
        }

        return $mapels;
    }

    /**
     * @return array<string, Guru>
     */
    private function seedGuru(string $password, array $mapels): array
    {
        $items = $this->jadwalAsliItems();
        $names = collect($items)
            ->pluck('guru_nama')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $gurus = [];
        $counter = 1;
        foreach ($names as $nama) {
            $user = User::updateOrCreate(
                ['email' => $this->emailFromName($nama)],
                [
                    'name' => $nama,
                    'password' => $password,
                    'role' => 'guru',
                    'is_active' => true,
                ],
            );

            $gurus[$nama] = Guru::updateOrCreate(
                ['nip' => '1980'.str_pad((string) $counter, 14, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'nama' => $nama,
                    'tanggal_lahir' => now()->subYears(30 + ($counter % 20))->subDays($counter * 11)->toDateString(),
                    'jenis_kelamin' => null,
                    'no_hp' => '0812'.str_pad((string) $counter, 8, '0', STR_PAD_LEFT),
                    'alamat' => 'Mranggen, Demak',
                ],
            );

            $counter++;
        }

        return $gurus;
    }

    /**
     * @param  array<string, Guru>  $gurus
     * @return array<int, Kelas>
     */
    private function seedKelas(array $gurus): array
    {
        $kelasList = [];
        $tingkatList = ['X', 'XI', 'XII'];
        $waliKelas = [
            'X 1' => 'ERAWATI, S.Pd.',
            'X 2' => 'TRI HENI AGUSTINA, S.Kom.',
            'X 3' => 'NUR ROHMAH, S.Pd.',
            'X 4' => 'MARLINA ERMIATI, S.Pd.',
            'X 5' => 'SRI NUR AENI, S.Pd.',
            'X 6' => 'M. MASRURI, S.PdI.',
            'X 7' => 'AGUSTIN SUMARLINA, S.Pd.',
            'X 8' => 'SUPARNO, S.E.',
            'X 9' => 'ARIS NURWANTO, S.Pd.',
            'X 10' => 'ARI SUPRIHATININGSIH, S.Pd., M.Pd.',
            'XI 1' => 'MUCHLAS, S.S',
            'XI 2' => 'ROSSY CHANDRA HERANATA, S.Pd',
            'XI 3' => 'BHARA MADA OKTAVIARDI, S.Pd.',
            'XI 4' => 'MAGFIROH, S.PdI.',
            'XI 5' => 'ANGGRAETA WEKO H., S.Pd.',
            'XI 6' => 'RIFKI MUSLIM, S.Pd.',
            'XI 7' => 'PITAYANI, S.Pd.',
            'XI 8' => 'LATRIANINGSIH, S.Pd.',
            'XI 9' => 'PUJO KUSWORO, S.Pd',
            'XI 10' => 'SITI NUR ISMA, S.Pd.',
            'XII 1' => 'MOCH ABU CHOIR, S.Kom',
            'XII 2' => 'SARWATUN NISA, S.Pd.',
            'XII 3' => 'SELVIA ARRAUDHATUN N., S.Pd.',
            'XII 4' => 'BURHANUDIN K., S.Pd.',
            'XII 5' => 'DIAN NURHIDAYATI, S.Pd.',
            'XII 6' => 'DIDIK SUKOCO, S.Pd',
            'XII 7' => 'SULISTYOWATI, S.Kom',
            'XII 8' => 'SUPRIYADI, S.Pd.',
            'XII 9' => 'DINA KURNIAWATI, S.Pd.',
            'XII 10' => 'DIANA NILAWATI, S.Pd.',
        ];

        foreach ($tingkatList as $tingkat) {
            for ($nomor = 1; $nomor <= 10; $nomor++) {
                $namaKelas = "{$tingkat} {$nomor}";
                $kelasList[] = Kelas::updateOrCreate(
                    ['nama' => $namaKelas],
                    [
                        'tingkat' => $tingkat,
                        'jurusan' => null,
                        'wali_kelas' => $waliKelas[$namaKelas],
                    ],
                );
            }
        }

        return $kelasList;
    }

    /**
     * @param  array<int, Kelas>  $kelasList
     */
    private function seedSiswa(string $password, array $kelasList): void
    {
        $firstNames = [
            'Alya', 'Rafi', 'Nabila', 'Dimas', 'Putri', 'Fajar', 'Zahra', 'Rizky', 'Salsa', 'Bagas',
            'Keyla', 'Farhan', 'Nayla', 'Ardi', 'Tiara', 'Rehan', 'Citra', 'Ilham', 'Anisa', 'Yoga',
            'Rania', 'Galih', 'Mira', 'Iqbal', 'Vina', 'Aditya', 'Laras', 'Taufik', 'Nisa', 'Bayu',
        ];
        $lastNames = [
            'Putri', 'Pratama', 'Lestari', 'Saputra', 'Ramadhani', 'Firmansyah', 'Azzahra', 'Maulana', 'Permata', 'Nugroho',
            'Kusuma', 'Wijaya', 'Anggraini', 'Hidayat', 'Safitri', 'Setiawan', 'Wulandari', 'Kurniawan', 'Salsabila', 'Pangestu',
            'Amelia', 'Rahman', 'Febriani', 'Hakim', 'Melati', 'Saputri', 'Oktaviani', 'Prakoso', 'Utami', 'Pradana',
        ];

        $nisCounter = 2026001;
        $nameIndex = 0;
        foreach ($kelasList as $kelas) {
            for ($i = 1; $i <= 5; $i++) {
                $nama = $firstNames[$nameIndex % count($firstNames)].' '.$lastNames[($nameIndex + $i) % count($lastNames)];

                Siswa::updateOrCreate(
                    ['nis' => (string) $nisCounter],
                    [
                        'user_id' => null,
                        'kelas_id' => $kelas->id,
                        'nisn' => '00'.$nisCounter,
                        'nama' => $nama,
                        'tanggal_lahir' => now()->subYears(16 + ($nameIndex % 3))->subDays($nameIndex * 17)->toDateString(),
                        'registered_at' => null,
                        'jenis_kelamin' => $nameIndex % 2 === 0 ? 'Perempuan' : 'Laki-laki',
                        'no_hp' => '0857'.str_pad((string) ($nisCounter - 2026000), 8, '0', STR_PAD_LEFT),
                        'alamat' => 'Mranggen, Demak',
                    ],
                );

                $nisCounter++;
                $nameIndex++;
            }
        }
    }

    /**
     * @param  array<int, Kelas>  $kelasList
     * @param  array<string, MataPelajaran>  $mapels
     * @param  array<string, Guru>  $gurus
     */
    private function seedJadwal(array $kelasList, array $mapels, array $gurus): void
    {
        $kelasByName = collect($kelasList)->keyBy('nama');
        $items = $this->jadwalAsliItems();

        Jadwal::query()
            ->whereDoesntHave('sesiPresensis')
            ->delete();

        foreach ($items as $item) {
            $kelas = $kelasByName[$item['kelas']] ?? null;
            $kodeMapel = $item['kode_mapel'];
            $guruNama = $item['guru_nama'];

            if (! $kelas || ! isset($mapels[$kodeMapel], $gurus[$guruNama])) {
                continue;
            }

            Jadwal::updateOrCreate(
                [
                    'kelas_id' => $kelas->id,
                    'hari' => $item['hari'],
                    'jam_mulai' => $item['jam_mulai'],
                ],
                [
                    'guru_id' => $gurus[$guruNama]->id,
                    'mata_pelajaran_id' => $mapels[$kodeMapel]->id,
                    'jam_selesai' => $item['jam_selesai'],
                ],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function jadwalAsliItems(): array
    {
        $path = database_path('seeders/data/jadwal_asli.json');

        if (! file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    }

    private function emailFromName(string $name): string
    {
        return Str::of($name)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '.')
            ->trim('.')
            ->append(self::DOMAIN)
            ->toString();
    }

}
