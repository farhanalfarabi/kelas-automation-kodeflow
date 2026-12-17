@props([
    'variant' => 'beginner', // 'beginner' | 'expert' | 'employee'
    'titleLine1' => 'Beginner',
    'titleLine2' => 'Class',
    'description' => '',
    'image' => '',
    'imageAlt' => '',
    'modalKey' => null,
])

<article
    {{ $attributes->merge(['class' => 'ds-class-card ds-class-card--' . $variant]) }}
    @if ($modalKey)
        role="button"
        tabindex="0"
        data-open-modal="{{ $modalKey }}"
        aria-label="View {{ $titleLine1 }} {{ $titleLine2 }} details"
    @endif
>
    <div class="ds-class-card__notch">
        <span class="ds-icon-circle ds-icon-circle--{{ $variant }}" aria-hidden="true">
            <x-arrow-up-right stroke-width="1.9" />
        </span>
    </div>

    <h3 class="ds-class-card__title">
        {{ $titleLine1 }}<br>{{ $titleLine2 }}
    </h3>

    <p class="ds-class-card__desc">{{ $description }}</p>

    <div class="ds-class-card__media">
        <div class="ds-class-card__media-box">
            <img src="{{ asset($image) }}" alt="{{ $imageAlt ?: ($titleLine1 . ' ' . $titleLine2) }}" loading="lazy">
        </div>
    </div>
</article>
