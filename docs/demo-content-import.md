# Demo Content and Import Guide

Release 1.0.0 installs approved text, 13 approved non-watermarked Benson photographs, five approved Thinkers360 badge assets, seven source-linked media features, all seven Contact Form 7 forms, and all 13 Elementor saved templates when Contact Form 7 and Elementor are active. It also provides an importer-scoped reset for clean E2E testing. Missing integrations can be added by activating the dependency and safely running **Tools > BM Demo Setup** again.

## What Phase 8 installs

- 15 structural pages with native PHP template assignments.
- A static Home page and Insights posts page.
- Eight proposed services and four speaking topics saved as approval-required drafts.
- One unmistakable draft testimonial placeholder and one organisation placeholder.
- Audience, industry, book-theme, media-format, and recognition-type terms.
- Primary, footer, and legal menus assigned to theme locations.
- Two footer widgets, only when those widget areas are empty.

## Safe-import guarantees

Only administrators can run the nonce-protected importer. Each record receives a stable `_bm_demo_key`; subsequent runs skip matching records. Existing content, populated footer widget areas, users, uploads, and remote resources are never overwritten or deleted.

## Full setup sequence

1. Activate the theme and BM Core, then run **Tools > BM Demo Setup**.
2. Confirm Home and Insights under **Settings > Reading** and review all three menus.
3. Configure the seven forms from `demo-content/contact-form-7/` and replace template mailboxes.
4. Import only required files from `demo-content/elementor/`. Native PHP fallbacks make Elementor optional.
5. Map approved images using `docs/image-integration.md`.
6. Replace legal placeholders and enter approved contact/social settings.
7. Review and approve draft records individually before publishing.

## Acceptance checks

- A second import creates no duplicate posts or menu items.
- Home, Insights, and menu locations are assigned correctly.
- Claim-bearing and placeholder custom records remain drafts.
- Existing populated widget areas remain unchanged.
- No remote request occurs during import.
