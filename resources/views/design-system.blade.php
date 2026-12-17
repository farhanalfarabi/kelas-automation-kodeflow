@php
    $brandColors = [
        ['name' => 'Pink 50',  'token' => '--ds-pink-50',  'hex' => '#FFEAF6'],
        ['name' => 'Pink 100', 'token' => '--ds-pink-100', 'hex' => '#FFDAF1'],
        ['name' => 'Pink 200', 'token' => '--ds-pink-200', 'hex' => '#FF9BD9'],
        ['name' => 'Pink 300', 'token' => '--ds-pink-300', 'hex' => '#FF84CD'],
        ['name' => 'Pink 400', 'token' => '--ds-pink-400', 'hex' => '#FF54BE'],
        ['name' => 'Pink 500', 'token' => '--ds-pink-500', 'hex' => '#FF38AD'],
        ['name' => 'Pink 600', 'token' => '--ds-pink-600', 'hex' => '#D52F91'],
        ['name' => 'Pink 700', 'token' => '--ds-pink-700', 'hex' => '#C33B8D'],
        ['name' => 'Pink 800', 'token' => '--ds-pink-800', 'hex' => '#8B446D'],
    ];

    $neutralColors = [
        ['name' => 'Surface',  'token' => '--ds-surface',       'hex' => '#FFFFFF'],
        ['name' => 'Muted BG', 'token' => '--ds-surface-muted', 'hex' => '#FFF7FC'],
        ['name' => 'Divider',  'token' => '--ds-divider',       'hex' => '#F4F0F1'],
        ['name' => 'Ink',      'token' => '--ds-ink',           'hex' => '#0A0A0A'],
        ['name' => 'Ink Muted','token' => '--ds-ink-muted',     'hex' => '#4B3A44'],
    ];

    $spacings = [
        ['token' => 'space-1', 'val' => '~4px',  'pct' => '12%'],
        ['token' => 'space-2', 'val' => '~9px',  'pct' => '25%'],
        ['token' => 'space-3', 'val' => '~13px', 'pct' => '38%'],
        ['token' => 'space-4', 'val' => '~17px', 'pct' => '50%'],
        ['token' => 'space-5', 'val' => '~22px', 'pct' => '64%'],
        ['token' => 'space-6', 'val' => '~26px', 'pct' => '76%'],
        ['token' => 'space-8', 'val' => '~34px', 'pct' => '100%'],
    ];
@endphp

<x-layouts.mobile
    title="Design System — Kodeflow"
    description="Mobile-first design system documentation for Kodeflow Kelas Automation."
    active-page="design-system"
