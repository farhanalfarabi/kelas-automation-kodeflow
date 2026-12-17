@props(['size' => 'md'])

<span {{ $attributes->merge(['class' => 'ds-logo' . ($size === 'lg' ? ' ds-logo--lg' : '')]) }}>
    <svg viewBox="0 0 64 42" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="ARS Logo">
        {{-- Outer rounded frame --}}
        <rect x="2" y="2" width="60" height="38" rx="6.5" stroke="currentColor" stroke-width="2.6"/>

        {{-- Geometric A (vertical left stem, bottom foot, diagonal right stroke, crossbar) --}}
        <path d="M10.5 31V11.2C10.5 10.6 11.25 10.35 11.6 10.85L27.2 33.4" stroke="currentColor" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M10.5 22.8H19.4" stroke="currentColor" stroke-width="3.8" stroke-linecap="square"/>
        <path d="M10.5 33.4H17.8" stroke="currentColor" stroke-width="4.2" stroke-linecap="round"/>

        {{-- Geometric R (open top bar, vertical right stem, mid bar, parallel diagonal leg) --}}
        <path d="M21 10.8H32.2C34 10.8 35.1 11.9 35.1 13.7V20C35.1 21.8 34 22.9 32.2 22.9H27.8L35.4 33.4" stroke="currentColor" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>

        {{-- Geometric S --}}
        <path d="M52.8 14.4V13.4C52.8 11.9 51.7 10.8 50.1 10.8H44.6C42.9 10.8 41.7 11.9 41.7 13.5V19.6C41.7 21.2 42.9 22.3 44.6 22.3H50.1C51.8 22.3 53 23.4 53 25V30.6C53 32.2 51.8 33.4 50.1 33.4H45.2C44 33.4 43 32.8 42.4 31.8L40.4 28.6" stroke="currentColor" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</span>
