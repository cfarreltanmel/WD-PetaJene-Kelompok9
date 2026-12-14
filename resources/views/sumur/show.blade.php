@extends('layouts.app')

@section('title', "Detail Sumur — Peta Je'ne")

@section('content')
    <section class="space-y-4">
        <a href="{{ route('home') }}"
            class="inline-flex min-h-11 items-center text-sm font-semibold text-sky-800 hover:text-sky-900">
            &lsaquo; Kembali ke Beranda
        </a>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h1 class="text-xl font-extrabold text-slate-900">Detail Sumur #{{ $sumurId }}</h1>
            <p class="mt-1 text-sm text-slate-600">
                Placeholder halaman detail kondisi air, patokan lokasi, validasi warga, dan riwayat laporan.
            </p>

            @if (! $isLiteMode)
                <div class="mt-3 rounded-lg border border-dashed border-sky-700 bg-sky-50 p-3 text-xs font-semibold text-sky-900">
                    Slot Peta &amp; Rute Sumur (Leaflet) — hanya dimuat pada Mode Normal.
                </div>
            @endif

            <form id="form-konfirmasi" method="POST" action="{{ route('sumur.konfirmasi', $sumurId) }}">
                @csrf
            </form>
        </div>
    </section>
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
