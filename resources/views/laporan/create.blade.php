@extends('layouts.app')

@section('title', "Lapor Kondisi Air — Peta Je'ne")

@section('content')
    <section class="space-y-4">
        <a href="{{ route('home') }}"
            class="inline-flex min-h-11 items-center text-sm font-semibold text-sky-800 hover:text-sky-900">
            &lsaquo; Kembali ke Beranda
        </a>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h1 class="text-xl font-extrabold text-slate-900">Lapor Kondisi Sumber Air</h1>
            <p class="mt-1 text-sm text-slate-600">
                Placeholder formulir lapor cepat tanpa login (pilih sumber air, status kondisi, catatan, identitas pelapor).
            </p>

            <form id="form-lapor" method="POST" action="{{ route('lapor.store') }}">
                @csrf
            </form>
        </div>
    </section>
@endsection

@section('bottom_bar')
    <button type="submit" form="form-lapor"
        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-sky-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-900">
        Kirim Laporan
    </button>
@endsection