>
    {{-- Header --}}
    <header class="ds-header">
        <div class="ds-header__left">
            <a href="{{ url('/') }}" aria-label="Back to Landing Page">
                <x-brand-logo />
            </a>
            <nav aria-label="Primary navigation">
                <ul class="ds-nav-list">
                    <li><a href="{{ url('/') }}" class="ds-nav-link">Home</a></li>
                    <li><a href="#tokens" class="ds-nav-link">Tokens</a></li>
                    <li><a href="#components" class="ds-nav-link">Components</a></li>
                </ul>
            </nav>
        </div>
        <div class="ds-header__right">
            <x-pill-button variant="sm" href="{{ url('/') }}">
                Preview UI
            </x-pill-button>
        </div>
    </header>

    <main class="ds-doc">
        {{-- Intro --}}
        <section class="ds-doc__hero">
            <span class="ds-doc__eyebrow">Mobile-Only UI Kit &middot; v1.1</span>
            <h1 class="ds-doc__title">Kodeflow Design System</h1>
            <p class="ds-doc__lead">
                Sistem desain modular yang diekstrak langsung dari tampilan referensi <strong>9:16 (1125&times;2000)</strong>.
                Dikunci pada lebar maksimal <strong>430px</strong> agar selalu tampil rapi seperti layar mobile meskipun dibuka di desktop.
            </p>
        </section>

        {{-- Brand Identity --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Brand Identity</h2>
                <span class="ds-doc__section-meta">x-brand-logo</span>
            </div>
            <div class="ds-preview-box">
                <x-brand-logo variant="kodeflow" size="lg" />
                <div style="font-size: 11px; line-height: 1.5; color: var(--ds-ink-muted); max-width: 220px;">
                    <strong style="color: var(--ds-ink);">Kodeflow Monogram</strong><br>
                    Vector SVG geometris huruf <code>K</code> dengan aksen titik magenta <code>#FF38AD</code>. Varian lama <code>ars</code> tetap tersedia.
                </div>
            </div>
        </section>

        {{-- Color Palette --}}
        <section id="tokens" class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Brand Colors (Pink Ramp)</h2>
                <span class="ds-doc__section-meta">tap to copy</span>
            </div>
            <div class="ds-swatch-grid">
                @foreach ($brandColors as $color)
                    <button type="button" class="ds-swatch" data-copy="{{ $color['hex'] }}" title="Copy {{ $color['hex'] }}">
                        <span class="ds-swatch__chip" style="background-color: {{ $color['hex'] }};"></span>
                        <span class="ds-swatch__info">
                            <span class="ds-swatch__name">{{ $color['name'] }}</span>
                            <span class="ds-swatch__hex">{{ $color['hex'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>

            <div class="ds-doc__section-head" style="margin-top: 6px;">
                <h2 class="ds-doc__section-title">Neutral &amp; Surface</h2>
                <span class="ds-doc__section-meta">ds-tokens.css</span>
            </div>
            <div class="ds-swatch-grid">
                @foreach ($neutralColors as $color)
                    <button type="button" class="ds-swatch" data-copy="{{ $color['hex'] }}" title="Copy {{ $color['hex'] }}">
                        <span class="ds-swatch__chip" style="background-color: {{ $color['hex'] }};"></span>
                        <span class="ds-swatch__info">
                            <span class="ds-swatch__name">{{ $color['name'] }}</span>
                            <span class="ds-swatch__hex">{{ $color['hex'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </section>

        {{-- Typography --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Typography</h2>
                <span class="ds-doc__section-meta">Montserrat</span>
            </div>
            <div class="ds-type-list">
                <div class="ds-type-row">
                    <div class="ds-type-row__meta"><span>--ds-text-display</span><span>700 · ~29px · -0.02em</span></div>
                    <div style="font-size: var(--ds-text-display); font-weight: 700; line-height: 1.15; letter-spacing: -0.02em;">Level Up Your</div>
                </div>
                <div class="ds-type-row">
                    <div class="ds-type-row__meta"><span>--ds-text-h2</span><span>700 · ~16px</span></div>
                    <div style="font-size: var(--ds-text-h2); font-weight: 700;">Our Classes</div>
                </div>
                <div class="ds-type-row">
                    <div class="ds-type-row__meta"><span>--ds-text-h3</span><span>700 · ~14px</span></div>
                    <div style="font-size: var(--ds-text-h3); font-weight: 700;">Keep Creating Until You</div>
                </div>
                <div class="ds-type-row">
                    <div class="ds-type-row__meta"><span>--ds-text-stat</span><span>700 · ~13px</span></div>
                    <div style="font-size: var(--ds-text-stat); font-weight: 700;">2K+ MEMBERS · 500+ TUTORIALS</div>
                </div>
                <div class="ds-type-row">
                    <div class="ds-type-row__meta"><span>--ds-text-card-title</span><span>600 · ~12.4px</span></div>
                    <div style="font-size: var(--ds-text-card-title); font-weight: 600;">Beginner Class</div>
                </div>
                <div class="ds-type-row">
                    <div class="ds-type-row__meta"><span>--ds-text-caption</span><span>600 · ~8.1px</span></div>
                    <div style="font-size: var(--ds-text-caption); font-weight: 600;">Here is our types of design classes that will accompany you.</div>
                </div>
            </div>
        </section>

        {{-- Spacing & Radii --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Spacing Scale</h2>
                <span class="ds-doc__section-meta">cqi proportional</span>
            </div>
            <div class="ds-token-bars">
                @foreach ($spacings as $s)
                    <div class="ds-token-bar">
                        <span>--ds-{{ $s['token'] }}</span>
                        <span class="ds-token-bar__fill" style="width: {{ $s['pct'] }};"></span>
                        <span style="text-align: right; color: var(--ds-ink-muted);">{{ $s['val'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="ds-doc__section-head" style="margin-top: 8px;">
                <h2 class="ds-doc__section-title">Border Radii</h2>
                <span class="ds-doc__section-meta">4 tokens</span>
            </div>
            <div class="ds-radius-grid">
                <div class="ds-radius-item" style="border-radius: 10px;"><strong>sm</strong><span>10px</span></div>
                <div class="ds-radius-item" style="border-radius: 15px;"><strong>card</strong><span>15px</span></div>
                <div class="ds-radius-item" style="border-radius: 23px;"><strong>frame</strong><span>23px</span></div>
                <div class="ds-radius-item" style="border-radius: 999px;"><strong>pill</strong><span>999px</span></div>
            </div>
        </section>

        {{-- Buttons --}}
        <section id="components" class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Buttons &amp; Controls</h2>
                <span class="ds-doc__section-meta">x-pill-button</span>
            </div>
            <div class="ds-preview-box">
                <x-pill-button variant="sm">Contact Us</x-pill-button>
                <x-pill-button variant="lg">LETS JOIN<br>WITH US</x-pill-button>
            </div>
            <div class="ds-preview-box">
                <span class="ds-icon-circle ds-icon-circle--beginner"><x-arrow-up-right stroke-width="1.9" /></span>
                <span class="ds-icon-circle ds-icon-circle--expert"><x-arrow-up-right stroke-width="1.9" /></span>
                <span class="ds-icon-circle ds-icon-circle--employee"><x-arrow-up-right stroke-width="1.9" /></span>
            </div>
        </section>

        {{-- Decorative Accents --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Decorative Accents</h2>
                <span class="ds-doc__section-meta">x-decor</span>
            </div>
            <div class="ds-decor-grid">
                <div class="ds-decor-cell">
                    <x-decor name="hashtag" style="width: 28px;" />
                    <span class="ds-decor-cell__label">hashtag</span>
                </div>
                <div class="ds-decor-cell">
                    <x-decor name="arrow-pill" style="margin: 0; transform: none;" />
                    <span class="ds-decor-cell__label">arrow-pill</span>
                </div>
                <div class="ds-decor-cell">
                    <x-decor name="starburst" style="width: 36px;" />
                    <span class="ds-decor-cell__label">starburst</span>
                </div>
                <div class="ds-decor-cell">
                    <x-decor name="sparkles" style="width: 40px;" />
                    <span class="ds-decor-cell__label">sparkles</span>
                </div>
                <div class="ds-decor-cell">
                    <x-decor name="blob" style="width: 38px;" />
                    <span class="ds-decor-cell__label">blob</span>
                </div>
            </div>
        </section>

        {{-- Class Cards --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Notched Class Cards</h2>
                <span class="ds-doc__section-meta">x-class-card</span>
            </div>
            <div class="ds-frame-box" style="padding: 12px 10px;">
                <div class="ds-classes__grid" style="margin-top: 0;">
                    <x-class-card
                        variant="beginner"
                        title-line-1="Beginner"
                        title-line-2="Class"
                        description="Soft pink tint · dark ink"
                        image="images/class-beginner.png"
                    />
                    <x-class-card
                        variant="expert"
                        title-line-1="Expert"
                        title-line-2="Class"
                        description="Medium pink · dark ink"
                        image="images/class-expert.png"
                    />
                    <x-class-card
                        variant="employee"
                        title-line-1="Employee"
                        title-line-2="Class"
                        description="Vibrant pink · white ink"
                        image="images/class-employee.png"
                    />
                </div>
            </div>
        </section>

        {{-- Automation Tool Icons --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Tool Icons &amp; Cards</h2>
                <span class="ds-doc__section-meta">x-tool-card</span>
            </div>
            <div class="ds-tool-grid">
                <x-tool-card icon="n8n" name="n8n" role="Workflow automation" tag="Core" />
                <x-tool-card icon="supabase" name="Supabase" role="Postgres & API" tag="DB" />
                <x-tool-card icon="openai" name="AI Agent" role="Smart flow LLM" tag="AI" />
                <x-tool-card icon="whatsapp" name="WhatsApp" role="Auto-reply bot" />
                <x-tool-card icon="sheets" name="Google Sheets" role="Sync data otomatis" />
                <x-tool-card icon="webhook" name="Webhook" role="Trigger & HTTP" />
                <x-tool-card icon="telegram" name="Telegram" role="Notifikasi instan" />
                <x-tool-card icon="gmail" name="Gmail" role="Email otomatis" />
            </div>
        </section>

        {{-- Schedule Card & Badges --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Schedule &amp; Badges</h2>
                <span class="ds-doc__section-meta">ds-schedule-card</span>
            </div>
            <div class="ds-preview-box" style="justify-content: flex-start; gap: 8px;">
                <span class="ds-badge"><span class="ds-badge__dot ds-badge__dot--live"></span>Live Online</span>
                <span class="ds-badge"><span class="ds-badge__dot"></span>Mentor Kelas</span>
                <span class="ds-tag">n8n</span>
                <span class="ds-tag">Supabase</span>
            </div>
            <div class="ds-schedule-card">
                <div class="ds-schedule-card__cal">
                    <span class="ds-schedule-card__day">26</span>
                    <span class="ds-schedule-card__month">DES</span>
                </div>
                <div class="ds-schedule-card__info">
                    <div class="ds-schedule-card__date">
                        <span class="ds-badge__dot ds-badge__dot--live"></span>
                        <span>Sabtu, 26 Desember 2026</span>
                    </div>
                    <div class="ds-schedule-card__meta">
                        <span>Pukul 13:00 WIB</span>
                        <span class="ds-schedule-card__meet"><x-tool-icon name="gmeet" /><span>Online via GMeet</span></span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Mobile-Only Architecture Note --}}
        <section class="ds-doc__section">
            <div class="ds-doc__section-head">
                <h2 class="ds-doc__section-title">Mobile-Only Lock</h2>
                <span class="ds-doc__section-meta">x-layouts.mobile</span>
            </div>
            <div class="ds-code-note">
                Semua halaman dibungkus dalam <code>.ds-stage</code> (latar <code>#FFEAF6</code>) dan <code>.ds-shell</code>
                dengan <code>max-width: 430px</code> serta <code>container-type: inline-size</code>. Tidak ada breakpoint desktop
                yang melebarkan layout, sehingga proporsi UI tetap identik di ponsel 360px maupun layar desktop 4K.
            </div>
        </section>
    </main>

    <x-site-footer />

    @push('modals')
        <div class="ds-toast" id="ds-toast" role="status" aria-live="polite"></div>
    @endpush

    @push('scripts')
        <script>
            (() => {
                const toast = document.getElementById('ds-toast');
                let timer;
                document.querySelectorAll('[data-copy]').forEach((btn) => {
                    btn.addEventListener('click', async () => {
                        const value = btn.dataset.copy;
                        try {
                            await navigator.clipboard.writeText(value);
                        } catch (_) {}
                        toast.textContent = `Copied ${value}`;
                        toast.classList.add('is-visible');
                        clearTimeout(timer);
                        timer = setTimeout(() => toast.classList.remove('is-visible'), 1600);
                    });
                });
            })();
        </script>
    @endpush
</x-layouts.mobile>
