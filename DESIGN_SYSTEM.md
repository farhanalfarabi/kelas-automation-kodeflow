# ARS / Ruang Edit — Mobile-Only Design System

Sistem desain minimalis modern bergaya pastel–magenta yang dibangun untuk aplikasi Laravel ini, mengacu pada rasio mobile **9:16 (1125×2000)** dan dikunci pada lebar maksimal **430px** agar tetap tampil sebagai layar mobile di desktop.

## Routes
- `/` — Landing Page utama (`resources/views/landing.blade.php`)
- `/design-system` — Halaman dokumentasi & preview komponen interaktif (`resources/views/design-system.blade.php`)

## Struktur File
### CSS Modular (`public/css/`)
- `ds-tokens.css` — Seluruh design token (`:root`): warna, tipografi, spasi, radius, border, shadow, dan motion.
- `ds-base.css` — Reset CSS, aturan aksesibilitas, dan shell mobile-only (`.ds-stage`, `.ds-shell`, `.ds-sheet`).
- `ds-components.css` — Komponen UI reusable (header, pill button, icon circle, frame box, notched class card, decor, footer, bottom-sheet modal, toast).
- `ds-pages.css` — Layout khusus halaman Landing Page dan Design System.
- `resources/css/app.css` — Cerminan token warna & font ke Tailwind v4 `@theme` (siap dipakai jika suatu saat menjalankan `npm install && npm run build`).

### Blade Components (`resources/views/components/`)
| Component | Fungsi | Props Utama |
|---|---|---|
| `<x-layouts.mobile>` | Shell mobile-only terpusat (`max-width: 430px`) | `title`, `description`, `sheetClass`, `activePage` |
| `<x-brand-logo>` | Logo monogram SVG `Kodeflow` (`kodeflow` \| `ars`) | `size` (`md` \| `lg`), `variant` |
| `<x-tool-icon>` | Ikon SVG brand tool automation (`n8n`, `supabase`, `openai`, `whatsapp`, `sheets`, `webhook`, `telegram`, `gmail`, `gmeet`) | `name` |
| `<x-tool-card>` | Kartu tool dengan ikon, nama, role, dan tag opsional | `icon`, `name`, `role`, `tag` |
| `<x-site-header>` | Navigasi atas + tombol `Contact Us ↗` | `active` (`home` \| `design-system`) |
| `<x-site-footer>` | Footer copyright & kredit | — |
| `<x-pill-button>` | Tombol pill bergaris luar magenta | `variant` (`sm` \| `lg`), `href`, `type` |
| `<x-class-card>` | Kartu kelas dengan cutout sudut kanan atas | `variant` (`beginner` \| `expert` \| `employee`), `titleLine1`, `titleLine2`, `description`, `image`, `modalKey` |
| `<x-decor>` | Aksen dekoratif SVG | `name` (`hashtag` \| `arrow-pill` \| `starburst` \| `sparkles` \| `blob`) |
| `<x-arrow-up-right>` | Ikon panah diagonal `↗` | `strokeWidth` |

## Color Tokens
- **Canvas**: `--ds-pink-50` (`#FFEAF6`)
- **Surface**: `--ds-surface` (`#FFFFFF`), `--ds-surface-muted` (`#FFF7FC`)
- **Brand Ramp**:
  - `--ds-pink-100` `#FFDAF1` (Beginner card / Employee arrow btn)
  - `--ds-pink-200` `#FF9BD9` (Soft tint / handle)
  - `--ds-pink-300` `#FF84CD` (Expert card / Beginner arrow btn / Blob / `#`)
  - `--ds-pink-400` `#FF54BE` (Inline arrow pill / Sparkles)
  - `--ds-pink-500` `#FF38AD` (Employee card / Expert arrow btn / CTA circle)
  - `--ds-pink-600` `#D52F91` (Starburst / hover accent)
  - `--ds-pink-700` `#C33B8D` (Frame border / CTA pill border)
  - `--ds-pink-800` `#8B446D` (Compact pill border / Employee arrow ink)
- **Neutrals**: `--ds-divider` (`#F4F0F1`), `--ds-ink` (`#0A0A0A`), `--ds-ink-muted` (`#4B3A44`)

## Aset Ilustrasi (`public/images/`)
- `hero-illustration.png`
- `class-beginner.png`
- `class-expert.png`
- `class-employee.png`
