<?php

namespace Database\\Seeders;

use App\\Models\\Absensi;
use App\\Models\\Jurnal;
use App\\Models\\Siswa;
use Carbon\\Carbon;
use Illuminate\\Database\\Seeder;

class DemoSiswaSeeder extends Seeder
{
    /**
     * Mengisi data demo presensi dan jurnal untuk SISWA YANG SUDAH ADA.
     * Tidak membuat user/siswa baru dan tidak menghapus data lama.
     * Data dibuat untuk 5 hari kerja sebelumnya, sehingga siswa tetap
     * bisa mengisi presensi dan jurnal untuk hari ini.
     */
    public function run(): void
    {
        $siswaList = Siswa::all();

        if ($siswaList->isEmpty()) {
            $this->command?->warn('Belum ada data siswa di tabel siswas. Seeder demo dilewati.');
            return;
        }

        $contohKegiatan = [
            [
                'judul' => 'Pengenalan dan Persiapan Kegiatan PKL',
                'kegiatan' => 'Mengikuti pengarahan pembimbing, memahami alur kerja, serta menyiapkan kebutuhan kegiatan praktik kerja.',
                'keterangan' => 'Kegiatan berjalan dengan baik dan mendapat arahan dari pembimbing.',
            ],
            [
                'judul' => 'Mempelajari Sistem dan Database',
                'kegiatan' => 'Mempelajari struktur database, relasi tabel, serta alur pengelolaan data pada sistem yang digunakan.',
                'keterangan' => 'Memahami struktur dasar dan mencatat bagian yang perlu dipelajari lebih lanjut.',
            ],
            [
                'judul' => 'Pengembangan Fitur Aplikasi',
                'kegiatan' => 'Membantu pengembangan fitur aplikasi, melakukan penyesuaian tampilan, dan mempelajari proses backend.',
                'keterangan' => 'Fitur dikerjakan sesuai arahan pembimbing.',
            ],
            [
                'judul' => 'Pengujian dan Perbaikan',
                'kegiatan' => 'Melakukan pengujian fitur, memeriksa hasil input data, dan memperbaiki bagian yang belum berjalan sesuai kebutuhan.',
                'keterangan' => 'Hasil pengujian dicatat untuk bahan evaluasi.',
            ],
            [
                'judul' => 'Dokumentasi Kegiatan PKL',
                'kegiatan' => 'Merapikan hasil pekerjaan, memperbarui dokumentasi, dan menyampaikan progres kegiatan kepada pembimbing.',
                'keterangan' => 'Progres kegiatan telah diperiksa bersama pembimbing.',
            ],
        ];

        foreach ($siswaList as $siswa) {
            $tanggal = Carbon::today()->subDay();
            $hariKerjaTerisi = 0;
            $indexKegiatan = 0;

            while ($hariKerjaTerisi < 5) {
                if ($tanggal->isWeekday()) {
                    Absensi::firstOrCreate(
                        [
                            'siswa_id' => $siswa->id,
                            'tanggal' => $tanggal->toDateString(),
                        ],
                        [
                            'status' => 'Hadir',
                            'keterangan' => 'Data dummy presensi untuk pengujian sistem.',
                            'latitude' => null,
                            'longitude' => null,
                        ]
                    );

                    $kegiatan = $contohKegiatan[$indexKegiatan % count($contohKegiatan)];

                    Jurnal::firstOrCreate(
                        [
                            'siswa_id' => $siswa->id,
                            'tanggal' => $tanggal->toDateString(),
                            'judul' => $kegiatan['judul'],
                        ],
                        [
                            'kegiatan' => $kegiatan['kegiatan'],
                            'keterangan' => $kegiatan['keterangan'],
                            'image' => null,
                        ]
                    );

                    $hariKerjaTerisi++;
                    $indexKegiatan++;
                }

                $tanggal->subDay();
            }
        }

        $this->command?->info('Data dummy presensi dan jurnal berhasil ditambahkan untuk '.$siswaList->count().' siswa yang sudah terdaftar.');
    }
}
