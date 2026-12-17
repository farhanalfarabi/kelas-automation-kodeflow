@props([
    'variant' => 'sm', // 'sm' | 'lg'
    'href' => null,
    'type' => 'button',
])

@php
    $classes = 'ds-pill-btn ds-pill-btn--' . $variant;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($variant === 'lg')
            <span class="ds-pill-btn__label">{{ $slot }}</span>
            <span class="ds-pill-btn__circle">
                <x-arrow-up-right stroke-width="1.9" />
            </span>
        @else
            <span>{{ $slot }}</span>
            <x-arrow-up-right class="ds-pill-btn__icon" stroke-width="1.7" />
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($variant === 'lg')
            <span class="ds-pill-btn__label">{{ $slot }}</span>
            <span class="ds-pill-btn__circle">
                <x-arrow-up-right stroke-width="1.9" />
            </span>
        @else
            <span>{{ $slot }}</span>
            <x-arrow-up-right class="ds-pill-btn__icon" stroke-width="1.7" />
        @endif
    </button>
@endif
