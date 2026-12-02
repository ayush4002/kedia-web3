# DESIGN.md — Kedia Builders & Colonizers (Claude Warm Editorial)

> Inspired by Anthropic / Claude's warm editorial design system from `awesome-design-md`, adapted for Jaipur heritage architecture, township curation, and high-trust online real estate booking.

---

## 1. Visual Theme & Atmosphere
- **Mood:** Monumental, warm, calm, editorial, and deeply trustworthy. Avoid cold SaaS blues or flashy tech gradients in favor of tactile parchment surfaces, warm charcoal architectural anchors, and Jaipur terracotta highlights.
- **Design Philosophy:** *Architectural Restraint.* Generous negative space, crisp editorial serifs paired with humanist sans-serif UI text and tabular monospaced cadastral specs, hairline borders, and warm tonal contrast.
- **Heritage Integration:** Jaipur haveli arch framing (`.arch`), subtle stone jaali dividers (`.jaali`), and thin terracotta blueprint rules honor 40+ years of Rajasthan real estate craft without clutter.

---

## 2. Color Palette & Roles

| Semantic Token | Tailwind Class / Role | Hex Code | Functional Role |
| :--- | :--- | :--- | :--- |
| `paper` | `bg-paper` / `paper.100` | `#F5F4ED` | Primary warm parchment editorial canvas |
| `paper-50` | `bg-paper-50` / `paper.50` | `#FAF9F5` | Elevated card, modal, search pill & input surface |
| `paper-200` | `bg-paper-200` / `paper.200` | `#EAE7DD` | Soft stone subtle surface & row hover tint |
| `paper-300` | `border-paper-300` | `#DDD8CA` | Warm hairline dividers & muted structural borders |
| `charcoal` (`navy` token) | `bg-navy` / `text-navy` | `#141413` | Deep warm charcoal for hero sections, header, footer & primary ink headings |
| `charcoal-900` (`navy.900`) | `bg-navy-900` | `#0D0D0C` | Deepest espresso floor behind media & video containers |
| `charcoal-700` (`navy.700`) | `bg-navy-700` | `#1F1E1C` | Elevated charcoal card, dropdown & haveli door surface |
| `charcoal-600` (`navy.600`) | `bg-navy-600` | `#2B2A27` | Hover surface & secondary charcoal panels |
| `ink` | `text-ink` | `#262523` | Warm espresso body copy (never harsh pure `#000000`) |
| `ink-muted` | `text-ink/65` | `#5E5D59` | Secondary descriptions, subtitles, metadata |
| `terracotta-coral` (`brass` token) | `bg-brass` / `text-brass` | `#CC785C` | Primary interactive brand accent (Claude Coral / Jaipur Terracotta): primary CTAs, eyebrow rules, active tabs, highlights |
| `terracotta-light` (`brass.400`) | `hover:bg-brass-400` | `#D88E73` | Hover state for primary terracotta CTA pills |
| `terracotta-deep` (`terracotta` / `brass.700`) | `text-terracotta` | `#A9583E` | Active/pressed text links, focus emphasis & deep clay badges |
| `sand` | `sand` | `#C9B38C` | Subtle architectural hairline detail on dark surfaces |
| `status-available` | `text-status-available` | `#3B7A57` | Warm Sage Emerald for available plots & units |
| `status-hold` | `text-brass-700` | `#B86D3B` | Warm Amber Ochre for units on hold |
| `status-sold` | `text-status-sold` | `#87867F` | Warm muted stone grey for sold inventory |

---

## 3. Typography Rules
- **Display & Headings (`font-serif`):** `Fraunces` (with `Playfair Display`, `Georgia` fallback). Tight negative letter spacing (`-0.025em`) on large display titles (`display-xl`, `display-lg`), optical sizing enabled, italic warm-terracotta emphasis words for editorial cadence.
- **Body & Interface (`font-sans`):** `Inter`. Clean humanist proportion (`1rem`, line-height `1.65`) for comfortable reading on warm parchment.
- **Cadastral Telemetry & Metadata (`font-mono`):** `JetBrains Mono`. Always uppercase at `11px` with `0.18em` tracking (`.label`) for RERA IDs, unit codes, plot sq yd / sq ft figures, and status badges.

---

## 4. Component Stylings
- **Primary Buttons (`.btn-brass`):** Pill-shaped (`rounded-full`), terracotta coral fill (`#CC785C`), deep charcoal `#141413` text (`font-semibold`), subtle warm lift shadow on hover (`#D88E73`).
- **Secondary Buttons (`.btn-navy`, `.btn-ghost`, `.btn-ghost-light`):** Deep charcoal `#141413` pill with parchment `#F5F4ED` text, or crisp `1px` hairline border buttons transitioning smoothly on hover.
- **Project Plates (`.plate`) & Unit Cards:** Layered `#FAF9F5` surface over `#F5F4ED` canvas, framed by a delicate `1px` `rgba(20, 20, 19, 0.10)` hairline border, `1.5rem` corners, and soft warm elevation on hover without bulky drop shadows.
- **Inputs (`.field`, `.field-dark`):** `#FAF9F5` surface with `1px` `#DDD8CA` border, focusing cleanly with terracotta coral ring (`#CC785C`).
- **Navigation Header:** Sticky warm charcoal bar (`#141413/96`) with `backdrop-blur-md`, hairline bottom border (`rgba(245, 244, 237, 0.08)`), terracotta underline hover transitions, and compact pill language switcher.

---

## 5. Layout Principles
- **Container:** Centered `1440px` max width (`.container-site`) with generous horizontal breathing room (`px-4 sm:px-8 lg:px-12`).
- **Rhythm:** Alternates calm **Warm Parchment** reading/catalog bands (`.section-paper`) with **Deep Warm Charcoal** signature narrative bands (`.section-navy`) separated by subtle terracotta jaali dividers (`.jaali`).
- **Density:** Spacious editorial margins (`py-20` to `py-28`). Every card and unit block allows architectural photography to breathe.

---

## 6. Depth & Elevation
- **Surface Layering First:** Prefer tonal separation (`#F5F4ED` canvas → `#FAF9F5` card → `#EAE7DD` active hover) and `1px` hairline borders over heavy shadows.
- **Restrained Atmospheric Shadow:** Applied sparingly to floating overlays, hero search bar, and card hover states using warm charcoal tint `rgba(20, 20, 19, 0.14)`.

---

## 7. Do's and Don'ts
- **Do:** Keep links and interactive cues restrained to `#CC785C` / `#A9583E` terracotta coral and `#3B7A57` sage for live inventory availability.
- **Do:** Use tabular numbers (`JetBrains Mono`) for all prices, plot areas, and RERA registration codes.
- **Don't:** Never use cool SaaS navy blues, neon chartreuse/lime accents, heavy rainbow gradients, or harsh pure-black (`#000`) / pure-white (`#FFF`) full-page backgrounds.

---

## 8. Responsive Behavior
- Mobile-first stacked editorial sections collapsing gracefully into 12-column desktop grids.
- Floating bottom compare dock & assistant controls adjust smoothly at breakpoints (`body.has-compare-tray #floatingDock`).
- Reduced-motion media queries disable smooth parallax/draw transitions while keeping all content immediately visible.
