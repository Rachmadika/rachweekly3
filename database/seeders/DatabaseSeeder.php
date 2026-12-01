<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            ['name' => 'Rachmadika', 'email' => 'rachmadika@rachti.test'],
            ['name' => 'Nadia Puspita', 'email' => 'nadia.puspita@rachti.test'],
            ['name' => 'Fajar Ramadhan', 'email' => 'fajar.ramadhan@rachti.test'],
            ['name' => 'Salsabila Putri', 'email' => 'salsabila.putri@rachti.test'],
            ['name' => 'Yoga Pratama', 'email' => 'yoga.pratama@rachti.test'],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                ]
            );
        }

        $beritas = [
            [
                'judul' => 'Kampus Hijau Menggelar Pekan Inovasi Teknologi 2026',
                'slug' => 'kampus-hijau-pekan-inovasi-teknologi-2026',
                'penulis' => 'Rachmadika',
                'konten' => 'Program Studi Teknologi Informasi kembali menggelar Pekan Inovasi Teknologi 2026. Kegiatan ini menampilkan puluhan karya mahasiswa mulai dari aplikasi mobile, sistem informasi desa, hingga prototipe perangkat pintar berbasis Internet of Things. Pengunjung dapat mencoba langsung setiap karya dan berdiskusi dengan tim pengembang di stan pameran yang tersedia.',
            ],
            [
                'judul' => 'Mahasiswa Teknologi Informasi Kembangkan Aplikasi Bank Sampah',
                'slug' => 'mahasiswa-teknologi-informasi-aplikasi-bank-sampah',
                'penulis' => 'Nadia Puspita',
                'konten' => 'Tim mahasiswa Teknologi Informasi mengembangkan aplikasi Bank Sampah Digital untuk membantu warga mencatat setoran sampah secara transparan. Aplikasi ini menyediakan fitur pencatatan berat sampah, saldo tabungan, dan laporan bulanan yang dapat diakses melalui ponsel. Uji coba perdana dilakukan di lingkungan kampus dan mendapat respons positif dari pengelola bank sampah setempat.',
            ],
            [
                'judul' => 'Workshop Keamanan Siber untuk Mahasiswa Baru',
                'slug' => 'workshop-keamanan-siber-mahasiswa-baru',
                'penulis' => 'Fajar Ramadhan',
                'konten' => 'Laboratorium Jaringan Komputer mengadakan workshop keamanan siber bagi mahasiswa baru. Materi yang dibahas meliputi pengelolaan kata sandi, pengenalan phishing, serta praktik dasar pengamanan perangkat pribadi. Peserta juga diajak menyelesaikan studi kasus sederhana untuk meningkatkan kesadaran terhadap ancaman digital.',
            ],
            [
                'judul' => 'Tim Robotik Meraih Juara Nasional',
                'slug' => 'tim-robotik-meraih-juara-nasional',
                'penulis' => 'Salsabila Putri',
                'konten' => 'Tim Robotik kampus berhasil meraih juara pertama dalam kompetisi robot line follower tingkat nasional. Kemenangan ini diraih setelah melalui persiapan intensif selama tiga bulan, mulai dari perancangan sensor hingga penyempurnaan algoritma kendali. Prestasi tersebut diharapkan menjadi motivasi bagi mahasiswa lain untuk terus berkarya.',
            ],
            [
                'judul' => 'Perpustakaan Digital Hadirkan Ribuan Koleksi Baru',
                'slug' => 'perpustakaan-digital-hadirkan-ribuan-koleksi-baru',
                'penulis' => 'Yoga Pratama',
                'konten' => 'Perpustakaan kampus memperkenalkan layanan perpustakaan digital dengan ribuan koleksi buku, jurnal, dan modul pembelajaran. Mahasiswa dapat mengakses koleksi tersebut kapan saja melalui akun tunggal yang terhubung dengan sistem akademik. Layanan ini juga dilengkapi fitur pencarian, penanda bacaan, dan riwayat peminjaman.',
            ],
            [
                'judul' => 'Program Magang Industri Dibuka untuk Semester Ganjil',
                'slug' => 'program-magang-industri-semester-ganjil',
                'penulis' => 'Rachmadika',
                'konten' => 'Program magang industri untuk semester ganjil resmi dibuka bagi mahasiswa tingkat akhir. Sebanyak dua puluh perusahaan teknologi menjadi mitra dalam program ini, mulai dari startup hingga perusahaan pengembang perangkat lunak skala nasional. Mahasiswa dapat mendaftar melalui portal karier kampus dan mengikuti proses seleksi sesuai jadwal yang ditetapkan.',
            ],
            [
                'judul' => 'Kolaborasi Dosen dan Mahasiswa dalam Proyek Smart Campus',
                'slug' => 'kolaborasi-dosen-mahasiswa-proyek-smart-campus',
                'penulis' => 'Nadia Puspita',
                'konten' => 'Dosen dan mahasiswa berkolaborasi dalam proyek Smart Campus untuk meningkatkan efisiensi layanan kampus. Proyek ini mencakup pemantauan ruang kelas, pengelolaan jadwal, dan sistem pelaporan fasilitas berbasis web. Hasil pengembangan akan diuji secara bertahap di beberapa gedung sebelum diterapkan secara menyeluruh.',
            ],
            [
                'judul' => 'Seminar Karier Meniti Jejak di Dunia Data',
                'slug' => 'seminar-karier-meniti-jejak-dunia-data',
                'penulis' => 'Fajar Ramadhan',
                'konten' => 'Seminar karier bertema Meniti Jejak di Dunia Data menghadirkan praktisi dari industri teknologi. Pembicara membahas peluang karier sebagai data analyst, data engineer, dan machine learning engineer, termasuk keterampilan yang perlu dipersiapkan. Sesi tanya jawab berlangsung interaktif dengan antusiasme peserta yang tinggi.',
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::firstOrCreate(
                ['slug' => $berita['slug']],
                [
                    'judul' => $berita['judul'],
                    'penulis' => $berita['penulis'],
                    'konten' => $berita['konten'],
                ]
            );
        }

        $this->call([
            MahasiswaSeeder::class,
        ]);
    }
}
