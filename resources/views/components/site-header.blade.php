@props(['active' => 'home'])

<header class="ds-header">
    <div class="ds-header__left">
        <a href="{{ url('/') }}" class="ds-brand-link" aria-label="Kodeflow Kelas Automation">
            <x-brand-logo variant="kodeflow" />
            <span class="ds-brand-text">Kodeflow</span>
        </a>

        <nav aria-label="Primary navigation">
            <ul class="ds-nav-list">
                <li>
                    <a href="{{ url('/#materi') }}" class="ds-nav-link">Materi</a>
                </li>
                <li>
                    <a href="{{ url('/#silabus') }}" class="ds-nav-link">Silabus</a>
                </li>
                <li>
                    <a href="{{ url('/#mentor') }}" class="ds-nav-link">Mentor</a>
                </li>
            </ul>
        </nav>
    </div>

    <div class="ds-header__right">
        <x-pill-button variant="sm" data-open-modal="register">
            Daftar
        </x-pill-button>
    </div>
</header>
