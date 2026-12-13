@extends('layouts.app')

@section('title', "Beranda — Peta Je'ne")

@section('content')
    <section class="space-y-4">
        <div class="rounded-lg border-2 border-slate-900 bg-white p-4">
            <h1 class="text-xl font-extrabold text-slate-900">Daftar Sumber Air</h1>
            <p class="mt-1 text-sm text-slate-700">
                Placeholder halaman beranda (Fase 2: daftar sumur teks ringan, badge status, dan filter).
            </p>

            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('sumur.show', 1) }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg border-2 border-slate-900 bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">
                    Lihat Contoh Sumur #1
                </a>

                <a href="{{ route('lapor.create') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg border-2 border-slate-900 bg-white px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100">
                    Buat Laporan Baru
                </a>
            </div>
        </div>
    </section>
@endsection
