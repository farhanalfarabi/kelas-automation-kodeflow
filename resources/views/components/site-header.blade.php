@props(['active' => 'home'])

<header class="ds-header">
    <div class="ds-header__left">
        <a href="{{ url('/') }}" aria-label="ARS Home">
            <x-brand-logo />
        </a>

        <nav aria-label="Primary navigation">
            <ul class="ds-nav-list">
                <li>
                    <a href="{{ url('/') }}" class="ds-nav-link {{ $active === 'home' ? 'is-active' : '' }}">Home</a>
                </li>
                <li>
                    <a href="{{ url('/#our-classes') }}" class="ds-nav-link">Store</a>
                </li>
                <li>
                    <a href="{{ url('/design-system') }}" class="ds-nav-link {{ $active === 'design-system' ? 'is-active' : '' }}">About Us</a>
                </li>
            </ul>
        </nav>
    </div>

    <div class="ds-header__right">
        <a href="{{ url('/#our-classes') }}" class="ds-nav-link">Class</a>
        <x-pill-button variant="sm" data-open-modal="contact">
            Contact Us
        </x-pill-button>
    </div>
</header>
