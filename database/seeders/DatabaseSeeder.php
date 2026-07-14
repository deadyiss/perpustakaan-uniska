<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── USERS ─────────────────────────────────────────────────
        DB::table('tb_user')->insert([
            [
                'username'     => 'admin',
                'password'     => Hash::make('admin123'),
                'nama_lengkap' => 'Administrator',
                'level'        => 'Admin',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'username'     => 'siti_rahmah',
                'password'     => Hash::make('petugas123'),
                'nama_lengkap' => 'Siti Rahmah',
                'level'        => 'Petugas',
                'created_at'   => now()->subMonths(3),
                'updated_at'   => now(),
            ],
            [
                'username'     => 'muhammad_fikri',
                'password'     => Hash::make('petugas123'),
                'nama_lengkap' => 'Muhammad Fikri',
                'level'        => 'Petugas',
                'created_at'   => now()->subMonths(2),
                'updated_at'   => now(),
            ],
            [
                'username'     => 'nur_hidayah',
                'password'     => Hash::make('petugas123'),
                'nama_lengkap' => 'Nur Hidayah',
                'level'        => 'Petugas',
                'created_at'   => now()->subMonth(),
                'updated_at'   => now(),
            ],
        ]);

        // ── ANGGOTA ───────────────────────────────────────────────
        $anggotas = [
            ['Ahmad Rizky Pratama',   'Jl. Ahmad Yani Km 3 No. 12, Banjarbaru',       '081234560001', '2024-01-05'],
            ['Siti Nuraini',          'Jl. Panglima Batur No. 7, Banjarbaru Utara',   '081234560002', '2024-01-08'],
            ['Muhammad Fadhil',       'Jl. RO Ulin No. 22, Banjarbaru Selatan',       '081234560003', '2024-01-12'],
            ['Rini Wulandari',        'Jl. Karang Anyar No. 5, Banjarbaru',           '081234560004', '2024-01-15'],
            ['Bagas Eko Saputro',     'Jl. A. Yani Km 34 No. 8, Loktabat Utara',     '081234560005', '2024-02-01'],
            ['Dewi Rahmawati',        'Jl. Pangeran Suriansyah No. 14, Banjarbaru',  '081234560006', '2024-02-05'],
            ['Andi Firmansyah',       'Jl. Karang Rejo No. 3, Guntungmanggis',       '081234560007', '2024-02-10'],
            ['Nurul Azizah',          'Jl. Comet Raya No. 9, Banjarbaru Utara',      '081234560008', '2024-02-14'],
            ['Rizal Hidayat',         'Jl. Mawar No. 17, Loktabat Utara',            '081234560009', '2024-02-20'],
            ['Fitri Handayani',       'Jl. Melati No. 4, Komet, Banjarbaru',         '081234560010', '2024-03-01'],
            ['Hendra Kusuma',         'Jl. Wijaya Kusuma No. 11, Loktabat Utara',    '081234560011', '2024-03-05'],
            ['Maya Sari Dewi',        'Jl. Nuri No. 6, Banjarbaru Utara',            '081234560012', '2024-03-10'],
            ['Doni Setiawan',         'Jl. Kaca Piring No. 2, Loktabat Utara',       '081234560013', '2024-03-15'],
            ['Lestari Ningsih',       'Jl. Kebun Karet No. 8, Banjarbaru',           '081234560014', '2024-03-20'],
            ['Wahyu Tri Santoso',     'Jl. Palang Merah No. 19, Loktabat Utara',     '081234560015', '2024-04-01'],
            ['Ayu Puspita Sari',      'Jl. Delima No. 3, Banjarbaru Utara',          '081234560016', '2024-04-05'],
            ['Faisal Rahman',         'Jl. Trikora No. 15, Banjarbaru Selatan',      '081234560017', '2024-04-10'],
            ['Indah Permata',         'Jl. Perjuangan No. 7, Sungai Sipai',          '081234560018', '2024-04-15'],
            ['Yusuf Maulana',         'Jl. Irigasi No. 12, Mentaos, Banjarbaru',     '081234560019', '2024-04-20'],
            ['Putri Amelia',          'Jl. Batas Kota No. 5, Banjarbaru Utara',      '081234560020', '2024-05-01'],
            ['Surya Darma',           'Jl. Kelinci No. 1, Loktabat Utara',           '081234560021', '2024-05-05'],
            ['Rina Septiani',         'Jl. Sekumpul Raya No. 8, Mentaos',            '081234560022', '2024-05-10'],
            ['Budi Santoso',          'Jl. Kayumanis No. 6, Banjarbaru',             '081234560023', '2024-05-15'],
            ['Nanda Putri',           'Jl. Kembang Bakung No. 3, Loktabat Utara',    '081234560024', '2024-05-20'],
            ['Irwan Hadi',            'Jl. Yudhistira No. 9, Loktabat Utara',        '081234560025', '2024-06-01'],
            ['Sri Wahyuni',           'Jl. Basuki Rahmat No. 14, Banjarbaru',        '081234560026', '2024-06-05'],
            ['Agus Priyanto',         'Jl. Karang So No. 2, Loktabat Utara',         '081234560027', '2024-06-10'],
            ['Mira Anggraeni',        'Jl. Mahakam No. 7, Loktabat Utara',           '081234560028', '2024-06-15'],
            ['Gilang Ramadhan',       'Jl. Kutilang No. 5, Banjarbaru Utara',        '081234560029', '2024-06-20'],
            ['Tika Rahmadani',        'Jl. Perambaian No. 3, Guntung Paikat',        '081234560030', '2024-07-01'],
        ];

        foreach ($anggotas as $a) {
            DB::table('tb_anggota')->insert([
                'nama'       => $a[0],
                'alamat'     => $a[1],
                'no_hp'      => $a[2],
                'tgl_daftar' => $a[3],
                'created_at' => Carbon::parse($a[3]),
                'updated_at' => Carbon::parse($a[3]),
            ]);
        }

        // ── BUKU ──────────────────────────────────────────────────
        $bukus = [
            // Pemrograman
            ['Pemrograman Java Dasar',                 'Andi Setiawan',       'Penerbit Informatika',     2022, 3],
            ['Algoritma dan Struktur Data',            'Budi Raharjo',        'Penerbit Maxikom',         2021, 2],
            ['Basis Data MySQL',                       'Citra Dewi',          'Penerbit Elex Media',      2023, 1],
            ['Pemrograman Web dengan PHP',             'Hendra Kusuma',       'Penerbit Andi',            2022, 4],
            ['Python untuk Pemula',                    'Rini Wulandari',      'Penerbit Informatika',     2023, 3],
            ['Belajar Laravel Framework',              'Wahyu Santoso',       'Penerbit Elex Media',      2023, 2],
            ['JavaScript Modern ES6+',                 'Agus Priyanto',       'Penerbit Maxikom',         2022, 2],
            ['Pemrograman Android dengan Kotlin',      'Deni Firmansyah',     'Penerbit Andi',            2023, 1],
            ['Machine Learning dengan Python',         'Dr. Siti Rahayu',     'Penerbit Informatika',     2023, 2],
            ['Docker dan Kubernetes',                  'Muhammad Fadhil',     'Penerbit Elex Media',      2022, 1],
            // Jaringan & Keamanan
            ['Jaringan Komputer Modern',               'Irwan Setiawan',      'Penerbit Graha Ilmu',      2021, 3],
            ['Keamanan Sistem Informasi',              'Dr. Bambang Riyanto', 'Penerbit Andi',            2022, 2],
            ['Mikrotik untuk Pemula',                  'Surya Darma',         'Penerbit Informatika',     2021, 4],
            ['Cloud Computing AWS',                    'Rizal Hidayat',       'Penerbit Elex Media',      2023, 1],
            ['Ethical Hacking',                        'Faisal Rahman',       'Penerbit Maxikom',         2022, 2],
            // Sistem Informasi
            ['Analisis dan Perancangan Sistem',        'Prof. Hartono',       'Penerbit BPFE',            2020, 3],
            ['Sistem Informasi Manajemen',             'Dr. Kadir',           'Penerbit Andi',            2021, 2],
            ['Rekayasa Perangkat Lunak',               'Roger Pressman',      'Penerbit Andi',            2019, 1],
            ['Manajemen Proyek Teknologi Informasi',   'Budi Sutedjo',        'Penerbit Graha Ilmu',      2020, 2],
            ['Basis Data Lanjutan',                    'Rini Agustina',       'Penerbit Informatika',     2022, 3],
            // Matematika & Statistik
            ['Matematika Diskrit',                     'Prof. Rinaldi Munir', 'Penerbit Informatika',     2020, 4],
            ['Statistika untuk Informatika',           'Dr. Supriyanto',      'Penerbit BPFE',            2021, 2],
            ['Kalkulus untuk Teknik',                  'E.J. Purcell',        'Penerbit Erlangga',        2019, 3],
            ['Aljabar Linear',                         'Gilbert Strang',      'Penerbit Erlangga',        2020, 1],
            ['Riset Operasi',                          'Hamdy Taha',          'Penerbit Erlangga',        2021, 2],
            // Umum & Pengembangan Diri
            ['Metodologi Penelitian',                  'Sugiyono',            'Penerbit Alfabeta',        2020, 5],
            ['Kecerdasan Buatan',                      'Dr. Sri Kusumadewi',  'Penerbit Graha Ilmu',      2021, 3],
            ['Internet of Things',                     'Yudha Saintika',      'Penerbit Informatika',     2023, 2],
            ['Data Mining',                            'Dr. Eko Prasetyo',    'Penerbit Andi',            2022, 2],
            ['Pengolahan Citra Digital',               'Dr. Putra',           'Penerbit Andi',            2021, 1],
            // Tambahan
            ['Pemrograman C++ Modern',                 'Bjarne Stroustrup',   'Penerbit Erlangga',        2020, 2],
            ['Komputer dan Masyarakat',                'Dr. Wahyudi',         'Penerbit Graha Ilmu',      2021, 3],
            ['E-Commerce',                             'Dr. Suyanto',         'Penerbit Informatika',     2022, 2],
            ['Kriptografi',                            'Dr. Rinaldi Munir',   'Penerbit Informatika',     2021, 1],
            ['Pemrograman Mobile Flutter',             'Ahmad Fauzi',         'Penerbit Elex Media',      2023, 2],
        ];

        foreach ($bukus as $b) {
            DB::table('tb_buku')->insert([
                'judul'         => $b[0],
                'pengarang'     => $b[1],
                'penerbit'      => $b[2],
                'tahun_terbit'  => $b[3],
                'stok'          => $b[4],
                'status_pinjam' => 'Tersedia',
                'id_anggota'    => null,
                'tgl_pinjam'    => null,
                'tgl_kembali'   => null,
                'created_at'    => now()->subMonths(rand(1, 6)),
                'updated_at'    => now(),
            ]);
        }

        // ── SIMULASI PEMINJAMAN ───────────────────────────────────
        // Buku yang sedang dipinjam (aktif)
        $peminjamanAktif = [
            // [id_buku, id_anggota, tgl_pinjam] — tgl_pinjam < 7 hari = normal
            [1,  3,  now()->subDays(2)->toDateString()],
            [4,  7,  now()->subDays(4)->toDateString()],
            [6,  12, now()->subDays(1)->toDateString()],
            [9,  18, now()->subDays(3)->toDateString()],
            [11, 22, now()->subDays(5)->toDateString()],
            [16, 5,  now()->subDays(2)->toDateString()],
            [21, 9,  now()->subDays(6)->toDateString()],
            [26, 14, now()->subDays(1)->toDateString()],
            [30, 28, now()->subDays(4)->toDateString()],
            // Terlambat (> 7 hari)
            [2,  1,  now()->subDays(10)->toDateString()],
            [7,  15, now()->subDays(14)->toDateString()],
            [13, 20, now()->subDays(9)->toDateString()],
            [19, 25, now()->subDays(12)->toDateString()],
            [33, 29, now()->subDays(8)->toDateString()],
        ];

        foreach ($peminjamanAktif as $p) {
            DB::table('tb_buku')->where('id_buku', $p[0])->update([
                'status_pinjam' => 'Dipinjam',
                'id_anggota'    => $p[1],
                'tgl_pinjam'    => $p[2],
                'tgl_kembali'   => null,
                'stok'          => DB::raw('stok - 1'),
                'updated_at'    => Carbon::parse($p[2]),
            ]);
        }

        // Buku yang sudah pernah dipinjam lalu dikembalikan
        // (untuk mengisi data chart tren peminjaman per bulan)
        $riwayat = [
            [3,  6,  now()->subMonths(5)->subDays(3)->toDateString(), now()->subMonths(5)->addDays(4)->toDateString()],
            [5,  2,  now()->subMonths(5)->subDays(1)->toDateString(), now()->subMonths(5)->addDays(6)->toDateString()],
            [8,  10, now()->subMonths(4)->subDays(5)->toDateString(), now()->subMonths(4)->addDays(3)->toDateString()],
            [10, 4,  now()->subMonths(4)->subDays(2)->toDateString(), now()->subMonths(4)->addDays(7)->toDateString()],
            [12, 8,  now()->subMonths(4)->subDays(4)->toDateString(), now()->subMonths(4)->addDays(5)->toDateString()],
            [14, 11, now()->subMonths(3)->subDays(6)->toDateString(), now()->subMonths(3)->addDays(4)->toDateString()],
            [15, 16, now()->subMonths(3)->subDays(3)->toDateString(), now()->subMonths(3)->addDays(6)->toDateString()],
            [17, 13, now()->subMonths(3)->subDays(1)->toDateString(), now()->subMonths(3)->addDays(5)->toDateString()],
            [18, 19, now()->subMonths(2)->subDays(4)->toDateString(), now()->subMonths(2)->addDays(3)->toDateString()],
            [20, 23, now()->subMonths(2)->subDays(2)->toDateString(), now()->subMonths(2)->addDays(6)->toDateString()],
            [22, 17, now()->subMonths(2)->subDays(5)->toDateString(), now()->subMonths(2)->addDays(4)->toDateString()],
            [23, 21, now()->subMonths(1)->subDays(6)->toDateString(), now()->subMonths(1)->addDays(5)->toDateString()],
            [24, 24, now()->subMonths(1)->subDays(3)->toDateString(), now()->subMonths(1)->addDays(7)->toDateString()],
            [25, 26, now()->subMonths(1)->subDays(1)->toDateString(), now()->subMonths(1)->addDays(4)->toDateString()],
            [27, 27, now()->subDays(20)->toDateString(),              now()->subDays(13)->toDateString()],
            [28, 30, now()->subDays(18)->toDateString(),              now()->subDays(11)->toDateString()],
            [29, 2,  now()->subDays(15)->toDateString(),              now()->subDays(8)->toDateString()],
            [31, 6,  now()->subDays(12)->toDateString(),              now()->subDays(5)->toDateString()],
            [32, 10, now()->subDays(10)->toDateString(),              now()->subDays(3)->toDateString()],
            [34, 16, now()->subDays(8)->toDateString(),               now()->subDays(1)->toDateString()],
        ];

        foreach ($riwayat as $r) {
            DB::table('tb_buku')->where('id_buku', $r[0])->update([
                'status_pinjam' => 'Tersedia',
                'id_anggota'    => null,
                'tgl_pinjam'    => $r[2],
                'tgl_kembali'   => $r[3],
                'updated_at'    => Carbon::parse($r[3]),
            ]);
        }
    }
}
