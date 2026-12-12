<?php

namespace Database\Seeders;

use App\Models\WaterSource;
use Illuminate\Database\Seeder;

class WaterSourceSeeder extends Seeder
{
    public function run(): void
    {
        $desa = 'Desa Ampekale';
        $kab  = 'Maros';

        // Nama, dusun, jarak, status = dari wireframe.
        // Patokan Mata Air A = dari wireframe; 4 lainnya CONTOH, ganti dgn data lapangan.
        // [nama, tipe, dusun, jarak_m, patokan, status]
        $sources = [
            ['Mata Air A', 'mata_air', 'Dusun Lalang Tedong',      800,  'Sebelah timur masjid dusun, jalan setapak masuk 100 m', 'aktif'],
            ['Sumur D',    'sumur',    'Dusun Mangara Bombang',    1800, 'Samping balai dusun, dekat pertigaan jalan utama',       'aktif'],
            ['Sumur B',    'sumur',    'Dusun Binaga Sangkara',    1200, 'Belakang SD dusun, sebelah kanan jalan desa',            'keruh'],
            ['Sungai C',   'sungai',   'Dusun Padaria',            1500, 'Dekat jembatan kecil, ikuti jalan tani ke arah sawah',   'mengering'],
            ['Belik E',    'belik',    'Perbatasan Dusun Padaria', 2000, 'Di bawah pohon besar, perbatasan dusun, jalan menanjak', 'mengering'],
        ];

        foreach ($sources as [$name, $type, $dusun, $dist, $landmark, $status]) {
            WaterSource::updateOrCreate(
                ['name' => $name, 'dusun' => $dusun],
                [
                    'type' => $type,
                    'desa' => $desa,
                    'kabupaten' => $kab,
                    'distance_m' => $dist,
                    'landmark' => $landmark,
                    'status' => $status,
                    'status_updated_at' => now(),
                ]
            );
        }
    }
}
