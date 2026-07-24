# Security Architecture

## Trust boundaries

- Public requests: WordPress routing, search, comments if enabled, CF7 submissions, and optional REST reads.
- Editorial input: post content, metadata, settings, media, menus, Elementor data, and external URLs.
- Third parties: embeds, retailer links, scheduling links, SMTP, analytics, and optional plugins.

## Controls

| Surface | Required controls |
|---|---|
| Meta boxes | Nonce, capability, autosave/revision guard, strict field schema, sanitisation |
| Settings | Settings API, per-field sanitisation, capability checks, no secrets |
| Output | Late context-aware escaping; `wp_kses_post` only for intentionally rich fields |
| URLs | `esc_url`, safe protocols, `noopener noreferrer`; `sponsored` when applicable |
| Queries | `WP_Query` with bounds/pagination; prepared SQL only if core APIs cannot serve |
| REST | Explicit field exposure; no internal notes, consent records, or private contacts |
| Forms | CF7 validation, honeypot/anti-spam guidance, consent copy, server-side mail configuration |
| Uploads | WordPress media APIs and allowed MIME types; no executable uploads |
| Redirects | `wp_safe_redirect` and allow-listed destinations |
| Dependencies | Version checks, graceful failure, no remote code execution |

## Privacy defaults

Do not store enquiry submissions in custom tables in version 1. Do not load maps, video, analytics, or social scripts before the relevant consent basis is established. Public repository files contain placeholder recipient addresses only. Data-controller identity, retention, lawful basis, and rights-request process are launch blockers.

## Release review

Run static analysis/WPCS, dependency audit, nonce/capability review, REST exposure review, XSS checks for all metadata, form abuse testing, redirect review, and a manual secret scan before packaging.

