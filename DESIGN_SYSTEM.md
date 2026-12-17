# Kodeflow — Mobile-Only Design System

Sistem desain minimalis modern bergaya **Light + Kodeflow Purple** (outer canvas `#F7ECFB`, surface `#FFFFFF`, dan warna primer ungu Kodeflow `#82199F`) yang dikunci pada lebar maksimal **430px** agar tetap tampil sebagai layar mobile di desktop.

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
| `<x-brand-logo>` | Logo resmi Kodeflow versi ungu (`public/images/kodeflow-logo.png`) | `size` (`md` \| `lg`) |
| `<x-tool-icon>` | Ikon SVG brand tool automation (`n8n`, `supabase`, `openai`, `whatsapp`, `sheets`, `webhook`, `telegram`, `gmail`, `gmeet`) | `name` |
| `<x-tool-card>` | Kartu tool dengan ikon, nama, role, dan tag opsional | `icon`, `name`, `role`, `tag` |
| `<x-site-header>` | Navigasi atas + tombol `Daftar ↗` | — |
| `<x-site-footer>` | Footer copyright & kredit | — |
| `<x-pill-button>` | Tombol pill bergaris luar magenta | `variant` (`sm` \| `lg`), `href`, `type` |
| `<x-class-card>` | Kartu kelas dengan cutout sudut kanan atas | `variant` (`beginner` \| `expert` \| `employee`), `titleLine1`, `titleLine2`, `description`, `image`, `modalKey` |
| `<x-decor>` | Aksen dekoratif SVG | `name` (`hashtag` \| `arrow-pill` \| `starburst` \| `sparkles` \| `blob`) |
| `<x-arrow-up-right>` | Ikon panah diagonal `↗` | `strokeWidth` |

## Color Tokens (Light + Kodeflow Purple Palette)
- **Canvas**: `--ds-pink-50` (`#F7ECFB` — soft lilac)
- **Surface**: `--ds-surface` (`#FFFFFF`), `--ds-surface-muted` (`#FCF7FE`)
- **Brand Ramp (Ungu Kodeflow)**:
  - `--ds-pink-100` `#EFD7F8` (Beginner card / Employee arrow circle)
  - `--ds-pink-200` `#D9A3EE` (Soft tint / handle)
  - `--ds-pink-300` `#D8A2F0` (Expert card / Beginner arrow circle / Blob / `#`)
  - `--ds-pink-400` `#A33CC9` (Inline arrow pill / Sparkles)
  - `--ds-pink-500` `#82199F` (Kodeflow `--primary` / `--ochre`, Employee card, CTA circle)
  - `--ds-pink-600` `#6B1384` (Hover purple & Starburst)
  - `--ds-pink-700` `#751B8F` (Frame & pill border accent)
  - `--ds-pink-800` `#4B2D53` (Kodeflow `--terra` muted purple ink)
- **Neutrals**: `--ds-divider` (`#F1EDF4`), `--ds-ink` (`#1E0A24`), `--ds-ink-muted` (`#55435C`)

## Aset Ilustrasi (`public/images/`)
- `hero-illustration.png`
- `class-beginner.png`
- `class-expert.png`
- `class-employee.png`
