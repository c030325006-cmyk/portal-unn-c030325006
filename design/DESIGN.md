---
name: Universitas Negeri Nusantara
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#44474f'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#747780'
  outline-variant: '#c4c6d0'
  surface-tint: '#435e90'
  primary: '#00183b'
  on-primary: '#ffffff'
  primary-container: '#0b2d5c'
  on-primary-container: '#7b96cb'
  inverse-primary: '#acc7ff'
  secondary: '#1d4ed8'
  on-secondary: '#ffffff'
  secondary-container: '#4069f2'
  on-secondary-container: '#fffbff'
  tertiary: '#2b1300'
  on-tertiary: '#ffffff'
  tertiary-container: '#4a2400'
  on-tertiary-container: '#df7c0f'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d7e2ff'
  primary-fixed-dim: '#acc7ff'
  on-primary-fixed: '#001b40'
  on-primary-fixed-variant: '#2a4676'
  secondary-fixed: '#dce1ff'
  secondary-fixed-dim: '#b7c4ff'
  on-secondary-fixed: '#001551'
  on-secondary-fixed-variant: '#0039b5'
  tertiary-fixed: '#ffdcc3'
  tertiary-fixed-dim: '#ffb77d'
  on-tertiary-fixed: '#2f1500'
  on-tertiary-fixed-variant: '#6e3900'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 28px
    fontWeight: '700'
    lineHeight: 36px
    letterSpacing: -0.015em
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.015em
  headline-md-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.01em
  title-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  title-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 26px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 26px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 22px
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 18px
  label-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 11px
    fontWeight: '600'
    lineHeight: 14px
    letterSpacing: 0.03em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  gutter: 1.5rem
  margin: 1.5rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
---

## Brand & Style

This design system establishes the digital identity for Universitas Negeri Nusantara (UNN), an Indonesian higher-education institution. The brand personality is modern, authoritative, clean, and structured—balancing institutional gravitas with accessible, contemporary usability.

The target audience spans prospective students, current undergraduates and postgraduates, faculty, researchers, and administrative staff. The interface should evoke trust, academic rigor, and clarity, making complex institutional workflows—such as course registration, research repositories, and admissions—feel effortless and organized.

The visual language draws from **Corporate / Modern** and **Minimalism** principles: generous whitespace, disciplined typographic hierarchy, crisp structural alignment, and restrained color usage where deep navy anchors authority and gold highlights key academic milestones.

## Colors

The palette is built on a high-contrast light mode foundation (`#FFFFFF` pure white and `#F8FAFC` soft slate) to maximize readability for long-form academic content and data-heavy portals.

- **Primary (`#0B2D5C` — Deep Academic Navy):** Used for primary navigation bars, institutional headers, primary text emphasis, and foundational brand moments.
- **Secondary (`#1D4ED8` — Nusantara Royal Blue):** Reserved for interactive accents, links, active tab indicators, and primary interactive controls.
- **Tertiary (`#D97706` — Cendekia Gold):** Applied sparingly for high-priority CTAs (e.g., "Daftar Sekarang"), achievement badges, accreditation seals, and important status highlights.
- **Neutral (`#F8FAFC` — Soft Slate):** Provides subtle surface differentiation for secondary backgrounds, sidebars, and alternating table rows against `#FFFFFF` primary cards.

All text and interactive elements must maintain WCAG AA contrast ratios (minimum 4.5:1 for body text, 3:1 for large text and UI components).

## Typography

**Plus Jakarta Sans** serves as the unified typeface across headlines, body copy, and UI labels, delivering a clean, geometric, and contemporary Indonesian institutional voice.

- **Hierarchy:** Headlines use bold weights (`700`) with tight negative letter-spacing to anchor page sections, while body copy uses regular (`400`) with generous line heights (`1.5x`–`1.6x`) for comfortable reading of academic notices and syllabi.
- **Responsive Scaling:** Display and large headline roles (`headline-lg`, `headline-md`) step down to mobile-specific tokens on viewports below `768px` to prevent awkward line wrapping.
- **Labels & Metadata:** Uppercase or semi-bold (`600`) label styles with subtle positive tracking are used for faculty tags, semester codes, and form labels.

