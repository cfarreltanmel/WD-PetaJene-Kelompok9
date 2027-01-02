<!DOCTYPE html>
<html lang="id" data-mode="{{ $appMode }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#075985">

    <title>@yield('title', "Peta Je'ne — Pantau Kondisi Sumber Air")</title>

    @if (file_exists(public_path('manifest.json')))
        <link rel="manifest" href="{{ asset('manifest.json') }}">
    @endif

    @if (file_exists(public_path('icons/apple-touch-icon.png')))
        <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    @endif

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('head')

    @if (! $isLiteMode)
        @stack('normal_head')
    @endif
</head>

<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-md focus:bg-sky-900 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-white">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen w-full flex-col bg-slate-50">
        <header class="sticky top-0 z-40 w-full bg-sky-800 text-white shadow-xs">
            <div class="mx-auto flex w-full @yield('container_class', 'max-w-2xl') items-center justify-between gap-3 px-4 py-3 sm:px-6">
                <a href="{{ route('home') }}"
                    class="text-base font-extrabold tracking-wide uppercase text-white focus:outline-none focus:ring-2 focus:ring-white rounded-sm">
                    PETA JE'NE
                </a>

                <form method="POST" action="{{ route('mode.update') }}" class="shrink-0">
                    @csrf
                    <div class="inline-flex items-center rounded-full bg-white p-0.5" role="group"
                        aria-label="Mode tampilan">
                        <button type="submit" name="mode" value="lite"
                            aria-pressed="{{ $isLiteMode ? 'true' : 'false' }}"
                            @class([
                                'rounded-full px-3 py-1 text-xs font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-sky-900',
                                'bg-sky-800 text-white' => $isLiteMode,
                                'text-sky-900 hover:bg-sky-50' => ! $isLiteMode,
                            ])>
                            Lite
                        </button>
                        <button type="submit" name="mode" value="normal"
                            aria-pressed="{{ $isLiteMode ? 'false' : 'true' }}"
                            @class([
                                'rounded-full px-3 py-1 text-xs font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-sky-900',
                                'bg-sky-800 text-white' => ! $isLiteMode,
                                'text-sky-900 hover:bg-sky-50' => $isLiteMode,
                            ])>
                            Normal
                        </button>
                    </div>
                </form>
            </div>
        </header>

        <main id="main-content" class="mx-auto w-full flex-1 @yield('container_class', 'max-w-2xl') @yield('main_class', 'px-4 py-4 sm:px-6 sm:py-6')">
            @if (session('status'))
                <div role="status"
                    class="mb-4 rounded-xl border border-emerald-700 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-950">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert"
                    class="mb-4 rounded-xl border border-red-700 bg-red-50 px-4 py-3 text-sm font-semibold text-red-950">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        @hasSection('bottom_bar')
            <div class="sticky bottom-0 z-30 w-full border-t border-slate-200 bg-white">
                <div class="mx-auto w-full @yield('container_class', 'max-w-2xl') px-4 py-3 sm:px-6">
                    @yield('bottom_bar')
                </div>
            </div>
        @endif
    </div>

    @stack('scripts')

    @if (! $isLiteMode)
        @stack('normal_scripts')
    @endif

    @if (file_exists(public_path('service-worker.js')))
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function () {
                    navigator.serviceWorker.register('/service-worker.js');
                });
            }
        </script>
    @endif
</body>

</html>
