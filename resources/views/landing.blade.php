<x-layouts.mobile
    title="ARS — Level Up Your Design With Our Design Class"
    sheet-class="ds-sheet--landing"
    active-page="home"
>
    {{-- Header --}}
    <x-site-header active="home" />

    {{-- Main Content --}}
    <main>
        {{-- Hero Section --}}
        <section class="ds-hero" aria-labelledby="hero-heading">
            <h1 id="hero-heading" class="ds-hero__headline">
                <span class="ds-hero__line ds-hero__line--1">
                    <x-decor name="hashtag" class="ds-hero__hash" />
                    <span>Level Up Your</span>
                </span>
                <span class="ds-hero__line ds-hero__line--2">
                    <span>Design</span>
                    <x-decor name="arrow-pill" />
                    <span>With Our</span>
                </span>
                <span class="ds-hero__line ds-hero__line--3">
                    <span>Design Class</span>
                    <x-decor name="starburst" class="ds-hero__star" />
                </span>
            </h1>

            <div class="ds-hero__meta">
                <div class="ds-hero__stats" aria-label="Community highlights">
                    <span class="ds-hero__stats-lead">With More Than</span>
                    <strong class="ds-hero__stats-item">2K+ MEMBERS</strong>
                    <strong class="ds-hero__stats-item">500+ TUTORIALS</strong>
                </div>

                <x-pill-button variant="lg" data-open-modal="join" aria-label="Lets join with us">
                    LETS JOIN<br>WITH US
                </x-pill-button>
            </div>

            <div class="ds-hero__visual">
                <img
                    src="{{ asset('images/hero-illustration.png') }}"
                    alt="Graphic design workspace illustration featuring a monitor, color palette, stylus, eyedropper, notebook, and typography tools"
                    width="728"
                    height="414"
                >
            </div>
        </section>

        {{-- Our Classes Section --}}
        <section id="our-classes" class="ds-classes-wrap" aria-labelledby="classes-heading">
            <div class="ds-frame-box ds-classes">
                <div class="ds-classes__head">
                    <h2 id="classes-heading" class="ds-classes__title">Our Classes</h2>
                    <p class="ds-classes__subtitle">
                        Here is our types of design classes that will accompany you in learning graphic design.
                    </p>
                </div>

                <div class="ds-classes__grid">
                    <x-class-card
                        variant="beginner"
                        title-line-1="Beginner"
                        title-line-2="Class"
                        description="For those of you who are just learning design"
                        image="images/class-beginner.png"
                        image-alt="Beginner graphic design class illustration"
                        modal-key="beginner"
                    />

                    <x-class-card
                        variant="expert"
                        title-line-1="Expert"
                        title-line-2="Class"
                        description="For those of you who want to upgrade your skill"
                        image="images/class-expert.png"
                        image-alt="Expert graphic design class illustration"
                        modal-key="expert"
                    />

                    <x-class-card
                        variant="employee"
                        title-line-1="Employee"
                        title-line-2="Class"
                        description="For those of you who are busy but want to learn"
                        image="images/class-employee.png"
                        image-alt="Employee graphic design class illustration"
                        modal-key="employee"
                    />
                </div>

                <div class="ds-classes__quote">
                    <x-decor name="sparkles" class="ds-classes__sparkle" />

                    <div class="ds-classes__quote-body">
                        <p class="ds-classes__quote-title">
                            Keep Creating Until You<br>Find Your Own Audience
                        </p>
                        <p class="ds-classes__quote-credit">
                            Design by Achmad Raf Sanjani<br>
                            Materi UI Design Minimalist Modern Style
                        </p>
                    </div>

                    <x-decor name="blob" class="ds-classes__blob" />
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <x-site-footer />

    @push('modals')
        <div class="ds-modal" id="ds-info-modal" role="dialog" aria-modal="true" aria-labelledby="ds-modal-title" hidden>
            <div class="ds-modal__panel">
                <div class="ds-modal__handle" aria-hidden="true"></div>
                <div class="ds-modal__head">
                    <div>
                        <span class="ds-modal__badge" id="ds-modal-badge">Design Class</span>
                        <h3 class="ds-modal__title" id="ds-modal-title">Beginner Class</h3>
                    </div>
                    <button type="button" class="ds-modal__close" data-close-modal aria-label="Close modal">&times;</button>
                </div>
                <p class="ds-modal__desc" id="ds-modal-desc"></p>
                <ul class="ds-modal__list" id="ds-modal-list"></ul>
                <button type="button" class="ds-modal__cta" data-close-modal>
                    <span id="ds-modal-cta-label">Start Learning Now</span>
                    <x-arrow-up-right style="width: 15px; height: 15px;" stroke-width="2" />
                </button>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            (() => {
                const modal = document.getElementById('ds-info-modal');
                if (!modal) return;

                const data = {
                    beginner: {
                        badge: 'Level 01 · Beginner',
                        title: 'Beginner Class',
                        desc: 'Cocok untuk kamu yang baru mulai belajar desain grafis dari nol dengan kurikulum terstruktur dan mudah diikuti.',
                        items: [
                            'Fundamental layout, warna, dan tipografi',
                            'Pengenalan tools desain & praktik proyek mini',
                            'Akses 150+ video tutorial & grup komunitas',
                        ],
                        cta: 'Daftar Beginner Class',
                    },
                    expert: {
                        badge: 'Level 02 · Intermediate to Pro',
                        title: 'Expert Class',
                        desc: 'Dirancang untuk desainer yang ingin mengasah kualitas visual, membangun sistem desain, dan naik kelas ke proyek profesional.',
                        items: [
                            'UI/UX system, brand identity & art direction',
                            'Studi kasus klien nyata & portfolio review',
                            'Mentoring rutin bersama praktisi Ruang Edit',
                        ],
                        cta: 'Daftar Expert Class',
                    },
                    employee: {
                        badge: 'Flexible Track · Karyawan',
                        title: 'Employee Class',
                        desc: 'Jadwal belajar fleksibel khusus untuk kamu yang sibuk bekerja namun tetap ingin menguasai skill desain secara konsisten.',
                        items: [
                            'Materi ringkas bite-sized (10–15 menit/sesi)',
                            'Sesi diskusi akhir pekan & rekaman seumur hidup',
                            'Template siap pakai untuk kebutuhan kerja',
                        ],
                        cta: 'Daftar Employee Class',
                    },
                    join: {
                        badge: 'Ruang Edit · Membership',
                        title: 'Lets Join With Us',
                        desc: 'Gabung bersama lebih dari 2.000+ member aktif dan nikmati akses penuh ke 500+ tutorial desain grafis & UI modern.',
                        items: [
                            'Akses semua jalur kelas (Beginner, Expert, Employee)',
                            'Update tutorial baru setiap minggu',
                            'Sertifikat penyelesaian & komunitas kreatif',
                        ],
                        cta: 'Mulai Bergabung Sekarang',
                    },
                    contact: {
                        badge: 'RE Productions · Support',
                        title: 'Contact Us',
                        desc: 'Punya pertanyaan seputar pendaftaran kelas, silabus, atau kerja sama? Tim Ruang Edit siap membantu kamu.',
                        items: [
                            'Email: hello@ruangedit.id',
                            'Instagram: @ruangedit.official',
                            'Jam operasional: Senin – Sabtu, 09.00 – 17.00 WIB',
                        ],
                        cta: 'Tutup Informasi Kontak',
                    },
                };

                const badgeEl = document.getElementById('ds-modal-badge');
                const titleEl = document.getElementById('ds-modal-title');
                const descEl = document.getElementById('ds-modal-desc');
                const listEl = document.getElementById('ds-modal-list');
                const ctaEl = document.getElementById('ds-modal-cta-label');
                let lastTrigger = null;

                const openModal = (key, trigger) => {
                    const entry = data[key];
                    if (!entry) return;
                    lastTrigger = trigger || null;
                    badgeEl.textContent = entry.badge;
                    titleEl.textContent = entry.title;
                    descEl.textContent = entry.desc;
                    listEl.innerHTML = entry.items.map((item) => `<li>${item}</li>`).join('');
                    ctaEl.textContent = entry.cta;
                    modal.hidden = false;
                    requestAnimationFrame(() => {
                        modal.classList.add('is-open');
                        const closeBtn = modal.querySelector('[data-close-modal]');
                        if (closeBtn) closeBtn.focus();
                    });
                };

                const closeModal = () => {
                    modal.classList.remove('is-open');
                    setTimeout(() => {
                        modal.hidden = true;
                        if (lastTrigger) lastTrigger.focus();
                    }, 220);
                };

                document.querySelectorAll('[data-open-modal]').forEach((el) => {
                    el.addEventListener('click', () => openModal(el.dataset.openModal, el));
                    el.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            openModal(el.dataset.openModal, el);
                        }
                    });
                });

                modal.addEventListener('click', (e) => {
                    if (e.target === modal || e.target.closest('[data-close-modal]')) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !modal.hidden) closeModal();
                });

                if (new URLSearchParams(window.location.search).get('contact') === '1') {
                    openModal('contact');
                }
            })();
        </script>
    @endpush
</x-layouts.mobile>
