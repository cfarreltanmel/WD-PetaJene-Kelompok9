<?php

namespace App\Http\Controllers;

use App\Models\WaterSource;
use App\Services\PhotoCompressionService;
use App\Services\WaterSourceStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class LaporanController extends Controller
{
    public function create(Request $request): View
    {
        $selected = (int) $request->query('sumber');

        return view('laporan.create', [
            'sources'  => WaterSource::orderBy('name')->get(['id', 'name', 'dusun']),
            'selected' => $selected,
            // Mode "Perbarui Status": tampil bila datang dari tombol di halaman detail/peta
            'current'  => $selected ? WaterSource::find($selected) : null,
        ]);
    }

    public function store(
        Request $request,
        PhotoCompressionService $photoService,
        WaterSourceStatusService $statusService,
    ): RedirectResponse {
        $data = $request->validate([
            'water_source_id' => ['required', 'integer', 'exists:water_sources,id'],
            'status'          => ['required', 'string', Rule::in(WaterSource::STATUSES)],
            'reporter_name'   => ['nullable', 'string', 'max:50'],
            'note'            => ['nullable', 'string', 'max:120'],
            'photo'           => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
        ], [
            'water_source_id.required' => 'Pilih sumber air dulu.',
            'water_source_id.exists'   => 'Sumber air tidak ditemukan.',
            'status.required'          => 'Pilih kondisi air dulu.',
            'status.in'                => 'Kondisi air tidak valid.',
            'reporter_name.max'        => 'Identitas maksimal 50 karakter.',
            'note.max'                 => 'Catatan maksimal 120 karakter.',
            'photo.image'              => 'File harus berupa gambar.',
            'photo.mimes'              => 'Foto harus JPEG, PNG, atau WebP.',
            'photo.max'                => 'Foto maksimal 5 MB.',
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            try {
                $photo = $photoService->compressAndStore($request->file('photo'));
            } catch (RuntimeException $e) {
                return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
            }
        }

        $plainToken = 'rpt_' . Str::random(16);

        try {
            $source = DB::transaction(function () use ($data, $photo, $plainToken, $statusService) {
                $source = WaterSource::findOrFail($data['water_source_id']);

                $source->reports()->create([
                    'status'          => $data['status'],
                    'note'            => $data['note'] ?? null,
                    'reporter_name'   => ($data['reporter_name'] ?? null) ?: 'Warga',
                    'photo_id'        => $photo?->id,
                    'edit_token_hash' => Hash::make($plainToken),
                    'edit_expires_at' => now()->addMinutes(30),
                ]);

                // Foto yang dilampirkan tidak boleh kedaluwarsa
                $photo?->update(['expires_at' => null]);

                // Status utama + waktu update otomatis mengikuti laporan terbaru
                return $statusService->recalculate($source);
            });
        } catch (Throwable $e) {
            if ($photo) {
                $photoService->deletePhoto($photo);
            }
            throw $e;
        }

        // ?terkirim=1 membuat service worker tidak menyimpan halaman yang memuat pesan sukses
        return redirect(route('sumur.show', $source->id) . '?terkirim=1')
            ->with('status', 'Laporan berhasil dikirim dan status sumber air telah diperbarui.')
            ->with('edit_token', $plainToken);
    }
}
