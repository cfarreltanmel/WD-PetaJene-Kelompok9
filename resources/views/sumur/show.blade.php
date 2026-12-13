@extends('layouts.app')

@section('title', "Detail Sumur — Peta Je'ne")

@section('content')
    <section class="space-y-4">
        <a
            href="{{ route('home') }}"
            class="inline-flex min-h-11 items-center text-sm font-bold text-slate-900 underline underline-offset-4 hover:text-slate-700"
        >
            &larr; Kembali ke Daftar Sumber Air
        </a>

        <div class="rounded-lg border-2 border-slate-900 bg-white p-4">
            <h1 class="text-xl font-extrabold text-slate-900">Detail Sumur #{{ $sumurId }}</h1>
            <p class="mt-1 text-sm text-slate-700">
                Placeholder halaman detail kondisi air, patokan lokasi, validasi warga, dan riwayat laporan.
            </p>

            <form method="POST" action="{{ route('laporan.konfirmasi', 1) }}" class="mt-4">
                @csrf
                <button
                    type="submit"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border-2 border-slate-900 bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-700"
                >
                    Konfirmasi Kondisi Masih Sesuai
                </button>
            </form>
        </div>
    </section>
@endsection
