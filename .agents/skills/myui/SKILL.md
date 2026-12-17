---
name: myui
description: >-
  Use when the user invokes /myui or asks to build/redesign a UI component or page with 5 side-by-side design variations (Impeccable, UI/UX Pro Max, Frontend Design, Unslop, and Antislop) inside temporary Tabs so the user can test, compare, and pick one winner before cleanup.
---

# MyUI — 5-Skill Interactive UI Comparison Workflow

Skill ini menyediakan jalan pintas `/myui` untuk membuat **5 variasi antarmuka nyata secara langsung** menggunakan kelima skill desain (`impeccable`, `ui-ux-pro-max`, `frontend-design`, `unslop`, dan `antislop`) di dalam switcher **Tabs** sementara pada halaman/komponen target, sehingga pengguna dapat mencoba dan membandingkannya di browser sebelum memilih versi final.

---

## Langkah Eksekusi Wajib

### 1. Tentukan Target & Pastikan Data Nyata
- Identifikasi file view Blade, komponen, atau halaman target dari permintaan pengguna (atau file aktif). Jika target belum jelas, tanyakan singkat komponen/halaman mana yang ingin dibuatkan 5 opsinya.
- Pastikan seluruh variasi terhubung penuh ke **data asli, route Laravel, `@csrf`, dan endpoint/form mutasi asli** (dilarang membuat dummy data atau memutus interaksi form/tombol).

### 2. Aktifkan Kelima Skill Referensi
Sebelum menulis kode UI, jalankan/baca referensi dari kelima skill berikut:
1. **`impeccable`**: Baca `.agents/skills/impeccable/SKILL.md`, `reference/operate.md`, dan `reference/distill.md`.
   - *Arah desain:* Tenang, fokus ke tugas pengguna, buang elemen duplikat/dekorasi/icon berlebihan, hindari card bersarang (*box-in-a-box*).
2. **`ui-ux-pro-max`**: Jalankan `python3 .agents/skills/ui-ux-pro-max/scripts/search.py "<konteks UI>" --design-system --density 8 --stack laravel` serta `--domain ux` (dan `--stack html-tailwind` bila relevan).
   - *Arah desain:* Terstruktur padat (density dashboard), KPI/ringkasan jelas, label `for`/`id` eksplisit, focus ring terlihat, dan feedback loading/validasi/submit yang tegas.
3. **`frontend-design`**: Baca `.agents/skills/frontend-design/SKILL.md`.
   - *Arah desain:* Editorial/studio layout yang bersih, tipografi tegas, daftar ber-divider halus, minim kotak-kotak seragam, label yang rapi, dan copy aksi yang jelas.
4. **`unslop`**: Baca `.agents/skills/unslop/SKILL.md`, `.agents/skills/unslop/references/signs.md`, dan `.agents/skills/unslop/references/tokens.md`.
   - *Arah desain:* Tetapkan *5-line direction* (Product, Character, World, Moments, Signature) langsung dari konteks produk (tanpa jeda tanya saat membuat preview `/myui`), lalu terapkan urutan 9-pass (*Spacing 4px grid → Color neutral ramp + 1 accent → Line icons konsisten → Copy lugas bebas hype → Type sentence-case & tabular-nums → Layout proporsional → Nested radius & detail halus → Visuals → Motion*).
5. **`antislop`**: Baca `.agents/skills/antislop/SKILL.md`, `.agents/skills/antislop-ui/SKILL.md`, `.agents/skills/antislop-human/SKILL.md`, `.agents/skills/antislop-copywriting/SKILL.md`, dan `.agents/skills/antislop-layoutmobile/SKILL.md` (jalankan mode **During** langsung untuk sesi `/myui`; gunakan `python3 .agents/skills/antislop-human/contrast-check.py` bila perlu cek rasio kontras hex).
   - *Arah desain:* Terapkan *Purpose Test* (setiap elemen visual punya alasan jelas), *Hard Gates*, *Liveliness Toolkit* (hidup dan berkarakter, bukan sekadar putih polos/steril), dan *Delivery Gate* bebas pola klise AI (tanpa gradient biru-ungu default, glow/glassmorphism berlebihan, pill radius seragam, atau copywriting hiperbolis).

### 3. Bangun 5 Variasi dalam Tabs Sementara
- Hindari duplikasi logika: simpan helper, formatter, atau data mapping bersama di satu tempat (mis. view composer/helper/shared partial) agar kelima variasi memakai kontrak data dan aksi yang sama.
- Buat 5 file variasi terpisah di folder sementara (mis. `resources/views/_myui-preview/<target>/`):
  - `variant-impeccable.blade.php`
  - `variant-ui-ux-pro-max.blade.php`
  - `variant-frontend-design.blade.php`
  - `variant-unslop.blade.php`
  - `variant-antislop.blade.php`
  *(Jika project memakai komponen Livewire/Vue/React/Svelte pada halaman tertentu, sesuaikan ekstensi dan struktur file dengan stack halaman target tersebut.)*
- Bungkus kelimanya di file target menggunakan switcher **Tabs** sementara (dengan atribut ARIA `role="tablist"`, `role="tab"`, `role="tabpanel"` dan state tab ringan agar perpindahan tab langsung jalan di browser) dengan 5 tab:
  - `Impeccable`
  - `UI/UX Pro Max`
  - `Frontend Design`
  - `Unslop`
  - `Antislop`
- Pastikan **kelima variasi** mematuhi standar proyek:
  - Menggunakan Tailwind CSS dan konvensi styling/komponen proyek (`resources/css/app.css`, `resources/js/app.js`, atau komponen UI proyek jika ada).
  - Semantik aksesibel: `<label for="...">` terhubung ke `id`, focus-visible ring jelas, kontras warna terjaga, dan state error/loading/empty tertangani.
  - Bahasa dan terminologi konsisten dengan domain aplikasi.
- Jalankan `npm run build` (`vite build`) dan verifikasi view/halaman terkait tanpa error (exit code 0).
- Berikan ringkasan singkat perbedaan tiap tab (5 opsi) serta panduan pengujian di browser kepada pengguna, lalu tunggu pilihan pengguna.

### 4. Finalisasi & Cleanup Setelah Pengguna Memilih
Begitu pengguna memilih satu variasi favorit (mis. *"pakai unslop"* atau *"pilih opsi 3"*):
1. Promosikan implementasi variasi terpilih langsung ke view/komponen utama (tanpa wrapper Tabs preview).
2. Hapus seluruh folder/file preview sementara (`resources/views/_myui-preview/...`) beserta 4 variasi yang tidak dipilih.
3. Jalankan ulang pemeriksaan akhir: pastikan tidak ada sisa file/folder `_myui-preview` atau tab sementara, jalankan test terkait (`php artisan test` bila relevan), dan `npm run build` sampai exit code 0.
