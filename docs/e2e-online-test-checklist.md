# Online E2E Test Checklist

Record the staging URL, WordPress/PHP versions, active theme, active plugins, browser/device, result, screenshot, and defect reference for each run.

## Installation and import

- Parent theme installs without an archive or stylesheet error.
- Child theme recognises the parent and can be activated.
- BM Core activates without a fatal error or unexpected notice.
- Demo setup completes and a second run creates no duplicates.
- Home, Insights, menus, and permalinks are assigned correctly.

## Visitor journeys

- Home to Speaking to booking form.
- Home to Consulting to consultation form.
- Services archive to a published test service and its CTA.
- Books archive to a published test book and external purchase link.
- Media, credentials, organisations, About, Contact, privacy, and terms pages.
- Search with results and without results; blog archive and single post; 404 page.

## Forms

- Test all seven Contact Form 7 configurations.
- Validate required, email, telephone, date, consent, select, textarea, and anti-spam behaviour.
- Confirm administrator mail, acknowledgement mail, reply-to, subject, submission status, and privacy wording.
- Confirm no sensitive form values appear in URLs, analytics events, or server error pages.

## Responsive and accessibility

- Test at 320, 375, 768, 1024, 1440, and 1920 CSS pixels.
- Navigate every interactive element using keyboard only.
- Confirm visible focus, skip link, menu focus return, headings, landmarks, labels, errors, contrast, zoom at 200%, reduced motion, and screen-reader announcements.
- Check portrait focal points and ensure the hero image is not lazy-loaded.

## Performance and compatibility

- Run Lighthouse mobile and desktop on Home, Speaking, Consulting, and one single record.
- Record Core Web Vitals, transferred bytes, request count, console errors, and failed network requests.
- Test current Chrome, Firefox, Safari, and Edge where available.
- Confirm behaviour with Elementor disabled, Contact Form 7 disabled, BM Core disabled, and no JavaScript.

## Security and governance

- Confirm non-administrators cannot access or trigger demo setup.
- Check HTML output for escaping and forms/admin actions for nonces.
- Confirm all proposed content remains draft until deliberately approved.
- Confirm no placeholder endorsement, logo, relationship, statistic, contact detail, ISBN, purchase link, or credential is public.
- Remove test submissions and accounts before launch.
