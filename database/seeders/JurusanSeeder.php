<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Rekayasa Perangkat Lunak',
            'Teknik Komputer dan Jaringan',
            'Desain Komunikasi Visual',
        ] as $namaJurusan) {
            Jurusan::firstOrCreate([
                'nama_jurusan' => $namaJurusan,
            ]);
        }
    }
}
