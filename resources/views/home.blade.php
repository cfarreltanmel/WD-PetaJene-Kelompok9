@extends('layouts.app')

@section('title', "Beranda — Peta Je'ne")

@section('container_class', 'max-w-5xl')

@if (!$isLiteMode && !empty($mapPins))
    @push('normal_head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    @endpush
@endif

@section('content')
    <div class="space-y-4">
        <div class="grid grid-cols-1 gap-3.5 md:grid-cols-12 md:items-stretch">
            {{-- 1. Hero Banner Card --}}
            <section
                class="relative flex flex-col justify-center overflow-hidden rounded-2xl bg-sky-800 bg-linear-to-br from-sky-800 via-sky-700 to-sky-500 p-5 text-white shadow-sm md:col-span-7 md:p-6">
                <div class="relative z-10">
                    <svg class="h-8 w-8 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path
                            d="M12 2.5C12 2.5 5 10.2 5 15a7 7 0 0 0 14 0c0-4.8-7-12.5-7-12.5Zm-2.5 13.8a3.2 3.2 0 0 1-1.3-2.9.75.75 0 0 1 1.5.1 1.8 1.8 0 0 0 .7 1.6.75.75 0 1 1-.9 1.2Z" />
                    </svg>
                    <h1 class="mt-2.5 text-xl font-extrabold leading-tight tracking-tight text-white md:text-2xl">
                        Cek air sebelum berangkat
                    </h1>
                    <p class="mt-1 text-xs font-medium text-sky-100 md:text-sm">
                        Kondisi terbaru dari laporan warga
                    </p>
                </div>

                <svg class="pointer-events-none absolute right-0 bottom-0 left-0 w-full text-sky-300 opacity-30"
                    viewBox="0 0 400 44" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 24C70 10 130 38 210 22C290 6 340 34 400 18V44H0V24Z" fill="currentColor" />
                </svg>
            </section>

            <div class="flex flex-col justify-between gap-3 md:col-span-5">
                {{-- 2. Location Selector --}}
                <section aria-label="Pilih lokasi desa">
                    <form method="GET" action="{{ route('home') }}"
                        class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5">
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                        <input type="hidden" name="sort" value="{{ $activeSort }}">

                        <label for="desa-select" class="shrink-0 text-xs font-semibold text-slate-600">
                            Lokasi:
                        </label>

                        <select id="desa-select" name="desa" onchange="this.form.submit()"
                            class="w-full bg-transparent text-xs font-bold text-slate-900 focus:outline-none">
                            @if ($locations->count() > 1)
                                <option value="" @selected($selectedDesa === '')>Semua Desa</option>
                            @endif

                            @forelse ($locations as $loc)
                                <option value="{{ $loc->desa }}" @selected($selectedDesa === $loc->desa || ($selectedDesa === '' && $locations->count() === 1))>
                                    {{ $loc->desa }}, {{ $loc->kabupaten }}
                                </option>
                            @empty
                                <option value="">{{ $activeLocationLabel }}</option>
                            @endforelse
                        </select>
                    </form>
                </section>

                {{-- 3. Summary Counters (3 Wireframe Buckets) --}}
                <section aria-label="Ringkasan kondisi sumber air" class="grid flex-1 grid-cols-3 gap-2.5">
                    <a href="{{ route('home', ['desa' => $selectedDesa ?: null, 'status' => $activeStatus === 'aktif' ? 'all' : 'aktif', 'sort' => $activeSort]) }}"
                        class="status-aktif flex flex-col justify-center rounded-xl px-3 py-2.5 transition-opacity hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-emerald-700">
                        <span class="text-xl font-extrabold leading-none md:text-2xl">{{ $summary['aktif'] }}</span>
                        <span class="mt-1 text-xs font-bold">Aktif</span>
                    </a>

                    <a href="{{ route('home', ['desa' => $selectedDesa ?: null, 'status' => $activeStatus === 'keruh' ? 'all' : 'keruh', 'sort' => $activeSort]) }}"
                        class="status-keruh flex flex-col justify-center rounded-xl px-3 py-2.5 transition-opacity hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-amber-700">
                        <span class="text-xl font-extrabold leading-none md:text-2xl">{{ $summary['keruh'] }}</span>
                        <span class="mt-1 text-xs font-bold">Keruh</span>
                    </a>

                    <a href="{{ route('home', ['desa' => $selectedDesa ?: null, 'status' => $activeStatus === 'mengering' ? 'all' : 'mengering', 'sort' => $activeSort]) }}"
                        class="status-mengering flex flex-col justify-center rounded-xl px-3 py-2.5 transition-opacity hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-red-700">
                        <span class="text-xl font-extrabold leading-none md:text-2xl">{{ $summary['mengering'] }}</span>
                        <span class="mt-1 text-xs font-bold">Mengering</span>
                    </a>
                </section>
            </div>
        </div>

        {{-- 4. Normal Mode Map Slot (omitted completely in Lite Mode) --}}
        @if (!$isLiteMode)
            <section id="home-map-section" aria-label="Peta sebaran sumber air">
                @if (!empty($mapPins))
                    <div id="peta-sumur"
                        class="relative z-0 h-56 w-full overflow-hidden rounded-xl border border-slate-200 bg-emerald-50 md:h-72"></div>
                @else
                    <div
                        class="rounded-xl border border-dashed border-sky-700 bg-sky-50 px-4 py-3 text-xs font-semibold text-sky-900">
                        Peta Normal Mode siap tampil setelah koordinat GPS (latitude/longitude) titik air diisi di database.
                    </div>
                @endif
            </section>
        @endif

        {{-- 5. Filter Chips (Zero JS, works on Slow 3G Lite Mode) --}}
        <nav aria-label="Filter sumber air" class="flex flex-wrap items-center gap-2">
            @php
                $isAllActive = $activeStatus === 'all' && $activeSort === 'default';
                $isAktifActive = $activeStatus === 'aktif';
                $isNearestActive = $activeSort === 'nearest';
            @endphp

            <a href="{{ route('home', ['desa' => $selectedDesa ?: null, 'status' => 'all', 'sort' => 'default']) }}"
                @class([
                    'inline-flex min-h-9 items-center rounded-full border px-4 py-1.5 text-xs font-bold transition-colors',
                    'border-sky-800 bg-sky-800 text-white' => $isAllActive,
                    'border-sky-800 bg-white text-sky-900 hover:bg-sky-50' => !$isAllActive,
                ])>
                Semua
            </a>

            <a href="{{ route('home', ['desa' => $selectedDesa ?: null, 'status' => $isAktifActive ? 'all' : 'aktif', 'sort' => $activeSort]) }}"
                @class([
                    'inline-flex min-h-9 items-center rounded-full border px-4 py-1.5 text-xs font-bold transition-colors',
                    'border-sky-800 bg-sky-800 text-white' => $isAktifActive,
                    'border-sky-800 bg-white text-sky-900 hover:bg-sky-50' => !$isAktifActive,
                ])>
                Aktif
            </a>

            <a href="{{ route('home', ['desa' => $selectedDesa ?: null, 'status' => $activeStatus, 'sort' => $isNearestActive ? 'default' : 'nearest']) }}"
                @class([
                    'inline-flex min-h-9 items-center rounded-full border px-4 py-1.5 text-xs font-bold transition-colors',
                    'border-sky-800 bg-sky-800 text-white' => $isNearestActive,
                    'border-sky-800 bg-white text-sky-900 hover:bg-sky-50' => !$isNearestActive,
                ])>
                Terdekat
            </a>
        </nav>

        {{-- 6. Water Source Cards --}}
        <section aria-label="Daftar sumber air" class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($sources as $item)
                @php
                    $cardBorder = match ($item['bucket']) {
                        'aktif' => 'border-emerald-700',
                        'keruh' => 'border-amber-700',
                        default => 'border-red-700',
                    };
                    $badgeClass = match ($item['bucket']) {
                        'aktif' => 'status-aktif',
                        'keruh' => 'status-keruh',
                        default => 'status-mengering',
                    };
                    $iconColor = match ($item['bucket']) {
                        'aktif' => 'text-emerald-700',
                        'keruh' => 'text-amber-700',
                        default => 'text-red-700',
                    };
                @endphp

                <a href="{{ route('sumur.show', $item['id']) }}"
                    class="kartu flex h-full flex-col justify-between border {{ $cardBorder }} transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-sky-800">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 {{ $iconColor }}" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path d="M12 2.5C12 2.5 5 10.2 5 15a7 7 0 0 0 14 0c0-4.8-7-12.5-7-12.5Z" />
                                </svg>
                                <h2 class="text-base font-extrabold text-slate-900">{{ $item['name'] }}</h2>
                            </div>

                            <span class="{{ $badgeClass }} shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold">
                                {{ $item['status_label'] }}
                            </span>
                        </div>

                        <p class="mt-1.5 text-xs font-medium text-slate-600">
                            {{ $item['dusun'] }} &middot; {{ $item['distance_text'] }}
                        </p>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span>{{ $item['relative_time'] ? 'Update ' . $item['relative_time'] : 'Belum diperbarui' }}</span>
                            @if ($item['is_stale'])
                                <span class="data-lama rounded px-1.5 py-0.5 text-xs font-bold">
                                    Data lama
                                </span>
                            @endif
                        </div>

                        <span class="font-bold text-sky-800">
                            Lihat detail &rsaquo;
                        </span>
                    </div>
                </a>
            @empty
                <div class="kartu text-center md:col-span-2 lg:col-span-3">
                    <p class="text-sm font-bold text-slate-900">Tidak ada sumber air untuk filter ini.</p>
                    <p class="mt-1 text-xs text-slate-600">Coba tampilkan semua sumber air untuk melihat kondisi lainnya.
                    </p>
                    <a href="{{ route('home', ['desa' => $selectedDesa ?: null]) }}"
                        class="mt-3 inline-flex min-h-10 items-center justify-center rounded-lg bg-sky-800 px-4 py-2 text-xs font-bold text-white hover:bg-sky-900">
                        Tampilkan Semua
                    </a>
                </div>
            @endforelse
        </section>
    </div>
@endsection

@section('bottom_bar')
    <div class="flex md:justify-end">
        <a href="{{ route('lapor.create') }}"
            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-sky-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900 md:w-auto md:px-6">
            + Lapor Kondisi Air
        </a>
    </div>
@endsection

@if (!$isLiteMode && !empty($mapPins))
    @push('normal_scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            (function() {
                const pins = @json($mapPins);
                if (!pins.length || typeof L === 'undefined') {
                    return;
                }

                const map = L.map('peta-sumur').setView([pins[0].latitude, pins[0].longitude], 14);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                const palette = {
                    aktif: '#15803d',
                    keruh: '#b45309',
                    mengering: '#b91c1c'
                };

                const bounds = [];
                pins.forEach((pin) => {
                    const color = palette[pin.bucket] || palette.aktif;
                    const marker = L.circleMarker([pin.latitude, pin.longitude], {
                        radius: 9,
                        color: '#ffffff',
                        weight: 2,
                        fillColor: color,
                        fillOpacity: 0.95
                    }).addTo(map);

                    marker.bindPopup(
                        '<strong>' + pin.name + '</strong><br>' +
                        pin.dusun + ' (' + pin.distance_text + ')<br>' +
                        'Status: ' + pin.status_label + '<br>' +
                        '<a href="' + pin.detail_url + '">Lihat detail &rsaquo;</a>'
                    );
                    bounds.push([pin.latitude, pin.longitude]);
                });

                if (bounds.length > 1) {
                    map.fitBounds(bounds, {
                        padding: [24, 24]
                    });
                }
            })();
        </script>
    @endpush
@endif
