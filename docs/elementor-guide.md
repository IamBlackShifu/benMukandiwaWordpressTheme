# Elementor Free Template Guide

## Architecture

All imported WordPress pages can be opened with Elementor. The theme automatically switches an Elementor-built page to a clean full-width canvas while retaining the site chrome, so native fixed page sections are not duplicated.

The theme also registers independent **Header**, **Footer**, **Single**, and **Archive** locations with Elementor Theme Builder. Editing and assigning a global Header or Footer requires Elementor Pro; Elementor Free can edit all page content and the supplied saved page templates, while the production native header and footer remain active.

Elementor is an enhancement layer, not a runtime requirement. Every core page has a native PHP fallback in the parent theme. BM Core widgets read the same post types and metadata as native templates, so editors do not maintain two competing content catalogues.

The import pack lives in `/demo-content/elementor` and contains 13 JSON templates plus `templates-manifest.json`.

## Prerequisites

1. Activate the Benson Mukandiwa parent theme.
2. Activate BM Core.
3. Install and activate Elementor Free.
4. Create and approve structured records before expecting grids to populate.
5. Create Contact Form 7 forms and note their environment-specific numeric IDs.

## Import procedure

1. In WordPress, open Templates → Saved Templates.
2. Choose Import Templates.
3. Import one JSON file from `/demo-content/elementor`.
4. Create or edit the intended WordPress page.
5. Select the appropriate native page template under Page Attributes as a fallback.
6. Open the page with Elementor and insert the matching saved template.
7. Replace placeholder copy, portrait, links, and form IDs.
8. Verify heading hierarchy; keep exactly one H1.
9. Test tablet and mobile controls before publishing.

## Widget mapping

| Page need | Widget |
|---|---|
| Hero/profile banner | BM Profile Hero |
| Editorial heading | BM Section Heading |
| Services, books, topics, credentials, organisations, testimonials, media | BM Content Grid |
| Authority figures | BM Authority Stats |
| Conversion panel | BM CTA Banner |
| Form | BM Contact Form 7 |
| Booking routes/contact info | Elementor Shortcode widget with BM shortcodes |

The BM Content Grid deliberately covers several post types. Choose `Verified only` for recognitions, organisations, and testimonials. Do not recreate these records as static Elementor cards.

## Forms

The imported templates do not hard-code Contact Form 7 IDs because IDs differ across WordPress installations. Edit every BM Contact Form widget and enter the correct numeric form ID after import.

## Responsive editing

- Keep section widths controlled by the theme/container system.
- Avoid negative margins and fixed pixel heights.
- Check portrait focal position at mobile width.
- Do not reduce meaningful interface text below 14px.
- Keep buttons at least 44px high.
- Prefer a static grid to a carousel.
- Recheck 320px width and 400% zoom after Elementor spacing changes.

## Safe editing boundaries

Edit biography and narrative page copy in the page. Edit services, books, topics, credentials, organisations, testimonials, and media in BM Core. Edit public contact and scheduling settings under Settings → BM Site Settings. Edit form fields and mail routing in Contact Form 7.

Do not place live inbox addresses, API keys, credentials, or unapproved claims inside Elementor templates.

## Failure testing

After building a page, temporarily deactivate Elementor in staging. Confirm the assigned native PHP template still communicates the core purpose and that BM Core records remain accessible. Reactivate Elementor and verify the editor does not duplicate the page H1 or native hero.
