@php
    $mode = request()->query('mode') === 'normal' ? 'normal' : 'lite';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="{{ $mode === 'normal' ? '#0b5a86' : '#ffffff' }}">
    <title>Lapor Kondisi Air - Peta JE'NE</title>
    <link rel="stylesheet" href="{{ asset('css/jene-base.css') }}?v={{ filemtime(public_path('css/jene-base.css')) }}">
    <style>
        .title {
            margin: 0 0 4px;
            font-size: 1.3rem;
            line-height: 1.25
        }

        .select {
            -webkit-appearance: none;
            appearance: none;
            padding-right: 46px;
            min-height: 52px;
            font-weight: 600;
            text-overflow: ellipsis;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b5a86' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 14px center/18px
        }

        .select:invalid {
            color: #64748b;
            font-weight: 400
        }

        .select:focus {
            border-color: #2f80c4
        }

        .chips {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px
        }

        .chip {
            position: relative
        }

        .chip input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            opacity: 0;
            cursor: pointer
        }

        .chip span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            padding: 8px 4px;
            border: 1px solid var(--line);
            border-radius: var(--r);
            background: #fff;
            font-size: .95rem
        }

        .chip input:checked+span {
            background: var(--blue-soft);
            border-color: #2f80c4;
            color: var(--blue);
            font-weight: 700
        }

        .chip input:checked+span::before {
            content: "\2713\00a0"
        }

        .chip input:focus-visible+span {
            outline: 3px solid #93c5fd
        }

        textarea.input {
            min-height: 120px;
            resize: vertical
        }
    </style>
</head>

<body>
    <div class="app">
        @include('partials.jene-header', ['mode' => $mode])

        <main class="wrap">
            <a class="back" href="{{ url('/') }}{{ $mode === 'normal' ? '?mode=normal' : '' }}">&lsaquo; Kembali
                ke Beranda</a>
            <h1 class="title">Lapor Kondisi Sumber Air</h1>

            {{-- Logika simpan = tugas no. 9. Nama field disesuaikan dgn API spec. --}}
            <form id="lapor" method="POST" action="#">
                @csrf

                <label class="label" for="sumber">1. Pilih sumber air</label>
                <select class="input select" id="sumber" name="water_source_id" required>
                    <option value="">Pilih sumber air</option>
                    @foreach ($sources ?? [] as $s)
                        <option value="{{ $s->id }}" @selected((int) old('water_source_id', $selected ?? 0) === $s->id)>
                            {{ $s->name }} &ndash; {{ $s->dusun }}
                        </option>
                    @endforeach
                </select>
                @error('water_source_id')
                    <p class="err">{{ $message }}</p>
                @enderror

                <div class="label" id="lbl-status">2. Pilih kondisi air</div>
                <div class="chips" role="radiogroup" aria-labelledby="lbl-status">
                    @foreach (['aktif' => 'Aktif', 'keruh' => 'Keruh', 'mengering' => 'Mengering', 'jernih' => 'Jernih', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $value => $label)
                        <label class="chip">
                            <input type="radio" name="status" value="{{ $value }}"
                                @checked(old('status', 'aktif') === $value) required>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('status')
                    <p class="err">{{ $message }}</p>
                @enderror

                <label class="label" for="catatan">3. Catatan singkat (opsional)</label>
                <textarea class="input" id="catatan" name="note" maxlength="120" placeholder="Contoh: air jernih / pompa rusak">{{ old('note') }}</textarea>
                @error('note')
                    <p class="err">{{ $message }}</p>
                @enderror

                <label class="label" for="pelapor">4. Identitas pelapor</label>
                <input class="input" id="pelapor" type="text" name="reporter_name" maxlength="50"
                    value="{{ old('reporter_name') }}" placeholder="Contoh: Dg. Tiro, RT 02" autocomplete="name">
                @error('reporter_name')
                    <p class="err">{{ $message }}</p>
                @enderror
            </form>
        </main>

        <div class="bar">
            <button class="btn" type="submit" form="lapor">Kirim Laporan</button>
        </div>
    </div>
</body>

</html>
