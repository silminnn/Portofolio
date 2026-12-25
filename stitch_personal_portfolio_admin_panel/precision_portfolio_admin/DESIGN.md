---
name: Precision Portfolio & Admin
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
  on-surface-variant: '#434655'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#737686'
  outline-variant: '#c3c6d7'
  surface-tint: '#0053db'
  primary: '#004ac6'
  on-primary: '#ffffff'
  primary-container: '#2563eb'
  on-primary-container: '#eeefff'
  inverse-primary: '#b4c5ff'
  secondary: '#545f73'
  on-secondary: '#ffffff'
  secondary-container: '#d5e0f8'
  on-secondary-container: '#586377'
  tertiary: '#48566a'
  on-tertiary: '#ffffff'
  tertiary-container: '#606e83'
  on-tertiary-container: '#e9f0ff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe1ff'
  primary-fixed-dim: '#b4c5ff'
  on-primary-fixed: '#00174b'
  on-primary-fixed-variant: '#003ea8'
  secondary-fixed: '#d8e3fb'
  secondary-fixed-dim: '#bcc7de'
  on-secondary-fixed: '#111c2d'
  on-secondary-fixed-variant: '#3c475a'
  tertiary-fixed: '#d5e3fc'
  tertiary-fixed-dim: '#b9c7df'
  on-tertiary-fixed: '#0d1c2e'
  on-tertiary-fixed-variant: '#3a485b'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.2'
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
    letterSpacing: 0em
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
    letterSpacing: 0em
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.5'
    letterSpacing: 0em
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: '1.4'
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 48px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
  section-padding: 80px
---

## Brand & Style
The design system is rooted in **Modern Minimalism**. It prioritizes clarity, intentionality, and high-end professional utility. The brand personality is "Simple, Personal, and Professional," avoiding visual noise in favor of functional elegance. 

The aesthetic avoids trends like glassmorphism or heavy gradients, instead relying on precise alignment, generous whitespace, and a sophisticated typographic hierarchy to create a bespoke, high-end feel. The interface should evoke a sense of calm authority and organized competence.

## Colors
The palette is centered on a "Professional Blue" primary color, used sparingly for calls to action and key indicators. 

- **Primary**: #2563EB (Blue) — Used for primary buttons, active states, and brand accents.
- **Surface/Background**: #FFFFFF — Pure white backgrounds provide a clean canvas for content.
- **Heading Text**: #1E293B (Dark Navy) — High contrast for immediate legibility.
- **Body Text**: #475569 (Slate Gray) — Softer contrast for comfortable long-form reading.
- **Accents**: #F0F9FF (Light Sky Blue) — Used for subtle section backgrounds, hover states, and ghost button backgrounds.
- **Borders**: #E2E8F0 — Thin, light gray lines for soft structural definition.

## Typography
The system uses a pairing of **Plus Jakarta Sans** for headlines and **Inter** for body text. 

- **Headlines**: Set with negative letter spacing at larger sizes to create a modern, "tight" editorial feel. Use bold and semi-bold weights to establish a clear hierarchy.
- **Body**: Inter provides a neutral, utilitarian foundation for both the creative portfolio and the data-heavy admin panel. 
- **Labels**: Small caps or uppercase should be used for `label-sm` to differentiate metadata from body text in the admin dashboard.

## Layout & Spacing
The design system employs a **Fluid Grid** model with high-margin whitespace to create a bespoke feel.

- **Grid**: A 12-column grid for desktop with 24px gutters.
- **Rhythm**: All spacing is based on an 8px base unit. 
- **Margins**: Generous outer margins (48px+) on desktop prevent the content from feeling cramped.
- **Admin Panel**: For the dashboard, use a "Sticky Sidebar" layout (280px width) with a fluid content area. Use `stack-md` (16px) for internal card padding and `stack-lg` (32px) for gaps between dashboard widgets.

## Elevation & Depth
This design system avoids heavy shadows. Depth is communicated primarily through **Tonal Layering** and **Low-Contrast Outlines**.

- **Level 0 (Base)**: Pure White (#FFFFFF).
- **Level 1 (Cards/Containers)**: Background color #FFFFFF with a 1px border of #E2E8F0.
- **Interactive State**: On hover, elements may transition from a 1px #E2E8F0 border to a 1px #2563EB border, or receive a very soft, high-diffusion shadow (0px 4px 20px rgba(30, 41, 59, 0.05)).
- **Overlays**: Modals and dropdowns use a subtle shadow to separate them from the base layer, but maintain the thin #E2E8F0 border.

## Shapes
The shape language is refined and consistent. A "Rounded" approach (0.5rem / 8px) is the standard for primary UI elements.

- **Standard (8px)**: Buttons, Input fields, and small Chips.
- **Large (16px)**: Dashboard cards, project thumbnails, and modal containers.
- **Circle**: Used exclusively for user avatars and icon backgrounds.

## Components
Consistent component behavior across the portfolio and admin panel:

- **Buttons**:
  - *Primary*: Solid #2563EB with White text. 8px corner radius.
  - *Secondary*: Light Blue #F0F9FF background with #2563EB text. No border.
  - *Ghost*: Transparent background, 1px #E2E8F0 border.
- **Input Fields**: 1px #E2E8F0 border, 8px radius. On focus, the border changes to #2563EB with a 2px outer "glow" of #F0F9FF.
- **Cards**: Pure white background, 1px #E2E8F0 border, 16px radius. Padding should be 24px (stack-lg) for portfolio items and 16px (stack-md) for admin widgets.
- **Chips**: Used for categories/tags. Background #F8FAFC, border #E2E8F0, text #475569.
- **Icons**: Use thin-stroke (2px) line art. Icons should always be the same color as the accompanying text or the Primary Blue when used as decorative accents.
- **Data Tables (Admin)**: No vertical borders. Horizontal borders only (#E2E8F0). Header row uses #F8FAFC background with `label-sm` typography.