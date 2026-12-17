@props([
    'title' => 'Kelas Automation — Kodeflow',
    'description' => 'Kelas Automation Bersama Muhammad Bustomy, S.Kom. Sabtu, 26 Desember 2026 pukul 13:00 WIB online via Google Meet.',
    'sheetClass' => '',
    'stageClass' => '',
    'activePage' => 'home',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#ffeaf6">
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/ds-tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ds-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ds-components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ds-pages.css') }}">
</head>
<body>
    <div class="ds-stage {{ $stageClass }}">
        <div class="ds-shell">
            <div class="ds-shell__pad">
                <div class="ds-sheet {{ $sheetClass }}">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <nav class="ds-stage-nav" aria-label="View switcher">
            <a href="{{ url('/') }}" class="ds-stage-nav__link {{ $activePage === 'home' ? 'is-active' : '' }}">
                Landing Page
            </a>
            <span aria-hidden="true">·</span>
            <a href="{{ url('/design-system') }}" class="ds-stage-nav__link {{ $activePage === 'design-system' ? 'is-active' : '' }}">
                Design System
            </a>
        </nav>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
