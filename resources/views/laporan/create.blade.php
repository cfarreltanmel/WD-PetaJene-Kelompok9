@extends('layouts.app')

@section('title', "Lapor Kondisi Air — Peta Je'ne")

@section('content')
    <a href="{{ route('home') }}" class="mb-3 inline-block text-sm font-semibold text-sky-800">&lsaquo; Kembali ke Beranda</a>
    <h1 class="text-xl font-bold text-slate-900">{{ $current ? 'Perbarui Status Sumber Air' : 'Lapor Kondisi Sumber Air' }}</h1>

    @if ($current)
        <div class="mt-3 rounded-xl border border-sky-200 bg-sky-50 p-3 text-sm text-slate-800">
            <p class="font-bold">{{ $current->name }} · {{ $current->dusun }}</p>
            <p class="mt-1">
                Status saat ini: <strong>{{ ucfirst($current->status) }}</strong>
                · diperbarui {{ $current->status_updated_at?->locale('id')->diffForHumans() ?? 'belum pernah' }}
            </p>
        </div>
    @endif

    <form id="form-lapor" method="POST" action="{{ route('lapor.store') }}" enctype="multipart/form-data" class="mt-2">
        @csrf

        <label for="sumber" class="mb-2 mt-5 block text-base font-bold text-slate-900">1. Pilih sumber air</label>
        <div class="relative">
            <select id="sumber" name="water_source_id" required
                class="min-h-14 w-full appearance-none rounded-xl border-2 border-sky-700 bg-white py-3 pl-4 pr-12 text-lg font-semibold text-slate-900 focus:outline-none focus:ring-4 focus:ring-sky-200">
                <option value="">Pilih sumber air</option>
                @foreach ($sources as $s)
                    <option value="{{ $s->id }}" @selected((int) old('water_source_id', $selected ?? 0) === $s->id)>
                        {{ $s->name }} – {{ $s->dusun }}
                    </option>
                @endforeach
            </select>
            <svg class="pointer-events-none absolute right-4 top-1/2 size-6 -translate-y-1/2 text-sky-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
        </div>
        @error('water_source_id')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <p id="lbl-status" class="mb-2 mt-5 text-base font-bold text-slate-900">2. Pilih kondisi air</p>
        <div class="grid grid-cols-3 gap-2" role="radiogroup" aria-labelledby="lbl-status">
            @foreach (['aktif' => 'Aktif', 'keruh' => 'Keruh', 'mengering' => 'Mengering', 'jernih' => 'Jernih', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $value => $label)
                <label class="block">
                    <input type="radio" name="status" value="{{ $value }}" class="peer sr-only" @checked(old('status', $current?->status ?? 'aktif') === $value) required>
                    <span class="flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-1 py-2 text-sm text-slate-800 peer-checked:border-sky-700 peer-checked:bg-sky-50 peer-checked:font-bold peer-checked:text-sky-900 peer-checked:ring-2 peer-checked:ring-sky-700 peer-focus-visible:ring-2 peer-focus-visible:ring-sky-400">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @error('status')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <label for="catatan" class="mb-2 mt-5 block text-base font-bold text-slate-900">3. Catatan singkat (opsional)</label>
        <textarea id="catatan" name="note" maxlength="120" placeholder="Contoh: air jernih / pompa rusak"
            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base text-slate-900">{{ old('note') }}</textarea>
        @error('note')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <label for="pelapor" class="mb-2 mt-5 block text-base font-bold text-slate-900">4. Identitas pelapor</label>
        <input id="pelapor" type="text" name="reporter_name" maxlength="50" value="{{ old('reporter_name') }}"
            placeholder="Contoh: Dg. Tiro, RT 02" autocomplete="name"
            class="min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base text-slate-900">
        @error('reporter_name')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <label for="foto" class="mb-2 mt-5 block text-base font-bold text-slate-900">5. Foto (opsional)</label>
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
        {{ $current ? 'Perbarui Status' : 'Kirim Laporan' }}
    </button>
@endsection

@push('scripts')
    <script>
        // Daftarkan service worker (sebaiknya nanti dipindah ke layout oleh pemilik layout)
        if ('serviceWorker' in navigator) {
            addEventListener('load', function () { navigator.serviceWorker.register('/service-worker.js'); });
        }
    </script>
@endpush
