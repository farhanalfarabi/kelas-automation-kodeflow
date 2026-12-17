@php
    $waNumber = '6285733235489';
    $waAskUrl = "https://wa.me/{$waNumber}?text=" . rawurlencode('Halo admin Kodeflow, saya ingin bertanya mengenai Kelas Automation bersama Muhammad Bustomy, S.Kom (26 Desember, 13:00 WIB).');

    $tools = [
        ['icon' => 'n8n',      'name' => 'n8n',            'role' => 'Visual workflow automation', 'tag' => 'Core'],
        ['icon' => 'supabase', 'name' => 'Supabase',       'role' => 'Database Postgres & API',    'tag' => 'DB'],
        ['icon' => 'openai',   'name' => 'AI Agent / LLM', 'role' => 'Asisten AI & smart flow',    'tag' => 'AI'],
        ['icon' => 'whatsapp', 'name' => 'WhatsApp API',   'role' => 'Auto-reply & CS bot',        'tag' => null],
        ['icon' => 'sheets',   'name' => 'Google Sheets',  'role' => 'Sinkronisasi data otomatis', 'tag' => null],
        ['icon' => 'webhook',  'name' => 'Webhook & API',  'role' => 'Trigger & HTTP request',     'tag' => null],
        ['icon' => 'telegram', 'name' => 'Telegram Bot',   'role' => 'Notifikasi & alert instan',  'tag' => null],
        ['icon' => 'gmail',    'name' => 'Gmail / SMTP',   'role' => 'Kirim email otomatis',       'tag' => null],
    ];

    $syllabus = [
        [
            'num' => '01',
            'title' => 'Pengenalan Automation & Setup n8n',
            'points' => [
                'Mindset workflow automation: pekerjaan apa saja yang bisa diotomatisasi',
                'Cara akses & setup n8n (Cloud / Self-Host) siap pakai',
                'Memahami node dasar: Trigger, Action, Set/Edit Fields & IF',
            ],
            'tags' => ['n8n', 'Fundamental', 'Workflow'],
        ],
        [
            'num' => '02',
            'title' => 'Trigger, Webhook & HTTP REST API',
            'points' => [
                'Menangkap data real-time dari form atau aplikasi lewat Webhook',
                'Membaca & memetakan struktur data JSON tanpa bingung',
                'Menghubungkan layanan eksternal menggunakan HTTP Request node',
            ],
            'tags' => ['Webhook', 'REST API', 'JSON'],
        ],
        [
            'num' => '03',
            'title' => 'Integrasi Database dengan Supabase',
            'points' => [
                'Membuat project, tabel, dan API key di Supabase',
                'Simpan, baca, dan update data otomatis langsung dari workflow n8n',
                'Studi kasus pencatatan leads / peserta kelas secara otomatis',
            ],
            'tags' => ['Supabase', 'PostgreSQL', 'CRUD'],
        ],
        [
            'num' => '04',
            'title' => 'Sinkronisasi Google Sheets & Email',
            'points' => [
                'Rekap data dari Webhook & Supabase ke Google Sheets real-time',
                'Kirim email konfirmasi, reminder, atau invoice otomatis via Gmail/SMTP',
                'Penjadwalan workflow harian/mingguan dengan Schedule Trigger',
            ],
            'tags' => ['Google Sheets', 'Gmail', 'Scheduler'],
        ],
        [
            'num' => '05',
            'title' => 'Membangun AI Agent & Bot Chat',
            'points' => [
                'Integrasi AI / LLM di dalam n8n untuk merespons pesan secara cerdas',
                'Membuat alur auto-reply & notifikasi ke WhatsApp API / Telegram Bot',
                'Menghubungkan AI Agent dengan konteks data dari Supabase',
            ],
            'tags' => ['AI Agent', 'WhatsApp', 'Telegram'],
        ],
        [
            'num' => '06',
            'title' => 'Studi Kasus, Error Handling & Deploy',
            'points' => [
                'End-to-end demo: Form → AI Agent → Supabase → Notifikasi WA',
                'Menangani error & membuat alert otomatis jika workflow gagal',
                'Best practices keamanan API key & aktivasi workflow production',
            ],
            'tags' => ['Live Demo', 'Best Practice'],
        ],
    ];

    $faqs = [
        [
            'q' => 'Apakah kelas ini cocok untuk pemula tanpa latar belakang coding?',
            'a' => 'Ya, sangat cocok! n8n menggunakan tampilan visual berbasis node (drag & connect) dan materi dibawakan bertahap dari dasar sehingga mudah diikuti pemula maupun non-programmer.',
        ],
        [
            'q' => 'Kapan jadwal kelasnya dan lewat platform apa?',
            'a' => 'Kelas dilaksanakan secara live pada hari Sabtu, 26 Desember 2026 pukul 13:00 WIB, online via Google Meet. Link GMeet akan dibagikan melalui grup WhatsApp peserta sebelum sesi dimulai.',
        ],
        [
            'q' => 'Apakah perlu menyiapkan akun n8n dan Supabase berbayar?',
            'a' => 'Tidak wajib. Kita akan memanfaatkan paket gratis (free tier) untuk praktik Supabase dan opsi trial/self-host n8n yang akan dipandu langsung sebelum dan saat kelas.',
        ],
        [
            'q' => 'Apa saja yang perlu saya siapkan sebelum ikut kelas?',
            'a' => 'Cukup laptop/PC dengan koneksi internet stabil, browser modern (Chrome/Edge), serta akun Google aktif untuk bergabung di Google Meet dan praktik Google Sheets.',
        ],
        [
            'q' => 'Kalau tertinggal atau bingung saat praktik, apakah dibantu?',
            'a' => 'Tentu! Tersedia sesi tanya jawab langsung bersama Muhammad Bustomy, S.Kom selama live GMeet serta pendampingan lanjutan di grup WhatsApp eksklusif peserta.',
        ],
    ];
