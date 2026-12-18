@extends('layouts.app')

@section('title', "Detail Sumur #{$sumurId} — Peta Je'ne")

@section('content')
    @php
        /*
        |----------------------------------------------------------------------
        | DATA PLACEHOLDER (sementara)
        |----------------------------------------------------------------------
        | Nama properti sengaja sama dengan model WaterSource / Report dan API v2.0,
        | jadi nanti cukup hapus blok ini dan kirim $source & $reports dari controller.
        |
        | Coba ubah untuk melihat state lain:
        |   - 'is_stale' => true        : peringatan data lama
        |   - 'status'   => 'keruh'     : warna banner (aktif|jernih|keruh|menipis|mengering|habis)
        |   - $reports   => collect()   : tampilan riwayat kosong
        */
        $source = (object) [
            'name'                => 'Mata Air A',
            'dusun'               => 'Dusun Lalang Tedong',
            'distance_text'       => '± 800 m',
            'status'              => 'aktif',
            'headline'            => 'AKTIF: Jernih & Melimpah',
            'relative_time'       => '15 menit lalu',
            'confirmations_count' => 3,
            'is_stale'            => false,
            'clarity_label'       => 'Jernih (layak konsumsi/MCK)',
            'queue_info'          => 'Sepi (± 5 menit)',
            'landmark'            => 'Sebelah timur masjid dusun, jalan setapak masuk 100 m',
        ];

        $reports = collect([
            ['time_wita' => '14.30 WITA', 'reporter_name' => 'Warga RT 02', 'note' => null],
            ['time_wita' => '13.50 WITA', 'reporter_name' => 'Kader Desa',  'note' => 'Kondisi normal.'],
            ['time_wita' => '10.15 WITA', 'reporter_name' => 'Bu Siti',     'note' => 'Air masih banyak.'],
        ])->map(fn ($report) => (object) $report);

        // Warna banner per status (kontras teks sudah dicek terhadap latarnya).
        $tones = [
            'aktif'     => 'border-green-700 bg-green-50 text-green-900',
            'jernih'    => 'border-green-700 bg-green-50 text-green-900',
            'keruh'     => 'border-orange-700 bg-orange-50 text-orange-900',
            'menipis'   => 'border-amber-700 bg-amber-50 text-amber-900',
            'mengering' => 'border-red-700 bg-red-50 text-red-900',
            'habis'     => 'border-red-700 bg-red-50 text-red-900',
        ];
        $tone = $tones[$source->status] ?? $tones['aktif'];
    @endphp

    <article class="space-y-4" aria-labelledby="judul-sumur">
        <a href="{{ route('home') }}"
            class="inline-flex min-h-11 items-center text-sm font-semibold text-sky-800 hover:text-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900 rounded-sm">
            &lsaquo; Kembali ke Beranda
        </a>

        <header>
            <h1 id="judul-sumur" class="text-2xl font-extrabold leading-tight text-slate-900 break-words">
                {{ $source->name }}
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                {{ $source->dusun }} &middot; {{ $source->distance_text }}
            </p>
        </header>

        {{-- State: data lama --}}
        @if ($source->is_stale)
            <div role="note"
                class="rounded-xl border border-amber-700 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                <strong class="font-bold">Data sudah lama.</strong>
                Status ini belum diperbarui warga. Konfirmasi dulu sebelum berangkat.
            </div>
        @endif

        {{-- Banner status --}}
        <section aria-label="Status air" class="rounded-xl border p-4 {{ $tone }}">
            <p class="text-lg font-extrabold leading-snug break-words">{{ $source->headline }}</p>
            <p class="mt-1 text-sm">
                Update {{ $source->relative_time }} &middot; Dikonfirmasi {{ $source->confirmations_count }} warga
            </p>
        </section>

        {{-- Info kondisi --}}
        <section aria-label="Informasi sumber air" class="rounded-xl border border-slate-300 bg-white p-4">
            <dl class="grid grid-cols-[6rem_minmax(0,1fr)] gap-x-3 gap-y-3 text-sm">
                <dt class="text-slate-600">Kejernihan</dt>
                <dd class="font-semibold text-slate-900 break-words">{{ $source->clarity_label }}</dd>

                <dt class="text-slate-600">Antrean</dt>
                <dd class="font-semibold text-slate-900 break-words">{{ $source->queue_info }}</dd>

                <dt class="text-slate-600">Patokan lokasi</dt>
                <dd class="font-semibold text-slate-900 break-words">{{ $source->landmark }}</dd>
            </dl>
        </section>

        {{-- Peta: hanya Mode Normal --}}
        @if (! $isLiteMode)
            <div class="rounded-lg border border-dashed border-sky-700 bg-sky-50 p-3 text-xs font-semibold text-sky-900">
                Slot Peta &amp; Rute Sumur (Leaflet) — hanya dimuat pada Mode Normal.
            </div>
        @endif

        {{-- Riwayat laporan --}}
        <section aria-labelledby="judul-riwayat">
            <h2 id="judul-riwayat" class="text-base font-bold text-slate-900">Riwayat laporan warga</h2>

            @if ($reports->isEmpty())
                <p class="mt-3 rounded-xl border border-dashed border-slate-400 bg-white p-4 text-sm text-slate-700">
                    Belum ada laporan untuk sumber air ini. Jadilah yang pertama melapor.
                </p>
            @else
                <ol class="mt-3 space-y-3">
                    @foreach ($reports as $report)
                        <li class="rounded-xl border border-slate-300 bg-white p-4">
                            <p class="text-sm font-bold text-slate-900 break-words">
                                {{ $report->time_wita }} &middot; {{ $report->reporter_name }}
                            </p>
                            <p class="mt-1 text-sm text-slate-700 break-words">
                                {{ $report->note ?? 'Tanpa catatan' }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        <form id="form-konfirmasi" method="POST" action="{{ route('sumur.konfirmasi', $sumurId) }}">
            @csrf
        </form>
    </article>
@endsection

@section('bottom_bar')
    <div class="grid grid-cols-2 gap-3">
        <button type="submit" form="form-konfirmasi"
            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-sky-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900">
            Perbarui Status
        </button>

        <a href="{{ route('lapor.create') }}"
            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-sky-800 bg-white px-4 py-2.5 text-sm font-bold text-sky-800 hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-900">
            Kirim Laporan
        </a>
    </div>
@endsection