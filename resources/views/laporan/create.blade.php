@extends('layouts.app')

@section('title', "Lapor Kondisi Air — Peta Je'ne")

@section('content')
    <a href="{{ route('home') }}" class="mb-3 inline-block text-sm font-semibold text-sky-800">&lsaquo; Kembali ke Beranda</a>
    <h1 class="text-xl font-bold text-slate-900">Lapor Kondisi Sumber Air</h1>

    <form id="form-lapor" method="POST" action="{{ route('lapor.store') }}" enctype="multipart/form-data" class="mt-2">
        @csrf

        <label for="sumber" class="mb-2 mt-5 block text-sm font-bold text-slate-900">1. Pilih sumber air</label>
        <select id="sumber" name="water_source_id" required
            class="min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base text-slate-900">
            <option value="">Pilih sumber air</option>
            @foreach ($sources as $s)
                <option value="{{ $s->id }}" @selected((int) old('water_source_id', $selected ?? 0) === $s->id)>
                    {{ $s->name }} – {{ $s->dusun }}
                </option>
            @endforeach
        </select>
        @error('water_source_id')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <p id="lbl-status" class="mb-2 mt-5 text-sm font-bold text-slate-900">2. Pilih kondisi air</p>
        <div class="grid grid-cols-3 gap-2" role="radiogroup" aria-labelledby="lbl-status">
            @foreach (['aktif' => 'Aktif', 'keruh' => 'Keruh', 'mengering' => 'Mengering', 'jernih' => 'Jernih', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $value => $label)
                <label class="block">
                    <input type="radio" name="status" value="{{ $value }}" class="peer sr-only" @checked(old('status', 'aktif') === $value) required>
                    <span class="flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-1 py-2 text-sm text-slate-800 peer-checked:border-sky-700 peer-checked:bg-sky-50 peer-checked:font-bold peer-checked:text-sky-900 peer-checked:ring-2 peer-checked:ring-sky-700 peer-focus-visible:ring-2 peer-focus-visible:ring-sky-400">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @error('status')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <label for="catatan" class="mb-2 mt-5 block text-sm font-bold text-slate-900">3. Catatan singkat (opsional)</label>
        <textarea id="catatan" name="note" maxlength="120" placeholder="Contoh: air jernih / pompa rusak"
            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base text-slate-900">{{ old('note') }}</textarea>
        @error('note')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <label for="pelapor" class="mb-2 mt-5 block text-sm font-bold text-slate-900">4. Identitas pelapor</label>
        <input id="pelapor" type="text" name="reporter_name" maxlength="50" value="{{ old('reporter_name') }}"
            placeholder="Contoh: Dg. Tiro, RT 02" autocomplete="name"
            class="min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base text-slate-900">
        @error('reporter_name')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <label for="foto" class="mb-2 mt-5 block text-sm font-bold text-slate-900">5. Foto (opsional)</label>
        <input id="foto" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
            class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-800 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
        <p class="mt-1 text-xs text-slate-600">Opsional — maks. 5 MB (otomatis dikompres &lt; 50 KB di server)</p>
        @error('photo')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </form>
@endsection

@section('bottom_bar')
    <button type="submit" form="form-lapor"
        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-sky-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-900">
        Kirim Laporan
    </button>
@endsection
