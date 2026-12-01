<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $mahasiswas = [
            [
                'nama' => 'Rachmadika',
                'nim' => 13242520055,
                'prodi' => 'Teknologi Informasi',
                'email' => 'rachmadika@rachti.test',
                'nohp' => 6281234567890,
                'foto' => 'images/mahasiswa/rachmadika.jpg',
            ],
            [
                'nama' => 'Alya Kusuma Wardani',
                'nim' => 13242520056,
                'prodi' => 'Sistem Informasi',
                'email' => 'alya.kusuma@rachti.test',
                'nohp' => 6281234567891,
                'foto' => 'images/mahasiswa/alya-kusuma.jpg',
            ],
            [
                'nama' => 'Bima Arya Saputra',
                'nim' => 13242520057,
                'prodi' => 'Teknik Komputer',
                'email' => 'bima.arya@rachti.test',
                'nohp' => 6281234567892,
                'foto' => 'images/mahasiswa/bima-arya.jpg',
            ],
            [
                'nama' => 'Citra Lestari',
                'nim' => 13242520058,
                'prodi' => 'Teknologi Informasi',
                'email' => 'citra.lestari@rachti.test',
                'nohp' => 6281234567893,
                'foto' => 'images/mahasiswa/citra-lestari.jpg',
            ],
            [
                'nama' => 'Dimas Prakoso',
                'nim' => 13242520059,
                'prodi' => 'Sistem Informasi',
                'email' => 'dimas.prakoso@rachti.test',
                'nohp' => 6281234567894,
                'foto' => 'images/mahasiswa/dimas-prakoso.jpg',
            ],
            [
                'nama' => 'Eka Nur Fadilah',
                'nim' => 13242520060,
                'prodi' => 'Teknik Komputer',
                'email' => 'eka.nur@rachti.test',
                'nohp' => 6281234567895,
                'foto' => 'images/mahasiswa/eka-nur.jpg',
            ],
        ];

        foreach ($mahasiswas as $mahasiswa) {
            Mahasiswa::firstOrCreate(
                ['nim' => $mahasiswa['nim']],
                [
                    'nama' => $mahasiswa['nama'],
                    'prodi' => $mahasiswa['prodi'],
                    'email' => $mahasiswa['email'],
                    'nohp' => $mahasiswa['nohp'],
                    'foto' => $mahasiswa['foto'],
                ]
            );
        }
    }
}
