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

        // Nama, dusun, jarak, status, waktu update = dari wireframe.
        // Patokan & antrean Mata Air A = dari wireframe; patokan 4 titik lain CONTOH, ganti dgn data lapangan.
        // latitude/longitude: koordinat PERKIRAAN sekitar Desa Ampekale, akan diperbarui setelah survei lapangan.
        // [nama, tipe, dusun, jarak_m, patokan, antrean, status, menit_lalu, lat, lng]
        $sources = [
            ['Mata Air A', 'mata_air', 'Dusun Lalang Tedong',      800,  'Sebelah timur masjid dusun, jalan setapak masuk 100 m', 'Sepi (± 5 menit)', 'aktif',     15, -4.9612340, 119.5512340],
            ['Sumur D',    'sumur',    'Dusun Mangara Bombang',    1800, 'Samping balai dusun, dekat pertigaan jalan utama',       null,               'aktif',     55, -4.9648100, 119.5584200],
            ['Sumur B',    'sumur',    'Dusun Binaga Sangkara',    1200, 'Belakang SD dusun, sebelah kanan jalan desa',            null,               'keruh',     40, -4.9631000, 119.5498000],
            ['Sungai C',   'sungai',   'Dusun Padaria',            1500, 'Dekat jembatan kecil, ikuti jalan tani ke arah sawah',   null,               'mengering', 120, -4.9654000, 119.5527000],
            ['Belik E',    'belik',    'Perbatasan Dusun Padaria', 2000, 'Di bawah pohon besar, perbatasan dusun, jalan menanjak', null,               'mengering', 120, -4.9602000, 119.5565000],
        ];

        // Riwayat laporan dari wireframe (hanya Mata Air A): [menit_lalu, status, pelapor, catatan]
        $history = [
            'Mata Air A' => [
                [15,  'aktif', 'Warga RT 02', null],
                [55,  'aktif', 'Kader Desa',  'Kondisi normal.'],
                [270, 'aktif', 'Bu Siti',     'Air masih banyak.'],
            ],
        ];

        foreach ($sources as [$name, $type, $dusun, $dist, $landmark, $queue, $status, $minutesAgo, $lat, $lng]) {
            $source = WaterSource::updateOrCreate(
                ['name' => $name, 'dusun' => $dusun],
                [
                    'type' => $type,
                    'desa' => $desa,
                    'kabupaten' => $kab,
                    'distance_m' => $dist,
                    'landmark' => $landmark,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'queue_info' => $queue,
                    'status' => $status,
                    'status_updated_at' => now()->subMinutes($minutesAgo),
                ]
            );

            // Riwayat hanya dibuat sekali, jadi laporan asli dari warga tidak tertimpa
            if (isset($history[$name]) && $source->reports()->doesntExist()) {
                foreach ($history[$name] as [$ago, $st, $who, $note]) {
                    $source->reports()->create([
                        'status' => $st,
                        'reporter_name' => $who,
                        'note' => $note,
                        'created_at' => now()->subMinutes($ago),
                    ]);
                }
            }
        }
    }
}
