@extends('layouts.app')

@section('title', "Lapor Kondisi Air — Peta Je'ne")

@section('content')
    <section class="space-y-4">
        <a href="{{ route('home') }}"
            class="inline-flex min-h-11 items-center text-sm font-bold text-slate-900 underline underline-offset-4 hover:text-slate-700">
            &larr; Kembali ke Daftar Sumber Air
        </a>

        <div class="rounded-lg border-2 border-slate-900 bg-white p-4">
            <h1 class="text-xl font-extrabold text-slate-900">Lapor Kondisi Sumber Air</h1>
            <p class="mt-1 text-sm text-slate-700">
                Placeholder formulir lapor cepat tanpa login (pilih sumur, status kondisi, catatan, identitas RT).
            </p>

            <form method="POST" action="{{ route('lapor.store') }}" class="mt-4">
                @csrf
                <button type="submit"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border-2 border-slate-900 bg-amber-400 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-amber-300">
                    Kirim Laporan (Stub)
                </button>
            </form>
        </div>
    </section>
@endsection
