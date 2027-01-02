@extends('layouts.app')

@section('title', "Detail Sumur #{$sumurId} — Peta Je'ne")
@section('container_class', 'max-w-5xl')
@if (!$isLiteMode && $source->latitude !== null && $source->longitude !== null)
    @push('normal_head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    @endpush
@endif
@section('content')

    @php
        $tones = [
            'aktif' => 'border-green-700 bg-green-50 text-green-900',
            'jernih' => 'border-green-700 bg-green-50 text-green-900',
            'keruh' => 'border-orange-700 bg-orange-50 text-orange-900',
            'menipis' => 'border-amber-700 bg-amber-50 text-amber-900',
            'mengering' => 'border-red-700 bg-red-50 text-red-900',
            'habis' => 'border-red-700 bg-red-50 text-red-900',
        ];

        $tone = $tones[$source->status] ?? $tones['aktif'];
    @endphp

    <article class="mx-auto w-full max-w-5xl space-y-4 md:space-y-6" aria-labelledby="judul-sumur">

        <a href="{{ route('home') }}"
            class="inline-flex min-h-11 items-center text-sm font-semibold text-sky-800 hover:text-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900 rounded-sm">
            &lsaquo; Kembali ke Beranda
        </a>

        <header>
            <h1 id="judul-sumur"
                class="text-2xl font-extrabold leading-tight text-slate-900 break-words sm:text-3xl lg:text-4xl">
                {{ $source->name }}
            </h1>

            <p class="mt-1 text-sm text-slate-600 sm:text-base">
                {{ $source->dusun }} &middot; {{ $source->distance_text }}
            </p>
        </header>

        {{-- Mobile: satu kolom. Desktop: konten utama 2/3 + riwayat 1/3 --}}
        <div class="grid gap-4 md:gap-6 lg:grid-cols-3 lg:items-start">

            <div class="space-y-4 md:space-y-6 lg:col-span-2">

                {{-- State: data lama --}}
                @if ($source->is_stale)
                    <div role="note"
                        class="rounded-xl border border-amber-700 bg-amber-50 px-4 py-3 text-sm text-amber-900 sm:text-base">
                        <strong class="font-bold">Data sudah lama.</strong>
                        Status ini belum diperbarui warga. Konfirmasi dulu sebelum berangkat.
                    </div>
                @endif

                {{-- Banner status --}}
                <section aria-label="Status air" class="rounded-xl border p-4 sm:p-5 lg:p-6 {{ $tone }}">

                    <p class="text-lg font-extrabold leading-snug break-words sm:text-xl lg:text-2xl">
                        {{ $source->headline }}
                    </p>

                    <p class="mt-1 text-sm sm:text-base">
                        {{ $source->relative_time ? 'Update ' . $source->relative_time : 'Belum diperbarui' }}
                        &middot;
                        Dikonfirmasi oleh {{ $source->confirmations_count }} laporan warga
                        (24 jam terakhir)
                    </p>
                </section>

                {{-- Informasi kondisi --}}
                <section aria-label="Informasi sumber air"
                    class="rounded-xl border border-slate-300 bg-white p-4 sm:p-5 lg:p-6">

                    <dl
                        class="grid grid-cols-[6rem_minmax(0,1fr)] gap-x-3 gap-y-3 text-sm sm:grid-cols-[9rem_minmax(0,1fr)] sm:gap-x-4 sm:text-base">

                        <dt class="text-slate-600">Kejernihan</dt>
                        <dd class="font-semibold text-slate-900 break-words">
                            {{ $source->clarity_label }}
                        </dd>

                        <dt class="text-slate-600">Antrean</dt>
                        <dd class="font-semibold text-slate-900 break-words">
                            {{ $source->queue_info }}
                        </dd>

                        <dt class="text-slate-600">Patokan lokasi</dt>
                        <dd class="font-semibold text-slate-900 break-words">
                            {{ $source->landmark }}
                        </dd>

                    </dl>
                </section>

                {{-- Peta detail: hanya Mode Normal --}}
                @if (!$isLiteMode)
                    @if ($source->latitude !== null && $source->longitude !== null)
                        <section aria-label="Peta lokasi sumber air" class="space-y-3">

                            {{-- Container Leaflet --}}
                            <div id="peta-detail"
                                class="relative z-0 isolate h-64 w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100 md:h-80">
                            </div>

                            {{-- Link Google Maps --}}
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $source->latitude }},{{ $source->longitude }}"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-800 px-4 py-2 text-sm font-bold text-white hover:bg-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900">

                                Buka Rute (Google Maps)

                            </a>

                        </section>
                    @else
                        {{-- Fallback jika koordinat belum tersedia --}}
                        <div
                            class="rounded-lg border border-dashed border-sky-700 bg-sky-50 p-4 text-sm font-semibold text-sky-900">

                            Peta siap tampil setelah koordinat GPS diisi.

                        </div>
                    @endif

                @endif

            </div>

            {{-- Riwayat laporan --}}
            <section aria-labelledby="judul-riwayat" class="lg:col-span-1">

                <h2 id="judul-riwayat" class="text-base font-bold text-slate-900 sm:text-lg">
                    Riwayat laporan warga
                </h2>

                @if ($reports->isEmpty())

                    <p
                        class="mt-3 rounded-xl border border-dashed border-slate-400 bg-white p-4 text-sm text-slate-700 sm:text-base">
                        Belum ada laporan untuk sumber air ini. Jadilah yang pertama melapor.
                    </p>
                @else
                    <ol class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-1">

                        @foreach ($reports as $report)
                            <li class="rounded-xl border border-slate-300 bg-white p-4">

                                <p class="text-sm font-bold text-slate-900 break-words sm:text-base">
                                    {{ $report->created_at?->format('H.i') ?? '--.--' }} WITA
                                    &middot;
                                    {{ $report->reporter_name }}
                                </p>

                                <p class="mt-1 text-sm text-slate-700 break-words sm:text-base">
                                    {{ $report->note ?: 'Tanpa catatan' }}
                                </p>

                                {{-- Foto laporan --}}
                                @if ($report->photo)
                                    @php
                                        $thumbnailUrl = asset('storage/' . $report->photo->thumb_path);
                                        $photoUrl = asset('storage/' . $report->photo->path);
                                    @endphp

                                    <div class="mt-3">

                                        <button type="button"
                                            class="group block w-full overflow-hidden rounded-lg border border-slate-300 text-left focus:outline-none focus:ring-2 focus:ring-sky-800"
                                            data-photo-open data-photo-url="{{ $photoUrl }}"
                                            aria-label="Lihat foto laporan dari {{ $report->reporter_name }}">

                                            @if (!$isLiteMode)
                                                {{-- Normal Mode: thumbnail lazy loading --}}
                                                <img src="{{ $thumbnailUrl }}"
                                                    alt="Foto laporan dari {{ $report->reporter_name }}" loading="lazy"
                                                    decoding="async"
                                                    class="max-h-44 w-full object-cover transition-opacity group-hover:opacity-90">

                                                <span
                                                    class="block bg-slate-50 px-3 py-2 text-xs font-semibold text-sky-800">
                                                    Perbesar foto
                                                </span>
                                            @else
                                                {{-- Lite Mode: foto hanya dimuat saat diklik --}}
                                                <span
                                                    class="flex min-h-16 items-center justify-center gap-2 bg-slate-50 px-3 py-3 text-sm font-semibold text-sky-800">
                                                    <span aria-hidden="true">▧</span>
                                                    Lihat foto laporan
                                                </span>
                                            @endif

                                        </button>

                                    </div>
                                @endif

                            </li>
                        @endforeach

                    </ol>

                @endif

            </section>

        </div>
    </article>

    {{-- Form konfirmasi --}}
    <form id="form-konfirmasi" method="POST" action="{{ route('sumur.konfirmasi', $sumurId) }}">

        @csrf

    </form>

    {{-- Modal foto laporan --}}
    <div id="photo-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4" role="dialog"
        aria-modal="true" aria-label="Foto laporan warga" aria-hidden="true">

        <div class="relative w-full max-w-3xl rounded-xl bg-white p-3">

            <button type="button" id="photo-close"
                class="ml-auto mb-2 flex min-h-10 items-center justify-center rounded-lg px-4 text-sm font-bold text-slate-800 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-800">

                Tutup ✕

            </button>

            <div class="flex min-h-48 items-center justify-center rounded-lg bg-slate-100">

                <img id="photo-modal-image" alt="Foto laporan warga"
                    class="hidden max-h-[75vh] max-w-full rounded-lg object-contain">

                <div id="photo-loading" class="text-sm font-semibold text-slate-700">

                    Memuat foto...

                </div>

                <div id="photo-error" class="hidden p-5 text-center">

                    <p class="text-sm font-semibold text-red-800">
                        Foto gagal dimuat.
                    </p>

                    <button type="button" id="photo-retry"
                        class="mt-3 rounded-lg bg-sky-800 px-4 py-2 text-sm font-bold text-white hover:bg-sky-900">

                        Coba lagi

                    </button>

                </div>

            </div>

        </div>

    </div>

