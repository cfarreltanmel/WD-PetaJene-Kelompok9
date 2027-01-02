<?php

namespace App\Http\Controllers;

use App\Models\WaterSource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SumurController extends Controller
{
    /**
     * Menampilkan halaman detail sumber air.
     */
    public function show(string $id): View
    {
        // Ambil sumber air berdasarkan ID.
        // Jika tidak ditemukan, Laravel mengembalikan 404.
        $waterSource = WaterSource::findOrFail($id);

        // Ambil maksimal 20 laporan warga yang tidak disembunyikan.
        // Laporan konfirmasi tidak ditampilkan sebagai laporan biasa.
        $reports = $waterSource->reports()
            ->visible()
            ->where('reporter_name', '!=', 'Warga (Konfirmasi)')
            ->with('photo')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        // Ubah status database menjadi headline untuk UI.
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

        // Data yang akan digunakan oleh Blade.
        $source = (object) [
            'id'                  => $waterSource->id,
            'name'                => $waterSource->name,
            'dusun'               => $waterSource->dusun,
            'distance_text'       => $distanceText,
            'status'              => $waterSource->status,
            'headline'            => $headlines[$waterSource->status] ?? 'Status belum diketahui',
            'relative_time'       => $waterSource->status_updated_at?->locale('id')->diffForHumans(),
            'confirmations_count' => $waterSource->confirmations_count,
            'is_stale'            => $waterSource->status_updated_at
                ? $waterSource->status_updated_at->lt(now()->subHours(24))
                : true,
            'clarity_label'       => $waterSource->clarity_label,
            'queue_info'          => $waterSource->queue_info ?? '-',
            'landmark'            => $waterSource->landmark,
            'latitude'            => $waterSource->latitude,
            'longitude'           => $waterSource->longitude,
        ];

        return view('sumur.show', [
            'sumurId' => $waterSource->id,
            'source'  => $source,
            'reports' => $reports,
        ]);
    }

    /**
     * Mengonfirmasi kondisi sumber air yang sedang ditampilkan.
     */
    public function konfirmasi(Request $request, string $id): RedirectResponse
    {
        // 1. Cari sumber air.
        $waterSource = WaterSource::findOrFail($id);

        // 2. Cooldown satu jam per session untuk sumber air yang sama.
        //
        // Session dipakai sebagai identitas sementara browser.
        // Ini bukan verifikasi identitas warga.
        $cooldownKey = "water_source_confirmations.{$waterSource->id}";

        $nowTimestamp = now()->timestamp;

        $lastConfirmedAt = $request->session()->get($cooldownKey);

        if (
            $lastConfirmedAt !== null &&
            $nowTimestamp < ((int) $lastConfirmedAt + 3600)
        ) {
            return back()->with(
                'error',
                'Anda baru saja mengonfirmasi kondisi sumber air ini. Silakan coba kembali setelah 1 jam.'
            );
        }

        // 3. Simpan laporan konfirmasi dan perbarui waktu.
        //
        // Relasi reports() otomatis mengisi water_source_id.
        // Tidak menggunakan ip_hash karena kolom tersebut belum
        // tersedia pada migration reports proyek saat ini.
        DB::transaction(function () use ($waterSource) {

            $waterSource->reports()->create([
                'status'        => $waterSource->status,
                'reporter_name' => 'Warga (Konfirmasi)',
                'note'          => null,
            ]);

            $waterSource->update([
                'status_updated_at' => now(),
            ]);

        });

        // Simpan waktu konfirmasi setelah transaksi database berhasil.
        $request->session()->put($cooldownKey, $nowTimestamp);

        // 4. Kembali ke halaman detail dengan pesan sukses.
        return back()->with(
            'status',
            'Terima kasih! Kondisi sumber air berhasil dikonfirmasi.'
        );
    }
}