@endphp

<x-layouts.mobile
    title="Kelas Automation — Bersama Muhammad Bustomy, S.Kom | Kodeflow"
    description="Ikuti Kelas Automation bersama Muhammad Bustomy, S.Kom. Sabtu, 26 Desember pukul 13:00 WIB online via Google Meet. Belajar n8n, Supabase, AI Agent, WhatsApp Bot, dan lainnya."
    stage-class="ds-stage--with-sticky"
>
    {{-- Header --}}
    <x-site-header />

    <main>
        {{-- 1. HERO SECTION --}}
        <section id="beranda" class="ds-course-hero" aria-labelledby="hero-heading">
            <span class="ds-badge">
                <span class="ds-badge__dot ds-badge__dot--live" aria-hidden="true"></span>
                Live Online Class &middot; Kodeflow
            </span>

            <h1 id="hero-heading" class="ds-course-hero__headline">
                <span class="ds-hero__line ds-hero__line--1" style="padding-right: 2.5cqi;">
                    <x-decor name="hashtag" class="ds-hero__hash" />
                    <span>Kelas Automation</span>
                </span>
                <span class="ds-hero__line">
                    <span>Bangun</span>
                    <x-decor name="arrow-pill" />
                    <span>Alur Kerja</span>
                </span>
                <span class="ds-hero__line ds-hero__line--3">
                    <span>Serba Otomatis</span>
                    <x-decor name="starburst" class="ds-course-hero__star" />
                </span>
            </h1>

            <p class="ds-course-hero__sub">
                Pelajari cara menghubungkan <strong>n8n, Supabase, AI Agent</strong>, hingga <strong>WhatsApp Bot</strong> tanpa pusing koding manual — bersama <strong>Muhammad Bustomy, S.Kom</strong>.
            </p>

            {{-- Schedule Card (26 Desember, 13:00 WIB, Online via GMeet) --}}
            <div class="ds-schedule-card" aria-label="Jadwal Kelas Automation">
                <div class="ds-schedule-card__cal" aria-hidden="true">
                    <span class="ds-schedule-card__day">26</span>
                    <span class="ds-schedule-card__month">DES</span>
                </div>
                <div class="ds-schedule-card__info">
                    <div class="ds-schedule-card__date">
                        <span class="ds-badge__dot ds-badge__dot--live" aria-hidden="true"></span>
                        <span>Sabtu, 26 Desember 2026</span>
                    </div>
                    <div class="ds-schedule-card__meta">
                        <span>Pukul 13:00 WIB</span>
                        <span aria-hidden="true">&bull;</span>
                        <span class="ds-schedule-card__meet">
                            <x-tool-icon name="gmeet" />
                            <span>Online via GMeet</span>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Stats + Primary Pill CTA (Signature Design System Row) --}}
            <div class="ds-hero__meta" style="margin-top: 2px;">
                <div class="ds-hero__stats" aria-label="Ringkasan kelas">
                    <span class="ds-hero__stats-lead">Live Praktik</span>
                    <strong class="ds-hero__stats-item">6 BAB SILABUS</strong>
                    <strong class="ds-hero__stats-item">8+ TOOLS MODERN</strong>
                </div>

                <x-pill-button variant="lg" data-open-modal="register" aria-label="Daftar Kelas Automation sekarang">
                    DAFTAR<br>SEKARANG
                </x-pill-button>
            </div>

            {{-- Crisp Pastel n8n Workflow Diagram Preview --}}
            <div class="ds-workflow" aria-label="Contoh alur kerja automation n8n">
                <div class="ds-workflow__bar">
                    <span class="ds-workflow__dots" aria-hidden="true"><span></span><span></span><span></span></span>
                    <span>order-automation.n8n</span>
                    <span class="ds-workflow__status">
                        <span class="ds-badge__dot ds-badge__dot--live" style="width:5px;height:5px;box-shadow:none;"></span>
                        Active
                    </span>
                </div>
                <div class="ds-workflow__nodes">
                    <div class="ds-wf-node">
                        <div class="ds-wf-node__box">
                            <x-tool-icon name="webhook" />
                        </div>
                        <span class="ds-wf-node__label">Webhook</span>
                        <span class="ds-wf-node__sub">Trigger</span>
                    </div>

                    <svg class="ds-wf-edge" viewBox="0 0 24 12" fill="none" aria-hidden="true">
                        <path d="M1 6H19M19 6L15 2.5M19 6L15 9.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    <div class="ds-wf-node">
                        <div class="ds-wf-node__box ds-wf-node__box--accent">
                            <x-tool-icon name="openai" />
                        </div>
                        <span class="ds-wf-node__label">AI Agent</span>
                        <span class="ds-wf-node__sub">Proses</span>
                    </div>

                    <svg class="ds-wf-edge" viewBox="0 0 24 12" fill="none" aria-hidden="true">
                        <path d="M1 6H19M19 6L15 2.5M19 6L15 9.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    <div class="ds-wf-node">
                        <div class="ds-wf-node__box">
                            <x-tool-icon name="supabase" />
                        </div>
                        <span class="ds-wf-node__label">Supabase</span>
                        <span class="ds-wf-node__sub">Simpan DB</span>
                    </div>

                    <svg class="ds-wf-edge" viewBox="0 0 24 12" fill="none" aria-hidden="true">
                        <path d="M1 6H19M19 6L15 2.5M19 6L15 9.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    <div class="ds-wf-node">
                        <div class="ds-wf-node__box">
                            <x-tool-icon name="whatsapp" />
                        </div>
                        <span class="ds-wf-node__label">WhatsApp</span>
                        <span class="ds-wf-node__sub">Auto-Reply</span>
                    </div>
                </div>
            </div>

            {{-- Summary Checklist (inspired by kursus.kodeflow.id) --}}
            <div class="ds-checklist-card">
                <div class="ds-checklist-card__label">
                    <span class="ds-badge__dot" aria-hidden="true"></span>
                    Materi yang Didapat
                </div>
                <ul class="ds-checklist">
                    @foreach ([
                        'Live sesi praktik langsung via Google Meet (26 Des, 13:00 WIB)',
                        '6 Bab silabus terstruktur + contoh template workflow n8n',
                        'Integrasi nyata: n8n, Supabase, AI Agent, Sheets & WA Bot',
                        'Grup WhatsApp eksklusif, support mentor & E-Sertifikat',
                    ] as $point)
                        <li>
                            <span class="ds-check-icon" aria-hidden="true">
                                <svg viewBox="0 0 12 12" fill="none"><path d="M2.5 6.2L4.9 8.6L9.5 3.6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- 2. MATERI & TOOLS TECH STACK --}}
        <section id="materi" class="ds-course-section" aria-labelledby="materi-heading">
            <div class="ds-frame-box" style="padding: 16px 12px 14px;">
                <div class="ds-sec-head" style="margin-bottom: 12px;">
                    <span class="ds-badge"><span class="ds-badge__dot"></span>Tech Stack Automation</span>
                    <h2 id="materi-heading" class="ds-sec-head__title">Materi &amp; Tools Modern.</h2>
                    <p class="ds-sec-head__sub">
                        Semua ekosistem automation populer yang akan kamu pelajari dan hubungkan langsung selama kelas.
                    </p>
                </div>

                <div class="ds-tool-grid">
                    @foreach ($tools as $tool)
                        <x-tool-card
                            :icon="$tool['icon']"
                            :name="$tool['name']"
                            :role="$tool['role']"
                            :tag="$tool['tag']"
                        />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 3. SILABUS PRAKTIK 6 BAB (Accordion) --}}
        <section id="silabus" class="ds-course-section" aria-labelledby="silabus-heading">
            <div class="ds-sec-head">
                <span class="ds-badge"><span class="ds-badge__dot"></span>Kurikulum</span>
                <h2 id="silabus-heading" class="ds-sec-head__title">Silabus Praktik 6 Bab.</h2>
                <p class="ds-sec-head__sub">
                    Disusun runtut dari pengenalan n8n sampai integrasi database Supabase dan AI Agent siap pakai.
                </p>
            </div>

            <div class="ds-accordion" data-accordion="syllabus">
                @foreach ($syllabus as $index => $bab)
                    @php $isOpen = $index === 0; @endphp
                    <div class="ds-acc-item {{ $isOpen ? 'is-open' : '' }}">
                        <button
                            type="button"
                            class="ds-acc-trigger"
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                            aria-controls="silabus-panel-{{ $bab['num'] }}"
                        >
                            <span class="ds-acc-trigger__left">
                                <span class="ds-acc-num">{{ $bab['num'] }}</span>
                                <span class="ds-acc-title">{{ $bab['title'] }}</span>
                            </span>
                            <span class="ds-acc-plus" aria-hidden="true">+</span>
                        </button>
                        <div class="ds-acc-panel" id="silabus-panel-{{ $bab['num'] }}" @unless($isOpen) hidden @endunless>
                            <ul class="ds-acc-points">
                                @foreach ($bab['points'] as $pt)
                                    <li>{{ $pt }}</li>
                                @endforeach
                            </ul>
                            <div class="ds-acc-tags">
                                @foreach ($bab['tags'] as $tag)
                                    <span class="ds-tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 4. COCOK UNTUK SIAPA (Signature 3 Notched Cards from Design System) --}}
        <section id="untuk-siapa" class="ds-course-section" aria-labelledby="audience-heading">
            <div class="ds-frame-box ds-classes">
                <div class="ds-classes__head">
                    <h2 id="audience-heading" class="ds-classes__title">Cocok Untuk</h2>
                    <p class="ds-classes__subtitle">
                        Dirancang fleksibel untuk pemula hingga praktisi yang ingin kerja lebih efisien.
                    </p>
                </div>

                <div class="ds-classes__grid">
                    <x-class-card
                        variant="beginner"
                        title-line-1="Pemula"
                        title-line-2="No-Code"
                        description="Baru belajar otomasi dari nol tanpa ribet"
                        image="images/class-beginner.png"
                        modal-key="register"
                    />
                    <x-class-card
                        variant="expert"
                        title-line-1="Tech &"
                        title-line-2="Developer"
                        description="Percepat workflow dengan n8n & Supabase"
                        image="images/class-expert.png"
                        modal-key="register"
                    />
                    <x-class-card
                        variant="employee"
                        title-line-1="Bisnis &"
                        title-line-2="Karyawan"
                        description="Hemat waktu tugas rutin dengan AI & bot"
                        image="images/class-employee.png"
                        modal-key="register"
                    />
                </div>

                <div class="ds-classes__quote">
                    <x-decor name="sparkles" class="ds-classes__sparkle" />
                    <div class="ds-classes__quote-body">
                        <p class="ds-classes__quote-title">
                            Otomatisasi Kerja Rutin,<br>Fokus ke Hasil Terbaik
                        </p>
                        <p class="ds-classes__quote-credit">
                            Kelas Automation &middot; Kodeflow<br>
                            26 Desember 2026 &bull; 13:00 WIB
                        </p>
                    </div>
                    <x-decor name="blob" class="ds-classes__blob" />
                </div>
            </div>
        </section>

        {{-- 5. MENTOR PROFILE (with photo) --}}
        <section id="mentor" class="ds-course-section" aria-labelledby="mentor-heading">
            <div class="ds-frame-box ds-mentor-card">
                <span class="ds-badge"><span class="ds-badge__dot"></span>Mentor Kelas</span>
                <h2 id="mentor-heading" class="ds-sec-head__title" style="margin-top: 8px; text-align: center;">
                    Belajar Langsung dari Praktisi.
                </h2>

                <div class="ds-mentor-card__avatar-wrap">
                    <img
                        src="{{ asset('images/mentor-bustomy.png') }}"
                        alt="Foto Muhammad Bustomy, S.Kom — Mentor Kelas Automation Kodeflow"
                        class="ds-mentor-card__avatar"
                        width="248"
                        height="248"
                    >
                </div>

                <h3 class="ds-mentor-card__name">Muhammad Bustomy, S.Kom</h3>
                <p class="ds-mentor-card__role">Founder &amp; Praktisi Automation &middot; kodeflow.id</p>

                <p class="ds-mentor-card__bio">
                    Membimbing kamu membangun alur kerja automation modern dari nol hingga siap digunakan di kebutuhan nyata. Berpengalaman mengembangkan sistem digital, integrasi API, dan solusi otomasi bisnis bersama PT Kodeflow Digital Indonesia.
                </p>

                <ul class="ds-mentor-card__highlights">
                    @foreach ([
                        'Founder di PT Kodeflow Digital Indonesia',
                        'Praktisi aktif sistem digital & workflow automation',
                        'Pendampingan langsung saat live Q&A & grup WhatsApp',
                    ] as $hl)
                        <li>
                            <span class="ds-check-icon" aria-hidden="true">
                                <svg viewBox="0 0 12 12" fill="none"><path d="M2.5 6.2L4.9 8.6L9.5 3.6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span>{{ $hl }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- 6. FASILITAS --}}
        <section class="ds-course-section" aria-labelledby="benefit-heading">
            <div class="ds-sec-head">
                <span class="ds-badge"><span class="ds-badge__dot"></span>Fasilitas</span>
                <h2 id="benefit-heading" class="ds-sec-head__title">Apa yang Kamu Dapat?</h2>
            </div>

            <div class="ds-benefit-grid">
                <div class="ds-benefit-card">
                    <span class="ds-benefit-card__icon" aria-hidden="true">
                        <x-tool-icon name="gmeet" />
                    </span>
                    <h3 class="ds-benefit-card__title">Live via Google Meet</h3>
                    <p class="ds-benefit-card__desc">Belajar interaktif bareng mentor &amp; tanya jawab langsung saat praktik.</p>
                </div>
                <div class="ds-benefit-card">
                    <span class="ds-benefit-card__icon" aria-hidden="true">
                        <x-tool-icon name="n8n" />
                    </span>
                    <h3 class="ds-benefit-card__title">Template Workflow</h3>
                    <p class="ds-benefit-card__desc">Dapatkan file JSON workflow n8n siap import &amp; modifikasi sendiri.</p>
                </div>
                <div class="ds-benefit-card">
                    <span class="ds-benefit-card__icon" aria-hidden="true">
                        <x-tool-icon name="whatsapp" />
                    </span>
                    <h3 class="ds-benefit-card__title">Grup WA Eksklusif</h3>
                    <p class="ds-benefit-card__desc">Komunitas diskusi &amp; bantuan saat kamu stuck setelah kelas selesai.</p>
                </div>
                <div class="ds-benefit-card">
                    <span class="ds-benefit-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M8.5 12.5L7 21l5-2.5L17 21l-1.5-8.5"/></svg>
                    </span>
                    <h3 class="ds-benefit-card__title">E-Sertifikat Resmi</h3>
                    <p class="ds-benefit-card__desc">Sertifikat keikutsertaan dari PT Kodeflow Digital Indonesia.</p>
                </div>
            </div>
        </section>

        {{-- 7. HARGA / INVESTASI --}}
        <section id="harga" class="ds-course-section" aria-labelledby="harga-heading">
            <div class="ds-sec-head ds-sec-head--center">
                <span class="ds-badge"><span class="ds-badge__dot"></span>Investasi Kelas</span>
                <h2 id="harga-heading" class="ds-sec-head__title">Satu Kali Bayar.</h2>
                <p class="ds-sec-head__sub">
                    Akses penuh sesi live praktik, materi, template workflow n8n, dan pendampingan mentor.
                </p>
            </div>

            <div class="ds-frame-box ds-price-card">
                <span class="ds-badge" style="background-color: #ffdaf1; border-color: rgba(195, 59, 141, 0.35);">
                    Full Access &middot; Live Online Class
                </span>

                <div class="ds-price-card__amount-wrap" aria-label="Harga seratus ribu rupiah">
                    <span class="ds-price-card__currency">Rp</span>
                    <span class="ds-price-card__amount">100.000</span>
                </div>
                <p class="ds-price-card__note">Per peserta &middot; sekali bayar, tanpa biaya tambahan</p>

                <div class="ds-price-card__divider" aria-hidden="true"></div>

                <ul class="ds-checklist">
                    @foreach ([
                        'Live sesi via Google Meet (26 Des 2026, 13:00 WIB)',
                        '6 Bab silabus & praktik langsung 8+ tools automation',
                        'Template file JSON workflow n8n siap pakai',
                        'Grup WhatsApp eksklusif & Q&A bersama mentor',
                        'E-Sertifikat resmi PT Kodeflow Digital Indonesia',
                    ] as $inc)
                        <li>
                            <span class="ds-check-icon" aria-hidden="true">
                                <svg viewBox="0 0 12 12" fill="none"><path d="M2.5 6.2L4.9 8.6L9.5 3.6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span>{{ $inc }}</span>
                        </li>
                    @endforeach
                </ul>

                <button type="button" class="ds-btn-primary" data-open-modal="register">
                    <span>Daftar Sekarang &mdash; Rp 100.000</span>
                    <x-arrow-up-right style="width: 15px; height: 15px;" stroke-width="2.1" />
                </button>
            </div>
        </section>

        {{-- 8. FAQ --}}
        <section id="faq" class="ds-course-section" aria-labelledby="faq-heading">
            <div class="ds-sec-head">
                <span class="ds-badge"><span class="ds-badge__dot"></span>FAQ</span>
                <h2 id="faq-heading" class="ds-sec-head__title">Pertanyaan Umum.</h2>
            </div>

            <div class="ds-accordion" data-accordion="faq">
                @foreach ($faqs as $i => $item)
                    <div class="ds-acc-item">
                        <button
                            type="button"
                            class="ds-acc-trigger"
                            aria-expanded="false"
                            aria-controls="faq-panel-{{ $i }}"
                        >
                            <span class="ds-acc-title">{{ $item['q'] }}</span>
                            <span class="ds-acc-plus" aria-hidden="true">+</span>
                        </button>
                        <div class="ds-acc-panel" id="faq-panel-{{ $i }}" hidden>
                            <p class="ds-acc-answer">{{ $item['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 9. FINAL CTA + LIVE COUNTDOWN --}}
        <section id="daftar" class="ds-course-section ds-course-section--last" aria-labelledby="cta-heading">
            <div class="ds-frame-box ds-cta-box">
                <span class="ds-badge" style="background-color: #ffffff;">
                    <span class="ds-badge__dot ds-badge__dot--live"></span>
                    26 Desember &middot; 13:00 WIB
                </span>

                <h2 id="cta-heading" class="ds-cta-box__title">
                    Siap Bangun Workflow Automation Pertamamu?
                </h2>
                <p class="ds-cta-box__sub">
                    Amankan kursimu sekarang sebelum kelas online via Google Meet bersama Muhammad Bustomy, S.Kom dimulai.
                </p>

                <div class="ds-countdown" aria-label="Hitung mundur kelas dimulai">
                    <div class="ds-countdown__unit">
                        <span class="ds-countdown__val" id="cd-days">00</span>
                        <span class="ds-countdown__lbl">Hari</span>
                    </div>
                    <div class="ds-countdown__unit">
                        <span class="ds-countdown__val" id="cd-hours">00</span>
                        <span class="ds-countdown__lbl">Jam</span>
                    </div>
                    <div class="ds-countdown__unit">
                        <span class="ds-countdown__val" id="cd-mins">00</span>
                        <span class="ds-countdown__lbl">Menit</span>
                    </div>
                    <div class="ds-countdown__unit">
                        <span class="ds-countdown__val" id="cd-secs">00</span>
                        <span class="ds-countdown__lbl">Detik</span>
                    </div>
                </div>

                <div class="ds-cta-box__actions">
                    <button type="button" class="ds-btn-primary" data-open-modal="register">
                        <span>Daftar Sekarang &mdash; Rp 100.000</span>
                        <x-arrow-up-right style="width: 15px; height: 15px;" stroke-width="2.1" />
                    </button>
                    <a href="{{ $waAskUrl }}" target="_blank" rel="noopener noreferrer" class="ds-btn-wa">
                        <x-tool-icon name="whatsapp" />
                        <span>Tanya Admin via WhatsApp</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <x-site-footer />

    @push('modals')
        {{-- Sticky Bottom CTA Bar (Mobile-Locked) --}}
        <div class="ds-sticky-bar" id="ds-sticky-bar" aria-label="Pendaftaran cepat">
            <div class="ds-sticky-bar__inner">
                <div class="ds-sticky-bar__meta">
                    <span class="ds-sticky-bar__top">26 Des &bull; 13:00 WIB</span>
                    <span class="ds-sticky-bar__main">Rp 100.000</span>
                </div>
                <button type="button" class="ds-sticky-bar__btn" data-open-modal="register">
                    <span>Daftar Sekarang</span>
                    <x-arrow-up-right style="width: 13px; height: 13px;" stroke-width="2.2" />
                </button>
            </div>
        </div>

        {{-- Registration Bottom-Sheet Modal --}}
        <div class="ds-modal" id="ds-register-modal" role="dialog" aria-modal="true" aria-labelledby="ds-reg-title" hidden>
            <div class="ds-modal__panel">
                <div class="ds-modal__handle" aria-hidden="true"></div>
                <div class="ds-modal__head">
                    <div>
                        <span class="ds-modal__badge">Pendaftaran &middot; Kelas Automation</span>
                        <h3 class="ds-modal__title" id="ds-reg-title">Amankan Kursimu</h3>
                    </div>
                    <button type="button" class="ds-modal__close" data-close-modal aria-label="Tutup form">&times;</button>
                </div>

                <div class="ds-modal-summary">
                    <strong>Sabtu, 26 Desember 2026 &bull; 13:00 WIB</strong><br>
                    Online via Google Meet &middot; Investasi: <strong>Rp 100.000</strong><br>
                    Mentor: Muhammad Bustomy, S.Kom
                </div>

                <form class="ds-form" id="ds-register-form" method="POST" action="{{ route('registrations.store') }}" novalidate>
                    @csrf
                    <div class="ds-form-alert" id="ds-reg-alert" role="alert" aria-live="polite" hidden></div>

                    <div class="ds-field">
                        <label for="reg-name">Nama Lengkap</label>
                        <input id="reg-name" name="name" type="text" placeholder="Contoh: Budi Santoso" required autocomplete="name" aria-describedby="err-name">
                        <p class="ds-field__error" id="err-name" hidden></p>
                    </div>
                    <div class="ds-field">
                        <label for="reg-phone">Nomor WhatsApp</label>
                        <input id="reg-phone" name="phone" type="tel" placeholder="Contoh: 081234567890" required autocomplete="tel" aria-describedby="err-phone">
                        <p class="ds-field__error" id="err-phone" hidden></p>
                    </div>
                    <div class="ds-field">
                        <label for="reg-email">Email Aktif</label>
                        <input id="reg-email" name="email" type="email" placeholder="nama@email.com" required autocomplete="email" aria-describedby="err-email">
                        <p class="ds-field__error" id="err-email" hidden></p>
                    </div>
                    <button type="submit" class="ds-modal__cta" id="ds-reg-submit" style="margin-top: 6px;">
                        <span id="ds-reg-submit-label">Daftar Kelas Sekarang</span>
                        <x-arrow-up-right style="width: 15px; height: 15px;" stroke-width="2" />
                    </button>
                </form>

                <div class="ds-reg-success" id="ds-reg-success" role="status" aria-live="polite" hidden>
                    <span class="ds-reg-success__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                    </span>
                    <h4 class="ds-reg-success__title" id="ds-reg-success-title">Pendaftaran Berhasil!</h4>
                    <p class="ds-reg-success__desc" id="ds-reg-success-msg">
                        Data pendaftaran kamu sudah tersimpan. Tim Kodeflow akan segera menghubungi kamu untuk informasi kelas selanjutnya.
                    </p>
                    <div class="ds-reg-success__detail" id="ds-reg-success-detail"></div>
                    <button type="button" class="ds-modal__cta" id="ds-reg-done-btn" data-close-modal style="margin-top: 14px;">
                        <span>Selesai &amp; Tutup</span>
                    </button>
                </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            (() => {
                // 1. Accordions (Syllabus & FAQ)
                document.querySelectorAll('[data-accordion]').forEach((group) => {
                    group.querySelectorAll('.ds-acc-trigger').forEach((btn) => {
                        btn.addEventListener('click', () => {
                            const item = btn.closest('.ds-acc-item');
                            const panel = document.getElementById(btn.getAttribute('aria-controls'));
                            const willOpen = !item.classList.contains('is-open');

                            group.querySelectorAll('.ds-acc-item').forEach((other) => {
                                other.classList.remove('is-open');
                                const ob = other.querySelector('.ds-acc-trigger');
                                const op = document.getElementById(ob.getAttribute('aria-controls'));
                                ob.setAttribute('aria-expanded', 'false');
                                if (op) op.hidden = true;
                            });

                            if (willOpen) {
                                item.classList.add('is-open');
                                btn.setAttribute('aria-expanded', 'true');
                                if (panel) panel.hidden = false;
                            }
                        });
                    });
                });

                // 2. Live Countdown -> 26 Desember 2026, 13:00 WIB (+07:00)
                const targetTime = new Date('2026-12-26T13:00:00+07:00').getTime();
                const dEl = document.getElementById('cd-days');
                const hEl = document.getElementById('cd-hours');
                const mEl = document.getElementById('cd-mins');
                const sEl = document.getElementById('cd-secs');
                const pad = (n) => String(Math.max(0, n)).padStart(2, '0');

                const tick = () => {
                    const diff = Math.max(0, targetTime - Date.now());
                    dEl.textContent = pad(Math.floor(diff / 86400000));
                    hEl.textContent = pad(Math.floor((diff % 86400000) / 3600000));
                    mEl.textContent = pad(Math.floor((diff % 3600000) / 60000));
                    sEl.textContent = pad(Math.floor((diff % 60000) / 1000));
                };
                tick();
                setInterval(tick, 1000);

                // 3. Sticky Bottom CTA Bar
                const stickyBar = document.getElementById('ds-sticky-bar');
                const hero = document.getElementById('beranda');
                if (stickyBar && hero && 'IntersectionObserver' in window) {
                    const io = new IntersectionObserver(
                        ([entry]) => stickyBar.classList.toggle('is-visible', !entry.isIntersecting),
                        { threshold: 0.1 }
                    );
                    io.observe(hero);
                }

                // 4. Registration Modal
                const modal = document.getElementById('ds-register-modal');
                const form = document.getElementById('ds-register-form');
                const alertBox = document.getElementById('ds-reg-alert');
                const submitBtn = document.getElementById('ds-reg-submit');
                const submitLabel = document.getElementById('ds-reg-submit-label');
                const successBox = document.getElementById('ds-reg-success');
                const successMsg = document.getElementById('ds-reg-success-msg');
                const successDetail = document.getElementById('ds-reg-success-detail');
                const doneBtn = document.getElementById('ds-reg-done-btn');
                let lastTrigger = null;

                const fieldMap = {
                    name: {
                        input: document.getElementById('reg-name'),
                        error: document.getElementById('err-name'),
                    },
                    phone: {
                        input: document.getElementById('reg-phone'),
                        error: document.getElementById('err-phone'),
                    },
                    email: {
                        input: document.getElementById('reg-email'),
                        error: document.getElementById('err-email'),
                    },
                };

                const clearErrors = () => {
                    alertBox.hidden = true;
                    alertBox.textContent = '';
                    Object.values(fieldMap).forEach(({ input, error }) => {
                        if (input) {
                            input.classList.remove('is-invalid');
                            input.removeAttribute('aria-invalid');
                        }
                        if (error) {
                            error.hidden = true;
                            error.textContent = '';
                        }
                    });
                };

                Object.values(fieldMap).forEach(({ input, error }) => {
                    if (!input) return;
                    input.addEventListener('input', () => {
                        input.classList.remove('is-invalid');
                        input.removeAttribute('aria-invalid');
                        if (error) {
                            error.hidden = true;
                            error.textContent = '';
                        }
                    });
                });

                const resetModalView = () => {
                    clearErrors();
                    if (!successBox.hidden) {
                        form.reset();
                        successBox.hidden = true;
                        form.hidden = false;
                    }
                    submitBtn.disabled = false;
                    submitLabel.textContent = 'Daftar Kelas Sekarang';
                };

                const openModal = (trigger) => {
                    lastTrigger = trigger || null;
                    resetModalView();
                    modal.hidden = false;
                    requestAnimationFrame(() => modal.classList.add('is-open'));
                    setTimeout(() => {
                        if (fieldMap.name.input) fieldMap.name.input.focus();
                    }, 60);
                };

                const closeModal = () => {
                    modal.classList.remove('is-open');
                    setTimeout(() => {
                        modal.hidden = true;
                        if (lastTrigger) lastTrigger.focus();
                    }, 220);
                };

                document.querySelectorAll('[data-open-modal="register"]').forEach((el) => {
                    el.addEventListener('click', () => openModal(el));
                    el.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            openModal(el);
                        }
                    });
                });

                modal.addEventListener('click', (e) => {
                    if (e.target === modal || e.target.closest('[data-close-modal]')) closeModal();
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !modal.hidden) closeModal();
                });

                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    if (submitBtn.disabled) return;

                    clearErrors();

                    const name = fieldMap.name.input.value.trim();
                    const phone = fieldMap.phone.input.value.trim();
                    const email = fieldMap.email.input.value.trim();
                    const csrfInput = form.querySelector('input[name="_token"]');

                    submitBtn.disabled = true;
                    submitLabel.textContent = 'Menyimpan Pendaftaran...';

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfInput ? csrfInput.value : '',
                            },
                            body: JSON.stringify({ name, phone, email }),
                        });

                        const data = await response.json().catch(() => ({}));

                        if (response.ok) {
                            successMsg.textContent = data.message || 'Data pendaftaran kamu sudah tersimpan. Tim Kodeflow akan segera menghubungi kamu.';
                            successDetail.textContent = '';

                            [
                                ['Nama', name],
                                ['WhatsApp', phone],
                                ['Email', email],
                            ].forEach(([label, value], index) => {
                                if (index > 0) successDetail.appendChild(document.createElement('br'));
                                const strong = document.createElement('strong');
                                strong.textContent = `${label}: `;
                                successDetail.appendChild(strong);
                                successDetail.appendChild(document.createTextNode(value));
                            });

                            form.hidden = true;
                            successBox.hidden = false;
                            if (doneBtn) doneBtn.focus();
                            return;
                        }

                        if (response.status === 422 && data.errors && typeof data.errors === 'object') {
                            let firstInvalidInput = null;

                            Object.entries(data.errors).forEach(([key, messages]) => {
                                const target = fieldMap[key];
                                const text = Array.isArray(messages) ? messages[0] : String(messages);
                                if (target && target.input) {
                                    target.input.classList.add('is-invalid');
                                    target.input.setAttribute('aria-invalid', 'true');
                                    if (!firstInvalidInput) firstInvalidInput = target.input;
                                }
                                if (target && target.error && text) {
                                    target.error.textContent = text;
                                    target.error.hidden = false;
                                }
                            });

                            if (data.message) {
                                alertBox.textContent = data.message;
                                alertBox.hidden = false;
                            }

                            if (firstInvalidInput) firstInvalidInput.focus();
                        } else if (response.status === 429) {
                            alertBox.textContent = 'Terlalu banyak percobaan pendaftaran. Silakan tunggu sekitar 1 menit lalu coba lagi.';
                            alertBox.hidden = false;
                        } else if (response.status === 419) {
                            alertBox.textContent = 'Sesi halaman sudah habis. Silakan muat ulang halaman lalu coba lagi.';
                            alertBox.hidden = false;
                        } else {
                            alertBox.textContent = data.message || 'Terjadi kendala saat menyimpan pendaftaran. Silakan coba lagi.';
                            alertBox.hidden = false;
                        }
                    } catch (err) {
                        alertBox.textContent = 'Tidak dapat terhubung ke server. Periksa koneksi internet kamu lalu coba lagi.';
                        alertBox.hidden = false;
                    } finally {
                        submitBtn.disabled = false;
                        submitLabel.textContent = 'Daftar Kelas Sekarang';
                    }
                });
            })();
        </script>
    @endpush
</x-layouts.mobile>
