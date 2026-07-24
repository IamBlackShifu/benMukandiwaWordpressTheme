# Test Strategy

## Automated gates

| Gate | Scope | Pass condition |
|---|---|---|
| PHP syntax | Theme/plugin PHP | No parse errors across supported PHP versions |
| WPCS | Theme/plugin | No errors; documented narrow exceptions only |
| PHPUnit | Registration, schemas, sanitisation, selectors | Deterministic passing suite |
| ESLint | Theme/plugin source JS | No errors |
| Stylelint | Source CSS | No errors |
| Build | Production CSS/JS | Reproducible assets, no missing entry points |
| Package validation | ZIP roots/headers | WordPress-recognisable packages |

## Manual matrices

- Viewports: 320, 360, 390, 414, 768, 1024, 1280, 1440, and 1920px.
- Browsers: current Chrome, Edge, Firefox, Safari; recent Android Chrome and iOS Safari.
- Plugins: Elementor on/off, CF7 on/off, supported SEO plugin, cache plugin, SMTP plugin, optional WooCommerce.
- WordPress: current stable and one previous major where feasible; multisite smoke test where feasible.

## Critical journeys

1. Find and select an organisation or individual service.
2. Select the correct booking path and submit each form type.
3. Navigate entirely by keyboard, including mobile drawer, tabs, accordions, and galleries.
4. Browse services, speaking topics, books, recognitions, media, posts, search, pagination, and 404.
5. Edit fallback pages without Elementor and enhanced pages with Elementor Free.
6. Disable each optional dependency and confirm no fatal error or lost core content.

## Quality targets

WCAG 2.2 AA; zero keyboard traps; labelled form errors; no horizontal overflow; LCP below 2.5s, CLS below 0.1, INP below 200ms under agreed test conditions; Lighthouse Performance/Accessibility/SEO targets of 90+ on key templates, subject to hosting and third-party scripts.

