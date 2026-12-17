@props(['name'])

@if ($name === 'hashtag')
    <span {{ $attributes->merge(['class' => 'ds-decor ds-decor--hashtag']) }} aria-hidden="true">
        <svg viewBox="0 0 64 68" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g transform="rotate(6 32 34)">
                <path d="M25 8L17 60" stroke="#F991CC" stroke-width="11" stroke-linecap="round"/>
                <path d="M47 8L39 60" stroke="#F991CC" stroke-width="11" stroke-linecap="round"/>
                <path d="M9 24H55" stroke="#F991CC" stroke-width="11" stroke-linecap="round"/>
                <path d="M7 44H53" stroke="#F991CC" stroke-width="11" stroke-linecap="round"/>
            </g>
        </svg>
    </span>
@elseif ($name === 'arrow-pill')
    <span {{ $attributes->merge(['class' => 'ds-decor ds-decor--arrow-pill']) }} aria-hidden="true">
        <svg viewBox="0 0 96 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 10H90M90 10L75 2.5M90 10L75 17.5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
@elseif ($name === 'starburst')
    <span {{ $attributes->merge(['class' => 'ds-decor ds-decor--starburst']) }} aria-hidden="true">
        {{-- Sharp 8-point asymmetric starburst matching star-ref.png --}}
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <polygon points="50,3 58,32 82,16 68,42 97,50 68,58 82,84 58,68 50,97 42,68 18,84 32,58 3,50 32,42 18,16 42,32" fill="#D52F91"/>
        </svg>
    </span>
@elseif ($name === 'sparkles')
    <span {{ $attributes->merge(['class' => 'ds-decor ds-decor--sparkles']) }} aria-hidden="true">
        {{-- Large 4-point sparkle + small accent sparkle at top-right --}}
        <svg viewBox="0 0 120 110" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M48 6C49.5 39 58 51 92 54C58 57 49.5 69 48 104C46.5 69 38 57 4 54C38 51 46.5 39 48 6Z" fill="#FF54BE"/>
            <path d="M95 4C95.8 18 99.5 23 114 24.5C99.5 26 95.8 31 95 45C94.2 31 90.5 26 76 24.5C90.5 23 94.2 18 95 4Z" fill="#FF54BE"/>
        </svg>
    </span>
@elseif ($name === 'blob')
    <span {{ $attributes->merge(['class' => 'ds-decor ds-decor--blob']) }} aria-hidden="true">
        {{-- 1 circle bottom-left + 2 diagonal metaball peanuts matching blob-ref.png --}}
        <svg viewBox="0 0 100 76" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="19" cy="49" r="12.5" fill="#FD84CB"/>
            <path d="M21 15.5C25.8 9.2 34.8 8.2 40.5 13.5C44.5 17.2 45.2 23 43.2 27.8C41.8 31.2 44.2 34.8 47.6 36.2C52.6 38.2 57.5 41.2 59.5 46.8C61.8 53.5 58 61.5 50.8 63.8C43.5 66.2 35.8 61.8 34.5 54.4C33.6 49.5 35.5 44.5 32.8 40.4C30.6 37 26.2 36.4 22.8 33.4C17.2 28.5 16.2 21.8 21 15.5Z" fill="#FD84CB"/>
            <path d="M47.5 18C52.3 11.7 61.3 10.7 67 16C71 19.7 71.7 25.5 69.7 30.3C68.3 33.7 70.7 37.3 74.1 38.7C79.1 40.7 84 43.7 86 49.3C88.3 56 84.5 64 77.3 66.3C70 68.7 62.3 64.3 61 56.9C60.1 52 62 47 59.3 42.9C57.1 39.5 52.7 38.9 49.3 35.9C43.7 31 42.7 24.3 47.5 18Z" fill="#FD84CB"/>
        </svg>
    </span>
@endif