## Layout & Spacing

The design system uses a **12-column fluid grid** on desktop with a maximum content container width of `1280px`, ensuring generous whitespace and structured alignment across all portal pages.

- **Desktop (`>= 1024px`):** 12 columns, `24px` (`1.5rem`) gutters, and `24px`–`48px` outer margins. Content cards typically span 3, 4, or 6 columns.
- **Tablet (`768px` – `1023px`):** 8 columns, `20px` gutters, and `24px` outer margins. Multi-column grids reflow into 2-column layouts.
- **Mobile (`< 768px`):** 4 columns, `16px` gutters, and `16px` outer margins. All multi-column card grids stack into a single vertical column.

Component internal padding and element gaps strictly follow the `space-*` scale (`space-xs` through `space-xl`) to maintain a predictable, rhythmic cadence.

## Elevation & Depth

Hierarchy is communicated through a combination of **low-contrast outlines** and **subtle ambient shadows**, keeping the interface crisp and structured without visual heaviness.

- **Base Surfaces:** Primary canvas (`#FFFFFF`) and secondary sections (`#F8FAFC`) sit flat on the base plane, separated by `1px` low-contrast borders (`#E2E8F0`).
- **Elevated Academic Cards:** Interactive cards, course modules, and announcement panels use a `#FFFFFF` surface, a `1px` subtle border, and a soft ambient shadow (`0 4px 12px -2px rgba(11, 45, 92, 0.06)`), tinted slightly with Deep Academic Navy.
- **Overlays & Modals:** Dropdown menus, academic calendars, and modal dialogs elevate further with a deeper diffused shadow (`0 12px 24px -4px rgba(11, 45, 92, 0.12)`).

## Shapes

The design system adopts a **Soft** (`roundedness: 1`) shape language, pairing `0.25rem` (`4px`) base corners on compact controls (inputs, checkboxes, small badges) with `0.5rem` (`8px`) on buttons and cards, and `0.75rem` (`12px`) on large hero containers and modals. This restrained curvature reinforces institutional authority while remaining modern and approachable.

## Components

- **Buttons:**
  - *Primary:* Solid `#0B2D5C` (Deep Academic Navy) background with `#FFFFFF` text, `8px` (`rounded-lg`) corners, and `space-sm` vertical / `space-lg` horizontal padding.
  - *Secondary / Accent:* Solid `#1D4ED8` (Nusantara Royal Blue) for key interactive actions, or outlined `#0B2D5C` with `1px` border on `#FFFFFF`.
  - *Highlight CTA:* Solid `#D97706` (Cendekia Gold) reserved exclusively for high-priority admissions or registration actions.
- **Chips & Badges:** Compact pills (`rounded-lg` or full pill for status) using `label-md` typography. Academic status badges (e.g., "Terakreditasi Unggul", "Beasiswa") use soft tinted backgrounds with `#D97706` or `#1D4ED8` text.
- **Lists:** Clean vertical stacks separated by `1px` `#E2E8F0` dividers, with `space-md` vertical padding per row and clear left-aligned iconography or metadata.
- **Checkboxes & Radio Buttons:** `1.25rem` (`20px`) controls with `1.5px` `#94A3B8` borders, transitioning to `#1D4ED8` fill with `#FFFFFF` checkmarks when selected.
- **Input Fields:** `#FFFFFF` background, `1px` `#CBD5E1` border, `0.25rem` (`4px`) corners, and `space-sm` / `space-md` padding. Focus states display a `2px` `#1D4ED8` ring.
- **Academic Cards:** `#FFFFFF` surface, `1px` `#E2E8F0` border, `0.5rem` (`8px`) corners, `space-lg` internal padding, and subtle navy-tinted ambient shadow on hover.
- **Portal-Specific Components:** Include structured **Breadcrumb Navigation** for deep faculty hierarchies, **Announcement Tickers/Banners** with `#F8FAFC` backgrounds and `#D97706` left accent bars, and **Data Tables** with `#F8FAFC` sticky headers for course schedules and grade transcripts.