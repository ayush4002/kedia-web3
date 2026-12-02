# DESIGN.md — Kedia Builders & Colonizers (Modern Architectural Bento)

> Custom architectural real-estate design system built on **Travertine Stone**, **Deep Forest Olive**, **Obsidian Ink**, and **Copper Sand** accents. Features interactive split hero switching, asymmetric 12-column Bento showcase grids, and crisp geometric sans-serif typography (`Outfit` + `Inter`).

---

## 1. Visual Theme & Atmosphere
- **Mood:** Architectural studio, sunlit materiality, tactile stone & timber warmth, modern spatial geometry. Distinct from both generic corporate templates and dark AI blueprint aesthetics.
- **Design Philosophy:** *Material Contrast & Bento Rhythm.* Warm Travertine Stone (`#F4F2ED`) meets pure white surfaces (`#FFFFFF`), anchored by Deep Forest Olive (`#1A2E25`) feature bands, Obsidian Ink (`#111315`) typography, and Copper Sand (`#C67D4B`) interactive highlights.

---

## 2. Color Palette & Roles

| Role | Token | Hex Code | Functional Usage |
| :--- | :--- | :--- | :--- |
| Primary Canvas | `paper` / `bg-white` | `#FFFFFF` | Clean white bento cards, showcase tiles & reading blocks |
| Travertine Surface | `paper.100` | `#F4F2ED` | Signature warm travertine stone backgrounds, header & hero |
| Limestone Tint | `paper.200` | `#EAE6DD` | Hover states, soft stone pills & secondary panels |
| Travertine Border | `paper.300` | `#DCD6CA` | Subtle 1px stone structural dividers & borders |
| Forest Olive | `navy` (`DEFAULT`) | `#1A2E25` | Deep architectural olive for signature bands, buttons & primary headings |
| Obsidian Ink | `navy.900` / `ink` | `#111315` | Ultra-crisp obsidian text, footer anchor & dark overlay cards |
| Forest Hover | `navy.700` | `#233C31` | Elevated olive panel & interactive hover background |
| Copper Sand | `brass` (`DEFAULT`) | `#C67D4B` | Warm architectural copper-sand highlights, badges & primary accent buttons |
| Copper Light | `brass.300` / `400` | `#DFA57B` / `#D18D5E` | Highlights on dark forest olive surfaces |
| Deep Copper | `terracotta` / `brass.700` | `#8F5127` | Active link & hover contrast states |
| Status Available | `status.available` | `#1F7A53` | Architectural sage green for available units |
| Status Hold | `status.hold` | `#C67D4B` | Copper amber for held inventory |
| Status Sold | `status.sold` | `#6B7280` | Neutral slate stone for sold units |

---

## 3. Typography Rules
- **Display & Headings (`Outfit`):** Crisp geometric sans-serif with tight architectural tracking (`-0.03em` on hero titles) and confident medium-to-bold weights (`600–700`).
- **Body & Telemetry (`Inter`):** Everyday high-clarity sans-serif with `tabular-nums` alignment for RERA IDs, pricing, and plot dimensions.

---

## 4. Layout & Signature Patterns
- **Centered Capsule Navbar:** Sticky Travertine bar (`#F4F2ED/95`) with frosted white navigation pill (`bg-white/85 rounded-full border-[#DCD6CA]`).
- **Interactive Split Hero:** Bold typographic left panel with compact white property search bar paired with a live interactive project reel switcher on the right.
- **12-Column Bento Showcase Grid:** Asymmetric flagship plate (`7 cols × 2 rows`) beside stacked cards (`5 cols`) and a 3-card row (`4 cols` each).
- **Jaipur Corridor Explorer:** Interactive corridor tabs (`Sikar Road`, `Ajmer Road`, `Vaishali Nagar`, `Bani Park`) inside a Deep Forest Olive `#1A2E25` band.
