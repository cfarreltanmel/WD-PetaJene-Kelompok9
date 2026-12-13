<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f172a">

    <title>@yield('title', "Peta Je'ne — Pantau Kondisi Sumber Air")</title>

    @if (file_exists(public_path('manifest.json')))
        <link rel="manifest" href="{{ asset('manifest.json') }}">
    @endif

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('head')
</head>

<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-md focus:bg-slate-900 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-amber-400">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b-2 border-slate-900 bg-slate-900 text-white">
        <div class="mx-auto flex w-full max-w-lg items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('home') }}"
                class="flex flex-col leading-tight focus:outline-none focus:ring-2 focus:ring-amber-400 rounded-sm">
                <span class="text-lg font-extrabold tracking-tight text-white">Peta Je'ne</span>
                <span class="text-xs font-medium text-slate-300">Info Kondisi Sumur Desa</span>
            </a>

            <a href="{{ route('lapor.create') }}"
                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-amber-400 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-amber-300 focus:outline-none focus:ring-2 focus:ring-white">
                + Lapor
            </a>
        </div>
    </header>

    <main id="main-content" class="flex-1 w-full max-w-lg mx-auto px-4 py-4 pb-24">
        @if (session('status'))
            <div role="status"
                class="mb-4 rounded-lg border-2 border-emerald-700 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-950">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert"
                class="mb-4 rounded-lg border-2 border-red-700 bg-red-50 px-4 py-3 text-sm font-semibold text-red-950">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <nav aria-label="Navigasi utama" class="fixed bottom-0 inset-x-0 z-40 border-t-2 border-slate-900 bg-white">
        <div class="mx-auto grid w-full max-w-lg grid-cols-2 divide-x divide-slate-200">
            <a href="{{ route('home') }}" @class([
                'flex min-h-12 items-center justify-center px-3 py-2 text-sm font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-inset focus:ring-slate-900',
                'bg-slate-900 text-white' => request()->routeIs('home', 'sumur.*'),
                'bg-white text-slate-800 hover:bg-slate-100' => !request()->routeIs(
                    'home',
                    'sumur.*'),
            ])>
                Beranda
            </a>

            <a href="{{ route('lapor.create') }}" @class([
                'flex min-h-12 items-center justify-center px-3 py-2 text-sm font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-inset focus:ring-slate-900',
                'bg-slate-900 text-white' => request()->routeIs('lapor.*'),
                'bg-white text-slate-800 hover:bg-slate-100' => !request()->routeIs(
                    'lapor.*'),
            ])>
                Lapor Kondisi
            </a>
        </div>
    </nav>

    @stack('scripts')
</body>

</html>
