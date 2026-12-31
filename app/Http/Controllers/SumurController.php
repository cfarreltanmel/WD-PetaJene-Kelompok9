<?php

namespace App\Http\Controllers;

use App\Models\WaterSource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SumurController extends Controller
{
    public function show(string $id): View
    {
        // Ambil sumber air. Jika ID tidak ditemukan, Laravel akan
        // otomatis mengembalikan halaman 404.
        $waterSource = WaterSource::findOrFail($id);

        // Ambil maksimal 20 laporan yang tidak disembunyikan,
        // sekaligus mengambil relasi foto agar tidak query berulang.
        $reports = $waterSource->reports()
            ->visible()
            ->with('photo')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        // Ubah status database menjadi headline yang digunakan UI.
        $headlines = [
            'aktif'     => 'AKTIF: Jernih & Melimpah',
            'jernih'    => 'JERNIH: Air dalam kondisi baik',
            'keruh'     => 'KERUH: Air perlu diwaspadai',
            'menipis'   => 'MENIPIS: Ketersediaan air berkurang',
            'mengering' => 'MENGERING: Air hampir habis',
            'habis'     => 'HABIS: Air tidak tersedia',
        ];

        // Format jarak agar mudah dibaca.
        $distanceText = $waterSource->distance_m >= 1000
            ? '± ' . number_format($waterSource->distance_m / 1000, 1, ',', '.') . ' km'
            : '± ' . $waterSource->distance_m . ' m';

        $source = (object) [
            'id'                  => $waterSource->id,
            'name'                => $waterSource->name,
            'dusun'               => $waterSource->dusun,
            'distance_text'       => $distanceText,
            'status'              => $waterSource->status,
            'headline'            => $headlines[$waterSource->status] ?? 'Status belum diketahui',
            'relative_time'       => $waterSource->status_updated_at?->diffForHumans() ?? 'Belum diperbarui',
            'confirmations_count' => $waterSource->confirmations_count,
            'is_stale'            => $waterSource->status_updated_at
                ? $waterSource->status_updated_at->lt(now()->subHours(24))
                : true,
            'clarity_label'       => $waterSource->clarity_label,
            'queue_info'          => $waterSource->queue_info ?? '-',
            'landmark'            => $waterSource->landmark,
        ];

        return view('sumur.show', [
            'sumurId' => $waterSource->id,
            'source'  => $source,
            'reports' => $reports,
        ]);
    }

    public function konfirmasi(string $id): RedirectResponse
    {
        return back()->with('status', 'Validasi warga belum terhubung ke database.');
    }
}
