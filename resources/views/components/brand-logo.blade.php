@props(['size' => 'md'])

<span {{ $attributes->merge(['class' => 'ds-logo' . ($size === 'lg' ? ' ds-logo--lg' : '')]) }}>
    <img
        src="{{ asset('images/kodeflow-logo.png') }}"
        alt="Kodeflow"
        class="ds-logo__img"
        width="828"
        height="183"
    >
</span>
