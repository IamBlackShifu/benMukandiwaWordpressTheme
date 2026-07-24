# Phase 1 System Architecture

## Architectural goals

The solution is a distributable WordPress parent theme, a small child theme, and a portable companion plugin. Content survives theme changes. Presentation survives optional-plugin failure. Elementor Free enhances editing but is not the rendering foundation, and Contact Form 7 remains the only public form engine.

## Repository map

```text
theme/benson-mukandiwa/          Presentation, templates, Customizer, native fallbacks
child-theme/benson-mukandiwa-child/ Safe customisation entry point
plugin/bm-core/                  CPTs, metadata, shortcodes, Elementor integration, schema helpers
demo-content/                    WXR, settings, CF7 definitions, Elementor JSON
docs/                            Product, administrator, developer, and QA documentation
tests/                           Cross-package test fixtures and integration tests
screenshots/                     Review evidence and marketplace assets
```

## Runtime layers

| Layer | Responsibility | Must not do |
|---|---|---|
| WordPress core | Content, users, media, menus, revisions, REST | Be replaced by proprietary equivalents |
| `bm-core` domain | Register portable content and sanitise metadata | Own site-wide presentation |
| `bm-core` view model | Query approved content into stable arrays | Emit theme-specific wrappers |
| Theme templates/components | Semantic presentation and PHP fallbacks | Store business data or booking submissions |
| Elementor adapters | Map editor controls/view models to widgets | Require Pro or duplicate domain queries |
| Contact Form 7 | Validation, sending, acknowledgement | Claim confirmed availability |

## Boot sequence

1. Plugin bootstrap checks WordPress/PHP minimums and loads portable content features.
2. Theme bootstrap declares supports, menus, image sizes, assets, and presentation settings.
3. Elementor integration registers only when compatible Elementor APIs are available.
4. CF7 shortcodes render only when CF7 is active; otherwise an accessible administrator-facing fallback is shown.
5. SEO/schema output is filterable and suppressed when a compatible SEO plugin owns the same graph.

## Coding boundaries

- PHP namespaces: `BensonMukandiwa\Theme` and `BensonMukandiwa\Core`.
- Compatibility bootstrap functions use `bm_theme_` and `bm_core_` prefixes.
- No page IDs, template IDs, production URLs, email addresses, or secrets in code.
- Components receive data; they do not issue unbounded queries.
- Metadata schemas define field key, type, sanitiser, capability, default, and REST visibility once.
- Public claims include a verification state and may be filtered out when not approved.

## Content rendering contract

Domain selectors return escaped-later view models containing scalar values and WordPress object IDs. Theme template parts and Elementor widgets consume the same selectors. Escaping occurs at the final output boundary according to context. This avoids duplicated queries while preserving Elementor editability.

## Asset strategy

- Source CSS/JS lives in `assets/src`; built files live in `assets/dist`.
- Vanilla JavaScript; no theme jQuery dependency.
- Register all handles globally, enqueue conditionally by template/component.
- Inline SVG sprite or individual vetted SVGs; no icon font.
- System-safe serif/sans stacks initially; local font files only with documented licence.
- Hero image uses `fetchpriority="high"`, explicit dimensions, responsive sources, and no lazy loading.
- Version 1 avoids automatic carousels; organisation proof defaults to a responsive grid.

## Extension points

Filters will cover supported CPTs, metadata schemas, settings defaults, schema enablement, verification visibility, service/book queries, CTA targets, image object position, and optional scheduling URL. Actions will cover package boot, after registration, settings registration, widget registration, and demo-import completion.

## Failure behaviour

| Missing/inactive dependency | Behaviour |
|---|---|
| `bm-core` | Theme still renders pages/posts and presents an admin recommendation |
| Elementor | PHP templates and block/editor content remain usable |
| Contact Form 7 | Contact details and a clear unavailable-form message render; no fatal shortcode |
| WooCommerce | Books continue using external links |
| SEO plugin | Lightweight filtered fallback metadata/schema may run |
| JavaScript | Navigation remains reachable; disclosures render expanded or as normal links/content |

