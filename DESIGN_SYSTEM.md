# Kodeflow — Mobile-Only Design System

Sistem desain minimalis modern bergaya **Kodeflow Dark Cosmic** (deep plum `#130519` / `#08020E`, brand purple `#82199F`, dan neon magenta `#F72586`) yang dikunci pada lebar maksimal **430px** agar tetap tampil sebagai layar mobile di desktop.

## Routes
- `/` — Landing Page utama (`resources/views/landing.blade.php`)

## Struktur File
### CSS Modular (`public/css/`)
- `ds-tokens.css` — Seluruh design token (`:root`): warna, tipografi, spasi, radius, border, shadow, dan motion.
- `ds-base.css` — Reset CSS, aturan aksesibilitas, dan shell mobile-only (`.ds-stage`, `.ds-shell`, `.ds-sheet`).
- `ds-components.css` — Komponen UI reusable (header, pill button, icon circle, frame box, notched class card, decor, footer, bottom-sheet modal, toast).
- `ds-pages.css` — Layout khusus halaman Landing Page.
- `resources/css/app.css` — Cerminan token warna & font ke Tailwind v4 `@theme` (siap dipakai jika suatu saat menjalankan `npm install && npm run build`).

### Blade Components (`resources/views/components/`)
| Component | Fungsi | Props Utama |
|---|---|---|
| `<x-layouts.mobile>` | Shell mobile-only terpusat (`max-width: 430px`) | `title`, `description`, `sheetClass`, `stageClass` |
| `<x-brand-logo>` | Logo resmi Kodeflow versi dark mode (`public/images/kodeflow-logo.png`) | `size` (`md` \| `lg`) |
| `<x-tool-icon>` | Ikon SVG brand tool automation (`n8n`, `supabase`, `openai`, `whatsapp`, `sheets`, `webhook`, `telegram`, `gmail`, `gmeet`) | `name` |
| `<x-tool-card>` | Kartu tool dengan ikon, nama, role, dan tag opsional | `icon`, `name`, `role`, `tag` |
| `<x-site-header>` | Navigasi atas + tombol `Daftar ↗` | — |
| `<x-site-footer>` | Footer copyright & kredit | — |
| `<x-pill-button>` | Tombol pill bergaris luar magenta | `variant` (`sm` \| `lg`), `href`, `type` |
| `<x-class-card>` | Kartu kelas dengan cutout sudut kanan atas | `variant` (`beginner` \| `expert` \| `employee`), `titleLine1`, `titleLine2`, `description`, `image`, `modalKey` |
| `<x-decor>` | Aksen dekoratif SVG | `name` (`hashtag` \| `arrow-pill` \| `starburst` \| `sparkles` \| `blob`) |
| `<x-arrow-up-right>` | Ikon panah diagonal `↗` | `strokeWidth` |

## Color Tokens (Kodeflow Palette)
- **Canvas**: `--ds-pink-50` (`#08020E` — cosmic obsidian)
- **Surface**: `--ds-surface` (`#130519`), `--ds-surface-card` (`#1B0922`), `--ds-surface-muted` (`#230D2C`)
- **Brand Ramp**:
  - `--ds-pink-100` `#2E133B` (Beginner card)
  - `--ds-pink-200` `#4B2D53` (Kodeflow `--terra` muted plum)
  - `--ds-pink-300` `#82199F` (Kodeflow `--primary` / `--ochre` brand purple & Expert card)
  - `--ds-pink-400` `#FF75B5` (Soft highlight pink)
  - `--ds-pink-500` `#F72586` (Kodeflow `--color-primary-light` vibrant magenta & Employee card)
  - `--ds-pink-600` `#D91B73` (Hover magenta)
  - `--ds-pink-700` `#F72586` (Border accent)
  - `--ds-pink-800` `#FF8FC4` (Readable light magenta on dark)
- **Neutrals**: `--ds-divider` (`rgba(241, 241, 244, 0.12)`), `--ds-ink` (`#F1F1F4` Kodeflow `--cream`), `--ds-ink-muted` (`#C2B6CF`)

## Aset Ilustrasi (`public/images/`)
- `hero-illustration.png`
- `class-beginner.png`
- `class-expert.png`
- `class-employee.png`
