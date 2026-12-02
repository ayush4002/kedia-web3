# DESIGN.md — Kedia Builders & Colonizers (Classic Corporate Real Estate)

> Grounded, human-crafted corporate real estate design system modeled after premier Indian developers and property advisory portals (DLF, Knight Frank, Prestige). Prioritizes daylight clarity, standard modern sans-serif typography, clean photography, and high-trust institutional colors.

---

## 1. Visual Theme & Atmosphere
- **Mood:** Established, transparent, institutional, bright, and practical. Designed like a flagship Indian real estate portal rather than an experimental template.
- **Design Philosophy:** *Daylight Clarity.* Clean white `#FFFFFF` and soft slate `#F8FAFC` surfaces, Deep Royal Navy `#1B365D` trust headers, and Warm Heritage Gold `#C58B2A` highlights. Zero decorative grids, zero dome arches, zero custom cursors, and zero hidden scroll-reveal delays.

---

## 2. Color Palette & Roles

| Role | Token | Hex Code | Usage |
| :--- | :--- | :--- | :--- |
| Primary Surface | `paper` / `bg-white` | `#FFFFFF` | Main page background, property cards, sticky navbar |
| Secondary Surface | `paper.100` | `#F8FAFC` | Alternating section backgrounds, trust strips, filters |
| Muted Surface | `paper.200` | `#F1F5F9` | Table headers, tag backgrounds, subtle hover fills |
| Hairline Border | `paper.300` | `#E2E8F0` | Card borders, inputs, clean horizontal dividers |
| Brand Primary | `navy` | `#1B365D` | Corporate Royal Navy: primary buttons, banners, headings, nav accents |
| Brand Dark | `navy.900` | `#0F213B` | Footer background, hero photo overlay scrim |
| Brand Hover | `navy.700` | `#244575` | Button & interactive hover fill |
| Accent Gold | `brass` | `#C58B2A` | Classic Real Estate Gold: featured pills, hero CTA highlights, eyebrow tags |
| Accent Gold Hover | `brass.400` | `#D49C3D` | Gold CTA hover fill |
| Link Hover | `terracotta` | `#9A6B16` | Subtle warm amber hover state on text links |
| Body Ink | `ink` | `#1E293B` | Crisp slate text for high-contrast daylight legibility |
| Status Available | `status.available` | `#15803D` | Clear green badges for available units |
| Status On Hold | `status.hold` | `#B45309` | Amber badge for on-hold units |
| Status Sold | `status.sold` | `#64748B` | Slate neutral for sold units |

---

## 3. Typography Rules
- **Headings (`font-serif` / `Plus Jakarta Sans`):** `'Plus Jakarta Sans', 'Inter', system-ui, sans-serif` — bold, structured, modern sans-serif headings with crisp `-0.02em` tracking.
- **Body & UI (`font-sans`):** `'Inter', system-ui, sans-serif` — clean, universally legible portal typography.
- **Data & Numbers (`tabular-nums`):** Normal sans-serif (`'Inter'`) with `tabular-nums` alignment for RERA IDs, pricing (`₹`), and sq ft / sq yd specs.

---

## 4. Component Stylings
- **Buttons:** Modern crisp `rounded-lg` (`8px` radius) buttons — solid `#1B365D` Royal Navy or `#C58B2A` Gold primary actions, clean 1px `#CBD5E1` outline secondary actions.
- **Cards:** Clean `rounded-xl` (`12px` radius) white cards with `1px solid #E2E8F0` border, subtle shadow (`shadow-sm` -> `shadow-md` on hover), crisp full-color real estate photography with smooth subtle zoom on hover.
- **Inputs:** White rectangular inputs (`rounded-lg`, `border-slate-300`) with clear `#1B365D` focus rings.
- **Header:** Bright white sticky navbar (`bg-white`) with thin `#1B365D` top contact strip, dark-navy brand logo (`logo-navy.png`), and clean horizontal links.
