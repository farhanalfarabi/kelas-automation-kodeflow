@props([
    'icon' => 'n8n',
    'name' => 'n8n',
    'role' => 'Workflow Automation',
    'tag' => null,
])

<div {{ $attributes->merge(['class' => 'ds-tool-card']) }}>
    <div class="ds-tool-card__icon">
        <x-tool-icon :name="$icon" />
    </div>
    <div class="ds-tool-card__body">
        <div class="ds-tool-card__head">
            <h3 class="ds-tool-card__name">{{ $name }}</h3>
            @if ($tag)
                <span class="ds-tool-card__tag">{{ $tag }}</span>
            @endif
        </div>
        <p class="ds-tool-card__role">{{ $role }}</p>
    </div>
</div>
