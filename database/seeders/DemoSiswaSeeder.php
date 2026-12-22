<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSiswaSeeder extends Seeder
{
    /**
     * Membuat akun siswa dummy agar fitur presensi dan jurnal bisa diuji.
     * Tidak menghapus atau menimpa akun siswa yang sudah ada.
     */
    public function run(): void
    {
        $sekolah = Sekolah::firstOrCreate(
            ['nama_sekolah' => 'SMK Muhammadiyah 6 Rogojampi'],
            ['alamat' => 'Rogojampi, Banyuwangi, Jawa Timur']
        );
        $jurusan = Jurusan::firstOrCreate(['nama_jurusan' => 'Rekayasa Perangkat Lunak']);
        $kelas = Kelas::firstOrCreate(['nama_kelas' => '12']);

        $siswaDummy = [
            ['nama' => 'Alya Putri', 'email' => 'alya.demo@sistem-pkl.test', 'nisn' => '9000000001', 'jk' => 'Perempuan'],
            ['nama' => 'Rizky Pratama', 'email' => 'rizky.demo@sistem-pkl.test', 'nisn' => '9000000002', 'jk' => 'Laki-laki'],
            ['nama' => 'Nadia Safitri', 'email' => 'nadia.demo@sistem-pkl.test', 'nisn' => '9000000003', 'jk' => 'Perempuan'],
            ['nama' => 'Fajar Ramadhan', 'email' => 'fajar.demo@sistem-pkl.test', 'nisn' => '9000000004', 'jk' => 'Laki-laki'],
            ['nama' => 'Dinda Maharani', 'email' => 'dinda.demo@sistem-pkl.test', 'nisn' => '9000000005', 'jk' => 'Perempuan'],
        ];

        foreach ($siswaDummy as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'nama_akun' => $data['nama'],
                    'password' => Hash::make('DemoPKL123!'),
                    'role' => 'siswa',
                    'status' => 'approved',
                ]
            );

            Siswa::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'sekolah_id' => $sekolah->id,
                    'jurusan_id' => $jurusan->id,
                    'kelas_id' => $kelas->id,
                    'nama_lengkap' => $data['nama'],
                    'tempat_lahir' => 'Banyuwangi',
                    'nisn' => $data['nisn'],
                    'tanggal_lahir' => '2008-01-01',
                    'jenis_kelamin' => $data['jk'],
                    'no_telepon' => '08000000000',
                    'guru_id' => null,
                    'tanggal_mulai_pkl' => today()->toDateString(),
                    'tanggal_selesai_pkl' => today()->addMonths(3)->toDateString(),
                ]
            );
        }
    }
}
