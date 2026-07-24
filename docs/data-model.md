# Phase 1 Data Model

## Shared governance fields

Evidence-bearing records use `_bm_verification_status` with `placeholder`, `approval_required`, or `verified`; `_bm_verification_source_url`; `_bm_internal_source_note`; and `_bm_display_order`. Only `verified` records are eligible for production proof sections by default. Internal notes never appear publicly or in public REST responses.

## Post types

| Type | Public | Archive | REST | Core fields | Key metadata |
|---|---:|---:|---:|---|---|
| `bm_service` | Yes | Yes | Yes | Title, editor, excerpt, featured image | Audience, outcomes, formats, duration, industries, icon, CTA, featured |
| `bm_book` | Yes | Yes | Yes | Title, editor, excerpt, featured image | Year, themes, audience, outcomes, ISBN, publisher, purchase URLs, featured |
| `bm_speaking_topic` | Yes | Optional | Yes | Title, editor, excerpt, featured image | Audience, takeaways, duration, mode, related services, CTA |
| `bm_testimonial` | Yes | No | Restricted fields | Title for admin, quote | Person, role, organisation, photo, source, consent, featured |
| `bm_organisation` | Yes | No | Restricted fields | Name, logo | Website, industry, relationship, approval, order |
| `bm_recognition` | Yes | Yes | Yes | Title, editor, featured image | Issuer, year, category, verification URL, order |
| `bm_media` | Yes | Yes | Yes | Title, editor, excerpt, featured image | Outlet, format, date, source/embed URL, press asset, featured |

## Taxonomies

| Taxonomy | Objects | Purpose |
|---|---|---|
| `bm_service_audience` | Services | Organisations, individuals, both |
| `bm_industry` | Services, organisations, media | Consistent sector discovery |
| `bm_book_theme` | Books | Publication discovery without hard-coded filters |
| `bm_media_format` | Media | Interview, podcast, video, article, press |
| `bm_recognition_type` | Recognitions | Award, ranking, fellowship, certification, role |

## Capabilities and editorial policy

Phase 1 proposes normal `edit_posts`-mapped capabilities for initial simplicity, with per-type capability maps generated for future delegation. Publishing testimonials, organisations, and recognitions must additionally respect verification status in front-end selectors. Meta-box saving requires nonce, autosave/revision guards, post-type check, field-specific capability, sanitisation, and old-value preservation on absent fields.

## Settings

One namespaced option, `bm_site_settings`, stores presentation-neutral operational values: public contact channels, social URLs, scheduling URL, form IDs/slugs, and schema identity fields. Theme presentation settings remain theme mods. Each value has a schema, sanitiser, default, and public/private designation.

## Profile-derived draft content

The Brilliance Magazine profile can seed draft records for credentials, recognitions, roles, and books. Import logic must mark all such records `approval_required`; it must not publish them automatically. Book titles and years must be reconciled against publisher/retailer pages before import.

