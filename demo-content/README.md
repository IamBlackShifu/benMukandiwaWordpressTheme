# Demo Content Package

The canonical Phase 8 import is built into BM Core at **Tools > BM Demo Setup**. It creates pages, governed draft content, terms, navigation menus, front-page/blog assignments, and empty-site footer widgets.

## Import order

1. Activate the Benson Mukandiwa parent theme (or child theme) and BM Core.
2. Open **Tools > BM Demo Setup** and choose **Import demo structure**.
3. Create the Contact Form 7 forms using `contact-form-7/README.md`.
4. Import the required Elementor Free files from `elementor/`.
5. Upload approved client images using `../docs/image-integration.md`.
6. Review every draft and approval-required item before publication.

The importer is repeatable and non-destructive. It uses `_bm_demo_key` identifiers, never updates a matched record, does not delete content, does not import users, and does not fetch remote media.

Client photography is excluded from the distributable demo package. Testimonials, organisation relationships, logos, credentials, book metadata, contact details, purchase links, and quantitative claims are not manufactured by the importer.
