@php
    $mode = $mode ?? 'lite';
@endphp
<header class="top{{ $mode === 'normal' ? ' top--normal' : '' }}">
    <p class="brand">PETA JE'NE</p>
    <nav class="mode" aria-label="Mode tampilan">
        <a href="{{ request()->fullUrlWithQuery(['mode' => 'lite']) }}" class="{{ $mode === 'lite' ? 'on' : '' }}">Lite</a>
        <a href="{{ request()->fullUrlWithQuery(['mode' => 'normal']) }}" class="{{ $mode === 'normal' ? 'on' : '' }}">Normal</a>
    </nav>
</header>
