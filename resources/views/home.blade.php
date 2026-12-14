@extends('layouts.app')

@section('title', "Beranda — Peta Je'ne")

@section('content')
    <section class="space-y-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-bold uppercase tracking-wide text-sky-800">
                Mode aktif: {{ strtoupper($appMode) }}
            </p>
            <h1 class="mt-1 text-xl font-extrabold text-slate-900">Daftar Sumber Air</h1>
            <p class="mt-1 text-sm text-slate-600">
                Placeholder beranda (kartu ringkasan, filter, dan daftar sumur dikerjakan di Fase 2).
            </p>

            @if (! $isLiteMode)
                <div class="mt-3 rounded-lg border border-dashed border-sky-700 bg-sky-50 p-3 text-xs font-semibold text-sky-900">
                    Slot Peta Interaktif (Leaflet) — hanya dimuat pada Mode Normal.
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('sumur.show', 1) }}"
                    class="inline-flex min-h-11 items-center text-sm font-bold text-sky-800 underline underline-offset-4 hover:text-sky-700">
                    Lihat Contoh Sumur #1 &rsaquo;
                </a>
            </div>
        </div>
    </section>
@endsection

@section('bottom_bar')
    <a href="{{ route('lapor.create') }}"
        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-sky-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900">
        + Lapor Kondisi Air
    </a>
@endsection