@endsection

@section('bottom_bar')

    <div class="mx-auto grid w-full max-w-5xl grid-cols-2 gap-3 sm:flex sm:justify-end">

        {{-- Konfirmasi kondisi saat ini --}}
        <button type="submit" form="form-konfirmasi"
            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-sky-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900 sm:w-auto sm:min-w-48 sm:px-6">

            Konfirmasi Kondisi

        </button>

        {{-- Melaporkan perubahan kondisi --}}
        <a href="{{ route('lapor.create', ['sumber' => $sumurId]) }}"
            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-sky-800 bg-white px-4 py-2.5 text-sm font-bold text-sky-800 hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-900 sm:w-auto sm:min-w-48 sm:px-6">

            Perbarui Status

        </a>

    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const modal = document.getElementById('photo-modal');
            const modalImage = document.getElementById('photo-modal-image');
            const closeButton = document.getElementById('photo-close');
            const retryButton = document.getElementById('photo-retry');
            const loading = document.getElementById('photo-loading');
            const error = document.getElementById('photo-error');

            if (!modal || !modalImage) return;

            let currentPhotoUrl = null;
            let lastTrigger = null;

            function loadPhoto(url) {

                currentPhotoUrl = url;

                modalImage.classList.add('hidden');
                error.classList.add('hidden');
                loading.classList.remove('hidden');

                // Hapus URL sebelumnya agar retry memulai permintaan baru.
                modalImage.removeAttribute('src');
                modalImage.src = url;
            }

            function openPhoto(button) {

                lastTrigger = button;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');

                loadPhoto(button.dataset.photoUrl);

                closeButton.focus();
            }

            function closePhoto() {

                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');

                // Hentikan penggunaan gambar ketika modal ditutup.
                modalImage.removeAttribute('src');
                modalImage.classList.add('hidden');

                loading.classList.remove('hidden');
                error.classList.add('hidden');

                if (lastTrigger) {
                    lastTrigger.focus();
                }
            }

            // Membuka modal dari thumbnail atau tombol Lite Mode.
            document.querySelectorAll('[data-photo-open]').forEach(button => {

                button.addEventListener('click', () => {
                    openPhoto(button);
                });

            });

            // Foto berhasil dimuat.
            modalImage.addEventListener('load', () => {

                loading.classList.add('hidden');
                error.classList.add('hidden');

                modalImage.classList.remove('hidden');

                if (document.activeElement === retryButton) {
                    closeButton.focus();
                }

            });

            // Foto gagal dimuat.
            modalImage.addEventListener('error', () => {

                loading.classList.add('hidden');
                modalImage.classList.add('hidden');

                error.classList.remove('hidden');

            });

            // Menutup modal.
            closeButton.addEventListener('click', closePhoto);

            // Mencoba memuat kembali foto.
            retryButton.addEventListener('click', () => {

                if (currentPhotoUrl) {
                    loadPhoto(currentPhotoUrl);
                }

            });

            // Klik area backdrop menutup modal.
            modal.addEventListener('click', event => {

                if (event.target === modal) {
                    closePhoto();
                }

            });

            // Keyboard: Escape dan Tab focus trap.
            document.addEventListener('keydown', event => {

                if (modal.classList.contains('hidden')) return;

                if (event.key === 'Escape') {
                    closePhoto();
                    return;
                }

                if (event.key === 'Tab') {

                    const focusableElements = [closeButton];

                    // Tombol retry hanya tersedia ketika foto gagal dimuat.
                    if (!error.classList.contains('hidden')) {
                        focusableElements.push(retryButton);
                    }

                    const firstFocusable = focusableElements[0];
                    const lastFocusable = focusableElements[
                        focusableElements.length - 1
                    ];

                    const activeElement = document.activeElement;

                    // Shift + Tab: bergerak mundur.
                    if (
                        event.shiftKey &&
                        (
                            activeElement === firstFocusable ||
                            !modal.contains(activeElement)
                        )
                    ) {
                        event.preventDefault();
                        lastFocusable.focus();
                    }

                    // Tab: bergerak maju.
                    else if (
                        !event.shiftKey &&
                        (
                            activeElement === lastFocusable ||
                            !modal.contains(activeElement)
                        )
                    ) {
                        event.preventDefault();
                        firstFocusable.focus();
                    }

                }

            });

        });
    </script>
@endpush

@if (!$isLiteMode && $source->latitude !== null && $source->longitude !== null)
    @push('normal_scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {

                const latitude = @json($source->latitude);
                const longitude = @json($source->longitude);

                const mapElement = document.getElementById('peta-detail');

                if (!mapElement || typeof L === 'undefined') {
                    return;
                }

                // Membuat peta berdasarkan koordinat sumber air.
                const map = L.map('peta-detail').setView(
                    [latitude, longitude],
                    16
                );

                // Menggunakan OpenStreetMap sebagai tile layer.
                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }
                ).addTo(map);

                // Menambahkan marker lokasi sumber air.
                L.marker([latitude, longitude])
                    .addTo(map)
                    .bindPopup('Lokasi sumber air');

            });
        </script>
    @endpush
@endif
