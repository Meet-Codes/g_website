# Brand Design System V2.0 — Shree Gurukrupa Metal Cast

## 1. Solid Brand Colour Palette (15 Tokens)

| Token | Name | HEX | Primary Role |
|---|---|---|---|
| `--carbon-black` | Carbon Black | `#121416` | Topbar, Footer sheet, Deep dark surfaces |
| `--brand-graphite` | Industrial Graphite | `#202326` | Primary corporate colour, Primary text, Secondary CTA |
| `--gunmetal` | Dark Gunmetal | `#31363B` | Dark manufacturing/infrastructure sections |
| `--brand-steel` | Titanium Steel | `#596168` | Secondary body text |
| `--brushed-silver` | Brushed Silver | `#B9BEC2` | Inverse muted text, Footer links |
| `--silver-mist` | Silver Mist | `#E2E4E6` | Default card/section borders |
| `--antique-brass` | Antique Brass | `#86601F` | Active nav, Light-surface gold text, Focus rings |
| `--brand-brass` | Premium Brass Gold | `#D6AD58` | Signature brand accent, Primary CTA, Footer headings |
| `--polished-gold` | Polished Gold | `#E5BB68` | Primary CTA hover, Footer link hover |
| `--brand-copper` | Industrial Copper | `#9B4B21` | Enquiry CTA, Links |
| `--polished-copper` | Polished Copper | `#CE7948` | Copper metallic highlight |
| `--molten-orange` | Molten Orange | `#F28C28` | Foundry/process accent only |
| `--platinum` | Warm Platinum | `#F5F4F1` | Main alternating page background, Footer paper |
| `--white` | Pure White | `#FFFFFF` | Primary content & product card surface |
| `--champagne` | Light Champagne | `#F8E4AD` | Metallic specular highlight |

## 2. Realistic Metallic Finishes (M01–M06)

Defined in `assets/css/brand-design-system.css`:
- **M01 (`.brushed-brass` / `--metal-brass`)**: Active nav underline, dividers, metallic CTA borders.
- **M02 (`.brushed-steel` / `--metal-steel`)**: Engineering/technical accents.
- **M03 (`.brushed-gunmetal` / `--metal-gunmetal` / `.metallic-dark-section`)**: Page banners, Key Figures, Manufacturing Expertise, Infrastructure.
- **M04 (`.polished-copper` / `--metal-copper`)**: Enquiry accents.
- **M05 (`.molten-metal` / `--metal-molten` / `.molten-accent-bar`)**: Decorative foundry bar in Manufacturing Expertise only.
- **M06 (`.satin-platinum` / `--metal-platinum`)**: Light decorative panels.

## 3. Typography System

- **Headings (`--font-heading`)**: `'Sora', sans-serif` (weights `600`, `700`)
- **Body & Controls (`--font-body`)**: `'Manrope', sans-serif` (weights `400`, `500`, `600`, `700`)
- **Technical / Numeric (`--font-technical`)**: `'IBM Plex Mono', monospace` (weights `400`, `500`)

## 4. Logo Protection Rules (L12 — The Infinite Precision G)

`assets/images/logo-2.png` and `assets/images/footer-logo.png` are immutable brand assets. Never alter geometry, colours, aspect ratio, or apply colour inversion.

## 5. Maintenance

All colour, metallic, typography, and button tokens live in `assets/css/brand-design-system.css` and are loaded globally via `includes/head.php`. Use CSS variables rather than hardcoded HEX values for any future updates. Preview tokens locally at `/brand-style-guide.php` (restricted to `127.0.0.1` / `::1`).
