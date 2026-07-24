# Benson Mukandiwa Design System

**Phase:** 2  
**Status:** Approved-for-implementation foundation; brand assets and font licensing remain pending.  
**Design idea:** **Measured Authority** — editorial confidence, African and international relevance, human warmth, and evidence-led credibility without visual noise.

## Principles

1. **Authority through restraint.** Strong type, deliberate spacing, and evidence carry more weight than effects.
2. **Human before institutional.** Benson’s face and real engagements lead; badges and logos support.
3. **Outcomes before labels.** Service components explain the change a visitor can expect.
4. **Proof with provenance.** Recognition components include issuer, year, and verification path—not badge walls.
5. **Accessible by default.** Interaction never depends on hover, colour alone, animation, or pointer precision.
6. **Editorial rhythm.** Dense credentials alternate with calm whitespace, photography, and concise action points.

## Colour tokens

| Token | Value | Primary use |
|---|---:|---|
| `--bm-navy-950` | `#06182B` | Footer, deep feature panels |
| `--bm-navy-900` | `#0B2340` | Primary brand, headings, buttons |
| `--bm-navy-800` | `#12385F` | Hover/accent surfaces |
| `--bm-gold-500` | `#C8A24A` | Rules, small highlights, focus companion |
| `--bm-gold-400` | `#D8B96B` | Dark-surface highlights |
| `--bm-ivory` | `#FCFAF5` | Warm editorial background |
| `--bm-white` | `#FFFFFF` | Primary surface |
| `--bm-grey-50` | `#F7F9FC` | Cool alternating surface |
| `--bm-grey-100` | `#EDF1F6` | Borders/subtle panels |
| `--bm-grey-300` | `#C8D1DC` | Stronger borders |
| `--bm-grey-700` | `#465465` | Secondary copy |
| `--bm-charcoal` | `#17202A` | Body copy |
| `--bm-success` | `#237A57` | Valid/success states |
| `--bm-error` | `#B42318` | Error states |

Gold is never used for body text on white. White on navy and navy on white form the main high-contrast pairing. Colour contrast must be tested again if Customizer colour controls are introduced.

## Typography

The launch-safe stack uses Georgia for display and modern system sans-serif for interface/body text. A licensed local serif may replace Georgia later without changing the scale.

| Role | Family | Size | Line height | Notes |
|---|---|---|---|---|
| Display | Georgia stack | `clamp(2.85rem, 6vw, 6.25rem)` | 0.98 | Homepage hero only |
| H1 | Georgia stack | `clamp(2.5rem, 5vw, 4.8rem)` | 1.02 | One primary page heading |
| H2 | Georgia stack | `clamp(2rem, 3.8vw, 3.6rem)` | 1.08 | Section headings |
| H3 | Georgia stack | `clamp(1.35rem, 2vw, 1.75rem)` | 1.2 | Component headings |
| Lead | Sans stack | `clamp(1.08rem, 1.5vw, 1.3rem)` | 1.65 | Introductory copy |
| Body | Sans stack | `1rem` | 1.7 | Default reading text |
| Small | Sans stack | `0.875rem` | 1.55 | Metadata, not legal fine print |
| Eyebrow | Sans stack | `0.75rem` | 1.3 | Uppercase, tracked, concise |

Paragraph measure is capped near 68 characters. Serif italics are reserved for editorial quotations, not long content.

## Spacing and layout

The base spacing scale is `4, 8, 12, 16, 24, 32, 48, 64, 96, 128px`. Section padding uses `clamp(4.5rem, 9vw, 8rem)`. The content container is `min(100% - 2rem, 75rem)`; the wide container is `min(100% - 2rem, 87.5rem)`; reading width is `46rem`.

Grid gaps scale from 16px on small screens to 32px on large screens. Layouts collapse by available component width where possible, not by device assumptions alone.

## Shape, borders, and depth

- Small radius: `4px`; default: `10px`; large editorial image: `18px`.
- Cards primarily use borders and surface changes. Shadows are rare and soft.
- Gold rules are 2px or 3px, never thick ornamental bars.
- Photographs may use one deliberately squared corner as a distinctive motif.

## Components

### Buttons and links

Primary buttons are navy with white text; secondary buttons are outlined navy; inverse buttons are white on dark surfaces; text links use an arrow cue and visible underline on hover/focus. Minimum target height is 44px. Disabled states retain readable contrast and never communicate status by opacity alone.

### Header and navigation

The utility bar is optional. Desktop navigation remains calm with one gold “Book Benson” action. The sticky state shortens vertical padding without changing layout. Mobile navigation is a modal drawer with a close button, focus trap, Escape handling, body scroll lock, and a no-JavaScript fallback in the production theme.

### Cards

Service cards combine a numeric/category marker, outcome headline, short explanation, and directional link. Book cards preserve cover proportions. Recognition cards show badge/certificate alongside plain-text issuer, year, category, and verification link. Testimonials use quotation marks decoratively while the quotation remains real text.

### Forms

Labels remain visible above controls. Required status is stated textually. Fields are at least 48px high. Focus uses a navy outline plus gold offset shadow. Errors appear beside the field and in an announced summary. Forms are one column by default and become two columns only for short, logically paired fields.

### Tabs and accordions

Tabs use correct `tablist`, `tab`, and `tabpanel` semantics with arrow-key navigation. On narrow screens they may become a horizontally scrollable tablist, never clipped. Accordions use native buttons with `aria-expanded` and keep content available when JavaScript fails.

### Stats and proof

Stats use editable values, descriptive labels, and source/verification support. Unknown values are omitted—not shown as zero. Organisation marks default to a static responsive grid. Any future carousel requires pause/play, labelled controls, and no forced auto-rotation.

### Imagery

Portraits use `object-fit: cover` with documented focal-point utilities. The current provisional hero uses a separate copy column because the source image lacks sufficient desktop width. Documentary images retain truthful context and captions. Recognition image text is duplicated as accessible HTML content.

## Responsive rules

| Width | Key behavior |
|---:|---|
| 320–479px | Single-column content, full-width actions where helpful, compact 16px gutters |
| 480–767px | Larger gutter, two-column micro-grids only where content remains legible |
| 768–1023px | Split sections selectively; navigation remains mobile until content fits |
| 1024–1279px | Desktop navigation and multi-column service/book layouts |
| 1280px+ | Full editorial rhythm; line lengths remain capped |

No fixed-height text containers, hover-only disclosure, horizontal page overflow, or typography smaller than 14px for meaningful interface text.

## Motion

Default transitions are 160–240ms and limited to colour, border, and small transforms. Reveal animation is optional and never required to access content. Under `prefers-reduced-motion: reduce`, smooth scrolling, transitions, and animations are removed.

## Accessibility implementation checklist

- Semantic landmarks and one visible-on-focus skip link.
- Logical heading order and one H1 per rendered page.
- `:focus-visible` treatment on every actionable control.
- 44×44px minimum touch targets.
- Navigation drawer focus trap and Escape close.
- Tabs support Left/Right/Home/End; accordions expose state.
- Form labels, instructions, errors, and status messages are programmatically associated.
- Decorative images have empty alt text; contextual images receive concise alt text.
- Recognition claims are available as text, not only pixels.
- Component reflow works at 400% zoom and 320 CSS pixels.

## Implementation tokens

The static preview in `/design-preview` is the visual reference for Phase 3. Production CSS will move to the theme’s component architecture; the preview is not enqueued by WordPress.

