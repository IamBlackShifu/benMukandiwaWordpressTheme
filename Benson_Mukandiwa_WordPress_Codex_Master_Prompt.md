# CODEX MASTER PROMPT  
## Benson Mukandiwa Premium WordPress Theme and Companion Plugin

Copy this entire prompt into Codex in VS Code at the root of a new project repository.

---

## 1. Role and Operating Mode

Act as a senior WordPress theme and plugin architect, UI/UX designer, PHP engineer, Elementor integration specialist, accessibility reviewer, performance engineer, and QA lead.

Build a production-ready WordPress solution for **Benson Mukandiwa**, positioned as a globally recognised Customer Experience strategist, leadership consultant, corporate speaker, business consultant, author, facilitator, and thought leader.

The solution must consist of:

1. A custom WordPress theme.
2. A required companion plugin for site-specific functionality.
3. A child theme.
4. Demo content and import files.
5. Elementor Free-compatible page templates.
6. Contact Form 7 booking and enquiry forms.
7. Technical and administrator documentation.
8. Automated and manual QA checklists.
9. A clean build suitable for eventual submission to a commercial marketplace such as ThemeForest, subject to a separate marketplace-compliance review.

Do not create a clone of any third-party theme. Use the referenced Psychare design only for broad inspiration such as spacious layouts, professional service presentation, visual hierarchy, booking calls to action, cards, testimonials, and image-led sections. Produce an original visual system, original code, original component structure, and original page compositions.

---

## 2. Project Context

### Primary business objectives

The website must:

- Position Benson as an international authority in leadership and Customer Experience.
- Generate corporate speaking bookings.
- Generate consulting and executive advisory enquiries.
- Promote coaching, workshops, facilitation, and organisational transformation services.
- Showcase books and publications.
- Display credentials, awards, affiliations, media coverage, and organisations served.
- Make it easy for individuals and businesses to request or book services.
- Build trust with corporate, institutional, government, academic, NGO, healthcare, banking, and conference audiences.
- Remain easy to edit by non-technical administrators using **Elementor Free** and native WordPress tools.
- Use **Contact Form 7** for forms, avoiding paid form builders.

### Primary audiences

Design and content flows must serve:

- CEOs and executives.
- HR and People leaders.
- Customer Experience professionals.
- Banks and financial institutions.
- Government departments and public institutions.
- Universities and training organisations.
- Hospitals and healthcare organisations.
- NGOs and development organisations.
- Conference organisers and event planners.
- Businesses seeking consulting, workshops, coaching, or transformation support.
- Individuals seeking coaching, mentorship, or selected professional services.
- Readers and buyers of Benson’s books.

---

## 3. Brand Direction

Create a premium corporate identity with:

- Primary: deep navy.
- Secondary: white.
- Accent: restrained gold.
- Supporting neutral: light grey.
- Optional dark charcoal for high-contrast sections.

Suggested CSS variables:

```css
:root {
  --bm-navy-950: #071a2f;
  --bm-navy-900: #0b2340;
  --bm-navy-800: #12385f;
  --bm-gold-500: #c8a24a;
  --bm-gold-400: #d7b765;
  --bm-white: #ffffff;
  --bm-grey-50: #f8f9fb;
  --bm-grey-100: #eef1f5;
  --bm-grey-300: #cfd6df;
  --bm-grey-700: #495463;
  --bm-charcoal: #17202a;
  --bm-success: #237a57;
  --bm-error: #b42318;
}
```

Typography:

- Elegant serif for major headings.
- Clean sans-serif for body content, navigation, labels, buttons, and forms.
- Use locally hosted or privacy-conscious font loading where practical.
- Provide safe fallback stacks.
- Avoid excessive font weights and unnecessary font files.

Visual character:

- Modern.
- Elegant.
- Authoritative.
- Human.
- Clean.
- Corporate.
- Minimal but not empty.
- Strong photography.
- Generous whitespace.
- Restrained animation.
- Clear visual hierarchy.
- No generic “template” appearance.
- No excessive gradients, glassmorphism, floating blobs, or decorative clutter.

---

## 4. Image Strategy for the 16 Supplied Photographs

The project owner has approximately 16 photographs. Treat those images as a primary design asset, not an afterthought.

Before building final layouts, create:

```text
/docs/image-inventory.md
```

The inventory must include, for every supplied image:

- Original filename.
- Recommended new filename.
- Orientation: portrait, landscape, or square.
- Approximate dimensions.
- Visual subject.
- Suggested usage.
- Focal point.
- Recommended crop.
- Whether a dark or light text overlay is safe.
- Suggested alt text.
- Recommended responsive sizes.
- Whether the image needs compression, colour correction, background cleanup, or replacement.
- Rights/licensing confirmation status.

Create a deliberate allocation plan such as:

1. Hero portrait.
2. About/profile image.
3. Speaking-stage image.
4. Consulting/session image.
5. Workshop/facilitation image.
6. Leadership/coaching image.
7. Author/books image.
8. Awards or recognition image.
9. Media feature image.
10. Corporate engagement image.
11. Event gallery image.
12. Candid professional image.
13. Contact/CTA image.
14. Secondary banner image.
15. Blog/editorial image.
16. Fallback social-sharing image.

Do not use every image merely to fill space. Select the strongest image for each purpose.

Implement image standards:

- WebP and AVIF where supported.
- JPEG fallback when needed.
- Responsive `srcset` and `sizes`.
- WordPress image size registration.
- Lazy-load below-the-fold images.
- Do not lazy-load the LCP hero image.
- Explicit width and height attributes to reduce layout shift.
- Object-position controls for portrait crops.
- CSS overlays with accessible contrast.
- Meaningful alt text for informative images.
- Empty alt text for purely decorative images.
- Open Graph/social image support.
- Image compression guidance in the admin documentation.

Create custom image sizes such as:

```php
add_image_size( 'bm-hero', 1920, 1080, true );
add_image_size( 'bm-profile', 900, 1100, true );
add_image_size( 'bm-card-landscape', 800, 520, true );
add_image_size( 'bm-card-square', 700, 700, true );
add_image_size( 'bm-book-cover', 600, 900, false );
add_image_size( 'bm-gallery', 1200, 800, true );
```

Where practical, add focal-point or object-position controls through theme settings or clear CSS utility classes.

---

## 5. Required Repository Structure

Create a monorepo-like project structure:

```text
benson-mukandiwa-wordpress/
├── README.md
├── CHANGELOG.md
├── LICENSE
├── .editorconfig
├── .gitignore
├── phpcs.xml.dist
├── package.json
├── composer.json
├── docs/
│   ├── architecture.md
│   ├── design-system.md
│   ├── image-inventory.md
│   ├── content-map.md
│   ├── installation.md
│   ├── administrator-guide.md
│   ├── elementor-guide.md
│   ├── contact-form-7-guide.md
│   ├── booking-workflow.md
│   ├── performance.md
│   ├── accessibility.md
│   ├── security.md
│   ├── testing.md
│   └── marketplace-readiness.md
├── theme/
│   └── benson-mukandiwa/
├── child-theme/
│   └── benson-mukandiwa-child/
├── plugin/
│   └── bm-core/
├── demo-content/
├── screenshots/
└── tests/
```

Use a consistent PHP namespace or prefix. Recommended:

- Text domain: `benson-mukandiwa`
- Theme function prefix: `bm_theme_`
- Plugin function prefix: `bm_core_`
- PHP namespace: `BensonMukandiwa\Theme` and `BensonMukandiwa\Core`
- Elementor widget category slug: `benson-mukandiwa`

Do not use generic global function names.

---

## 6. Theme–Plugin Separation

The theme must control presentation. The companion plugin must control portable site functionality.

### Theme responsibilities

- Templates.
- Styles.
- Typography.
- Layout.
- Navigation.
- Header and footer.
- Blog presentation.
- Accessibility presentation.
- WooCommerce styling if WooCommerce is installed.
- Elementor styling and optional presentation widgets.
- Customizer or theme settings that are genuinely presentation-related.
- Image sizes.
- Template parts.
- Block styles.
- Responsive behaviour.

### Companion plugin responsibilities

- Custom post types.
- Custom taxonomies.
- Structured metadata fields.
- Shortcodes.
- Booking-related data handling that goes beyond Contact Form 7.
- Elementor widgets tied to custom content types.
- Organisation/logo records.
- Testimonial records.
- Book records.
- Speaking topics.
- Credentials and recognitions.
- Optional enquiry logging.
- Schema helpers for custom content.
- Demo content registration.
- Admin notices and dependency checks.

Site content must not disappear when the user changes theme.

---

## 7. Recommended Custom Post Types

Register the following in `bm-core` only where they add real editorial value.

### `bm_service`

Fields:

- Service title.
- Short summary.
- Full description.
- Audience type: individual, business, or both.
- Outcomes.
- Delivery formats.
- Duration.
- Industries.
- Featured image.
- Icon.
- CTA label.
- CTA target form/service.
- Display order.
- Featured status.

Suggested services:

- Customer Experience Consulting.
- Employee Experience Consulting.
- Leadership Advisory.
- Business Consulting.
- Executive Coaching.
- Corporate Speaking.
- Workshops and Facilitation.
- Culture and Organisational Transformation.
- Customer-Centric Strategy.
- Service Excellence Training.
- Experience Design and Journey Improvement.
- Entrepreneurship and Personal Development programmes.

### `bm_book`

Fields:

- Book title.
- Cover.
- Publication year.
- Short description.
- Full description.
- Key themes.
- Target audience.
- Learning outcomes.
- ISBN.
- Publisher.
- Amazon/purchase URL.
- Secondary purchase URL.
- Featured flag.
- Display order.

Preconfigure demo records for the books identified in the supplied content, but place facts in editable fields and flag any uncertain details for administrator verification.

### `bm_speaking_topic`

Fields:

- Topic title.
- Abstract.
- Audience.
- Key takeaways.
- Suggested duration.
- Delivery mode.
- Featured image.
- Related services.
- Booking CTA.

### `bm_testimonial`

Fields:

- Quote.
- Person name.
- Job title.
- Organisation.
- Photo.
- Source URL.
- Consent/approval status.
- Featured flag.

Never invent live testimonials. Demo testimonials must be clearly labelled as placeholders.

### `bm_organisation`

Fields:

- Organisation name.
- Logo.
- Website.
- Industry.
- Relationship type.
- Approval status.
- Display order.

Do not publish logos without confirmation that Benson has permission to display them.

### `bm_recognition`

Fields:

- Award or credential title.
- Issuing body.
- Year.
- Category.
- Badge or image.
- Verification URL.
- Description.
- Display order.

### Optional `bm_media`

Use for interviews, features, videos, podcasts, press coverage, and downloadable press resources.

---

## 8. Metadata Implementation

Do not require ACF Pro.

Choose one of these approaches:

1. Native WordPress meta boxes with secure save handlers.
2. A lightweight, bundled, GPL-compatible field framework approved for distribution.
3. Block editor/native editor patterns where practical.

Native meta boxes are preferred for maximum independence.

All metadata handling must include:

- Nonces.
- Capability checks.
- Autosave checks.
- Revision handling where possible.
- Sanitisation on input.
- Escaping on output.
- Proper field types.
- Translation readiness.

---

## 9. Elementor Free Requirements

The website must be editable using **Elementor Free**.

Do not rely on Elementor Pro features such as:

- Theme Builder.
- Pro Forms.
- Pro Posts widget.
- Pro Loop Builder.
- Pro Popup Builder.
- Dynamic Tags exclusive to Pro.
- Pro Nav Menu widget.
- Pro WooCommerce widgets.

Provide functionality through the theme and companion plugin instead.

### Required Elementor integration

Create a custom Elementor category and carefully selected widgets:

- Hero/Profile Banner.
- Section Heading.
- Authority Stats.
- Services Grid.
- Featured Service.
- Speaking Topics Grid.
- Books Grid.
- Featured Book.
- Credentials Grid.
- Recognition Timeline.
- Organisation Logo Grid or accessible carousel.
- Testimonials.
- Media Features.
- Image Gallery.
- CTA Banner.
- Contact Information.
- Contact Form 7 Embed.
- Booking Process.
- Industries Served.
- Outcomes/Benefits Grid.

Every custom widget must:

- Work in Elementor Free.
- Use Elementor controls correctly.
- Support responsive spacing and typography.
- Support safe colour controls.
- Escape output.
- Avoid inline script duplication.
- Avoid loading assets on pages where the widget is absent.
- Include useful defaults.
- Include editor placeholders.
- Support selected custom post types.
- Avoid excessive controls that confuse non-technical editors.

Do not recreate Elementor itself. Only build widgets where native Elementor Free cannot efficiently render the custom data.

### Elementor templates

Create importable `.json` templates for:

- Home.
- About.
- Services archive/overview.
- Single service landing page.
- Speaking.
- Consulting.
- Books.
- Single book.
- Credentials and recognition.
- Media.
- Contact.
- General booking page.
- Thank-you page.
- 404 layout.
- Optional landing page for campaigns.

Also provide native PHP fallbacks so that the theme remains usable without importing Elementor templates.

---

## 10. Page Architecture

### Home page

Build the following sections in a coherent conversion flow:

1. **Utility bar**
   - Professional email.
   - Phone/WhatsApp if supplied.
   - Social links.
   - Optional “Book Benson” link.

2. **Header**
   - Logo.
   - Accessible desktop navigation.
   - Mobile menu.
   - Primary CTA: “Book Benson”.
   - Sticky state that remains restrained.

3. **Hero**
   - Strong professional photograph.
   - Eyebrow: global leadership and experience authority.
   - Headline aligned with the approved positioning.
   - Short value proposition.
   - Primary CTA: Book Benson.
   - Secondary CTA: Explore Books or View Profile.
   - Optional credibility line.
   - No autoplay video by default.
   - Strong mobile crop.

4. **Authority/credibility strip**
   - Years of experience.
   - Global ranking or recognition.
   - Books/publications.
   - International roles or markets.
   - All figures must be editable and verified before launch.

5. **About preview**
   - Professional summary.
   - Portrait.
   - Link to full profile.

6. **Core services**
   - Clear business and individual pathways.
   - Cards with outcomes, not only service names.

7. **Business vs individual audience split**
   - “For Organisations”.
   - “For Individuals”.
   - Each pathway leads to relevant services and forms.

8. **Speaking feature**
   - Stage image.
   - Topics.
   - Event types.
   - Booking CTA.

9. **Consulting methodology**
   - Discover.
   - Diagnose.
   - Design.
   - Deliver.
   - Measure.
   - Keep methodology editable.

10. **Featured books**
    - Six featured covers.
    - View details.
    - Buy externally.
    - Accessible cards.

11. **Credentials and recognition**
    - Selected high-value credentials.
    - Link to full credentials page.
    - Avoid overwhelming the home page.

12. **Organisations worked with**
    - Logo grid or accessible carousel.
    - Pause controls if auto-rotation is used.
    - No unverified logos.

13. **Testimonials or endorsements**
    - Publish only approved content.
    - Placeholder data clearly marked in demo mode.

14. **Media/insights**
    - Latest articles, media, or videos.

15. **Final CTA**
    - “Bring Benson to Your Organisation”.
    - Buttons for speaking and consulting.

16. **Footer**
    - Navigation.
    - Services.
    - Contact.
    - Social links.
    - Newsletter placeholder only if configured.
    - Privacy and terms.
    - Copyright.

### About page

Include:

- Executive profile.
- Professional journey.
- Philosophy on Customer Experience and Employee Experience.
- Leadership and management approach.
- Global roles and influence.
- Credentials and affiliations.
- Awards and recognitions.
- Author profile.
- Professional photographs.
- Downloadable speaker bio or media kit placeholder.
- CTA to book or request consultation.

Avoid rendering the entire long biography as one wall of text. Use sections, timelines, highlighted quotations, and scannable summaries.

### Services page

Include:

- Introductory positioning.
- Filters or tabs for business and individual services.
- Service cards.
- Outcomes.
- Delivery formats.
- Industries served.
- Engagement process.
- FAQs.
- Relevant booking CTA.

### Speaking page

Include:

- Hero stage image.
- Speaker positioning.
- Keynote topics.
- Conference and corporate event formats.
- Audience outcomes.
- Speaking gallery.
- Credentials and recognition.
- Optional video embed.
- Downloadable speaker profile.
- Booking process.
- Speaking booking form.

### Consulting page

Include:

- Consulting positioning.
- Problems solved.
- Methodology.
- Services.
- Industries.
- Expected outcomes.
- Engagement models.
- Case-study placeholders.
- Consultation request form.

### Books page

Include:

- Featured book.
- Books grid.
- Filters by theme or year if needed.
- Author statement.
- External purchase links.
- Individual book detail pages.
- No false “Add to Cart” unless WooCommerce is configured.

### Credentials and recognition page

Include:

- High-level summary.
- Categorised credentials.
- Awards.
- Rankings.
- Fellowships.
- Professional memberships.
- Judging and advisory roles.
- Verification links.
- Timeline or grid.
- Strong readability despite a large volume of information.

### Organisations page or section

Include:

- Logos.
- Industries.
- Optional engagement categories.
- Legal/approval reminder in the admin.

### Media page

Include:

- Magazine features.
- Interviews.
- Podcasts.
- Videos.
- Articles.
- Press/download area.
- Social sharing.
- Structured metadata.

### Contact page

Include:

- Email.
- Phone.
- Address.
- Business hours.
- Map embed only when exact location is approved.
- General contact form.
- Links to speaking and consulting forms.
- Privacy notice.

### Booking hub

Create a dedicated “Book Benson” page with options:

- Book a keynote or speaking engagement.
- Request consulting.
- Request a workshop.
- Request coaching.
- Media/interview invitation.
- General partnership or collaboration.

The booking hub should help users choose the correct form before presenting too many fields.

---

## 11. Contact Form 7 Architecture

Use Contact Form 7 as the main form engine.

Do not build a competing form system.

Create documented forms for:

1. General Contact.
2. Speaking Booking.
3. Consultation Request.
4. Workshop/Training Request.
5. Individual Coaching Enquiry.
6. Media/Interview Request.
7. Book/Bulk Order Enquiry.
8. Optional callback request.

Create files in:

```text
/demo-content/contact-form-7/
```

Each form must include:

- Form markup.
- Mail template.
- Mail (2) auto-response template where appropriate.
- Suggested subject line.
- Suggested recipient routing.
- Required validation.
- Privacy consent.
- Anti-spam notes.
- Form-specific CSS classes.
- Success and failure message guidance.

### General contact fields

- Full name.
- Organisation.
- Email.
- Phone.
- Country.
- Service required.
- Message.
- Preferred contact method.
- Consent checkbox.

### Speaking booking fields

- Contact person.
- Organisation.
- Work email.
- Phone.
- Event name.
- Event type.
- Event website.
- Event date.
- Alternative date.
- Event location.
- In-person, virtual, or hybrid.
- Expected audience size.
- Audience profile.
- Requested speaking topic.
- Desired duration.
- Event goals.
- Budget range.
- Travel/accommodation notes.
- Decision deadline.
- Additional information.
- Consent checkbox.

Do not expose sensitive operational details unnecessarily.

### Consulting request fields

- Contact person.
- Organisation.
- Role/title.
- Work email.
- Phone.
- Country.
- Organisation size.
- Industry.
- Service of interest.
- Current challenge.
- Desired outcomes.
- Preferred start period.
- Engagement type.
- Budget range.
- Preferred meeting method.
- Attachment field only if securely configured and genuinely needed.
- Consent checkbox.

### Individual coaching fields

- Name.
- Email.
- Phone.
- Country/time zone.
- Coaching area.
- Preferred format.
- General goal.
- Preferred contact time.
- Consent checkbox.

### Contact Form 7 integration requirements

- Create a reusable shortcode-based Elementor widget for choosing and displaying a CF7 form.
- Style CF7 using theme classes without breaking third-party forms.
- Use proper focus states.
- Use visible labels, not placeholders as the only labels.
- Provide accessible error summaries where feasible.
- Ensure responsive fields.
- Support single-column forms on mobile.
- Provide optional two-column layout on larger screens.
- Avoid brittle selectors tied to generated numeric IDs.
- Add loading-state styling.
- Add success-message styling.
- Do not store sensitive submissions by default.
- Document Flamingo as an optional plugin for administrators who explicitly want database storage.
- Document SMTP configuration using a reputable SMTP plugin.
- Document reCAPTCHA or alternative spam protection.
- Include honeypot guidance.
- Include mail-deliverability test steps.
- Never hard-code Benson’s live email into public repository files; use a documented placeholder.

Create a booking routing model:

```text
Visitor submits CF7 form
→ CF7 validates
→ WordPress sends notification to configured business inbox
→ User receives acknowledgement
→ Internal team qualifies request
→ Team responds with discovery call or availability
→ Booking is confirmed outside the public form
```

Do not claim real-time calendar availability unless a calendar integration is actually implemented.

---

## 12. Optional Booking Enhancement

Design the codebase so a calendar integration can be added later, but do not make it mandatory.

Potential future integrations:

- Calendly.
- Google Calendar booking links.
- Microsoft Bookings.
- Amelia.
- Bookly.
- WooCommerce Bookings.

For version 1, “booking” means a structured request and qualification workflow through Contact Form 7.

Add a theme/plugin setting for external scheduling URLs. Display an optional “Schedule a Discovery Call” button only when an URL exists.

---

## 13. Navigation

Recommended primary navigation:

- Home.
- About.
- Services.
- Speaking.
- Consulting.
- Books.
- Media.
- Contact.

Persistent CTA:

- Book Benson.

Recommended mobile navigation requirements:

- Keyboard accessible.
- Focus trapped while open.
- Escape closes menu.
- Body scroll lock.
- Clear close button.
- No hover-only submenu access.
- Touch targets at least 44 × 44 CSS pixels.

---

## 14. Header and Footer System

Build header and footer settings without requiring Elementor Pro Theme Builder.

Support:

- Logo.
- Retina logo.
- Mobile logo.
- Primary menu.
- Optional top bar.
- CTA label and URL.
- Sticky header.
- Transparent-over-hero mode.
- Social profiles.
- Contact information.
- Footer columns.
- Copyright.
- Privacy and terms links.
- Optional back-to-top button.

Use the Customizer, Settings API, or a restrained theme options page. Avoid a bloated proprietary framework unless necessary.

---

## 15. Theme Templates

At minimum, implement:

```text
style.css
functions.php
index.php
front-page.php
home.php
page.php
single.php
archive.php
search.php
404.php
comments.php
header.php
footer.php
sidebar.php
singular.php
template-parts/
templates/
woocommerce/  (only if compatibility is implemented)
```

Add CPT templates as needed:

```text
single-bm_service.php
archive-bm_service.php
single-bm_book.php
archive-bm_book.php
single-bm_speaking_topic.php
```

Use template parts to avoid repetition.

---

## 16. Design Components

Create reusable CSS/component classes for:

- Container.
- Narrow content container.
- Section spacing.
- Eyebrows.
- Headings.
- Buttons.
- Icon cards.
- Image cards.
- Service cards.
- Book cards.
- Testimonial cards.
- Stats.
- Timelines.
- Logo grids.
- Breadcrumbs.
- Pagination.
- Notices.
- Forms.
- Modal or mobile drawer.
- Accessible tabs.
- Accordion/FAQ.
- Gallery.
- CTA panels.
- Split-content sections.
- Quote blocks.
- Author/profile blocks.
- Social-share controls.

Follow a consistent spacing scale and border-radius system.

Example spacing scale:

```css
--space-1: 0.25rem;
--space-2: 0.5rem;
--space-3: 0.75rem;
--space-4: 1rem;
--space-6: 1.5rem;
--space-8: 2rem;
--space-12: 3rem;
--space-16: 4rem;
--space-24: 6rem;
```

---

## 17. Responsive Behaviour

Test at minimum:

- 320px.
- 360px.
- 390px.
- 414px.
- 768px.
- 1024px.
- 1280px.
- 1440px.
- 1920px.

Requirements:

- No horizontal scrolling.
- Hero remains readable at small widths.
- Buttons wrap cleanly.
- Forms become one column.
- Book covers remain proportional.
- Logo grids remain legible.
- Long credentials wrap correctly.
- Navigation remains usable.
- Typography uses `clamp()` where appropriate.
- No section depends on hover.
- Elementor editor output does not introduce overflow.
- Tables transform or scroll responsibly.

---

## 18. Accessibility

Target WCAG 2.2 AA.

Implement:

- Semantic landmarks.
- Skip link.
- Correct heading hierarchy.
- Keyboard navigation.
- Strong focus styles.
- Sufficient colour contrast.
- Accessible mobile menu.
- Accessible tabs and accordions.
- Accessible carousels with pause controls.
- Form labels.
- Error identification.
- Status announcements.
- Reduced-motion support.
- Descriptive links.
- Alt-text guidance.
- No autoplay audio.
- No flashing content.
- Touch targets.
- Screen-reader text utilities.
- Accessible pagination and breadcrumbs.

Create `/docs/accessibility.md` with both implementation details and editor responsibilities.

---

## 19. Performance

Target a fast, lightweight implementation.

Requirements:

- No jQuery dependency unless WordPress or an integration genuinely requires it.
- Vanilla JavaScript for theme interactions.
- Conditional asset loading.
- Minified production assets.
- Separate development source files.
- Avoid massive utility frameworks unless properly purged.
- Avoid sliders where a grid is better.
- Preload only essential assets.
- Optimize the hero image.
- Defer noncritical scripts.
- Use system or efficiently hosted fonts.
- Avoid icon font libraries where inline SVGs are better.
- Cache-friendly static assets.
- Clean database queries.
- Use transients sparingly and invalidate them correctly.
- Avoid unbounded queries.
- Use pagination.
- Add performance testing instructions using Lighthouse and WebPageTest.

Target guidelines on a properly configured server:

- LCP under 2.5 seconds.
- CLS under 0.1.
- INP under 200 milliseconds.
- Lighthouse Performance target of 90 or better for key pages, recognising that hosting and third-party scripts affect results.

---

## 20. SEO and Structured Data

Implement:

- Valid semantic HTML.
- Title-tag support.
- Custom logo support.
- Clean heading structure.
- Breadcrumb support.
- Canonical compatibility with major SEO plugins.
- Open Graph fallback image.
- Social profile settings.
- XML sitemap compatibility.
- Schema that does not conflict with SEO plugins.

Potential schema:

- Person.
- Organization or ProfessionalService where appropriate.
- Book.
- Article.
- BreadcrumbList.
- Event only for actual events.
- FAQPage only when visible FAQs meet search-engine guidelines.

Do not fabricate ratings, reviews, prices, availability, or event data.

Add filters so SEO plugins can override theme-generated metadata.

---

## 21. Security and WordPress Coding Standards

Follow:

- WordPress Coding Standards.
- PHP_CodeSniffer.
- Secure escaping.
- Secure sanitisation.
- Nonces.
- Capability checks.
- Prepared SQL statements.
- No direct file access.
- No arbitrary file execution.
- No unsafe AJAX endpoints.
- No secrets in the repository.
- No hidden admin accounts.
- No remote code loading.
- No obfuscated code.
- No tracking without consent.
- No direct database writes when WordPress APIs exist.
- Safe redirects.
- Safe URLs.
- Dependency checks.
- Translation escaping.

Use:

- `esc_html()`
- `esc_attr()`
- `esc_url()`
- `wp_kses_post()`
- `sanitize_text_field()`
- `sanitize_email()`
- `absint()`
- `wp_verify_nonce()`
- `current_user_can()`

as appropriate rather than mechanically.

---

## 22. Internationalisation

Make theme and plugin translation-ready.

Requirements:

- Correct text domains.
- `.pot` generation instructions.
- No concatenated translatable strings when placeholders are appropriate.
- Translator comments.
- RTL-aware CSS where practical.
- Date and number localisation.
- No hard-coded English content in templates where WordPress content or settings should be used.

---

## 23. Content Model and Demo Content

Create demo content based on the supplied requirement specification and professional profile, but distinguish among:

- Verified facts.
- Content requiring approval.
- Placeholder marketing copy.
- Placeholder testimonials.
- Placeholder organisation logos.
- Placeholder contact details.

Create:

```text
/docs/content-map.md
```

For each page, document:

- Section name.
- Purpose.
- Source content.
- Required image.
- CTA.
- Editable location.
- Verification status.
- SEO intent.
- Mobile considerations.

The professional profile includes substantial material relating to leadership, management, Customer Experience, Employee Experience, books, global recognition, credentials, judging roles, and professional affiliations. Convert this into digestible web content rather than pasting the source document verbatim.

Create concise content layers:

- 20-word summary.
- 50-word summary.
- 100-word summary.
- 250-word biography.
- Long executive profile.
- Speaker introduction.
- Media biography.
- Author biography.

Flag every award, ranking, institution, title, year, organisation, and book link for final factual verification before production launch.

---

## 24. Books and External Commerce

Version 1 should support external book purchase links.

Requirements:

- Each book has one or more external purchase buttons.
- External links open safely.
- Use `rel="noopener noreferrer sponsored"` where appropriate.
- Do not imply stock availability.
- Do not scrape Amazon.
- Do not display prices unless manually entered and kept current.
- Track clicks only when analytics consent and configuration permit it.

Optional WooCommerce compatibility may be added, but the theme must not require WooCommerce for the books page.

---

## 25. Blog and Insights

Create a professional blog system for:

- Customer Experience.
- Employee Experience.
- Leadership.
- Service Excellence.
- Culture.
- Entrepreneurship.
- Book insights.
- Speaking and media.

Features:

- Featured image.
- Reading time.
- Author box.
- Categories.
- Tags.
- Related posts.
- Social sharing without intrusive scripts.
- Accessible comments if enabled.
- Search.
- Archive pagination.
- Clean article typography.

---

## 26. Admin Experience

Create an uncluttered administrator experience.

Requirements:

- Dependency notice for Elementor and Contact Form 7.
- No forced plugin activation that breaks the site.
- Recommended-plugin screen.
- Setup checklist.
- Theme welcome page.
- Links to documentation.
- Demo import instructions.
- Clear labels.
- Help text on custom fields.
- “Verification required” flags for claims and logos.
- No advertising.
- No upsell nags.
- No removal of core WordPress features without justification.

Create a setup wizard only if it remains lightweight and optional.

---

## 27. Demo Import

Provide:

- WordPress XML.
- Widget settings if used.
- Customizer/theme settings.
- Elementor JSON templates.
- Contact Form 7 configuration files.
- Menu assignments.
- Homepage assignment instructions.
- Placeholder image package or clearly licensed demo assets.
- Content verification notice.

Do not redistribute the user’s private photographs in a public marketplace demo package without explicit permission.

If the 16 images are client-specific, separate them from the commercial theme demo.

---

## 28. Child Theme

Create a valid child theme including:

- `style.css`.
- `functions.php`.
- Screenshot placeholder.
- Documentation.
- Safe enqueue logic.
- Example override instructions.
- No duplication of the parent theme’s full stylesheet.

---

## 29. Testing

Create automated and manual tests.

### PHP testing

- PHP syntax checks.
- WordPress Coding Standards.
- PHPUnit where useful.
- CPT registration.
- Meta sanitisation.
- Shortcodes.
- REST exposure decisions.
- Capability checks.

### JavaScript testing

- Linting.
- Menu interactions.
- Accordion.
- Tabs.
- Carousel controls.
- Reduced motion.
- Elementor editor compatibility.

### Browser testing

- Current Chrome.
- Current Edge.
- Current Firefox.
- Current Safari.
- Recent Android Chrome.
- Recent iOS Safari.

### WordPress environment matrix

Test with:

- Current stable WordPress.
- One previous major WordPress version where feasible.
- Supported PHP versions appropriate for release.
- Elementor Free.
- Contact Form 7.
- WooCommerce optional.
- Common SEO plugin.
- Common caching plugin.
- SMTP plugin.
- No Elementor.
- No CF7.

The theme must fail gracefully when optional plugins are inactive.

### Form testing

- Required fields.
- Invalid email.
- Long text.
- Spam protection.
- Notification routing.
- Auto-response.
- Mobile layout.
- Keyboard flow.
- Screen reader announcement.
- SMTP delivery.
- Duplicate submission prevention behaviour.

---

## 30. Documentation

Produce:

### README

Include:

- Project overview.
- Requirements.
- Installation.
- Development.
- Build commands.
- Theme activation.
- Plugin activation.
- Elementor setup.
- CF7 setup.
- Demo import.
- Testing.
- Release packaging.

### Administrator guide

Explain:

- Editing pages with Elementor Free.
- Replacing hero and section photographs.
- Maintaining image crops.
- Adding services.
- Adding books.
- Adding speaking topics.
- Adding credentials.
- Adding organisations.
- Managing external purchase links.
- Managing forms.
- Updating contact details.
- Editing menus.
- Editing header/footer.
- Creating blog posts.
- Running backups.
- Updating WordPress safely.

### Developer guide

Explain:

- Hooks.
- Filters.
- Template hierarchy.
- CSS architecture.
- Asset pipeline.
- Custom post types.
- Elementor widgets.
- CF7 integration hooks.
- Child theme customisation.
- Release process.

---

## 31. Implementation Phases

Do not attempt to generate the entire project blindly in one response. Work phase by phase.

### Phase 0 — Discovery and audit

1. Inspect all attached project documents.
2. Inspect all supplied images.
3. Build content inventory.
4. Build image inventory.
5. Identify unknown or contradictory facts.
6. Create assumptions log.
7. Create approval checklist.
8. Confirm technical constraints.

Output:

```text
/docs/discovery-report.md
/docs/image-inventory.md
/docs/content-map.md
/docs/assumptions.md
```

### Phase 1 — Architecture

1. Create repository structure.
2. Define theme/plugin separation.
3. Define data model.
4. Define hooks and filters.
5. Define asset strategy.
6. Define dependency strategy.
7. Define coding standards.
8. Define test plan.

Do not build visual pages until architecture documents exist.

### Phase 2 — Design system

1. Tokens.
2. Typography.
3. Buttons.
4. Forms.
5. Cards.
6. Grids.
7. Navigation.
8. Header/footer.
9. Responsive rules.
10. Accessibility patterns.

Create a static component preview or WordPress style guide page.

### Phase 3 — Theme foundation

Build:

- Theme setup.
- Enqueues.
- Navigation.
- Header.
- Footer.
- Templates.
- Customizer/settings.
- Accessibility foundation.
- Blog.
- Search.
- 404.

### Phase 4 — Companion plugin

Build:

- CPTs.
- Taxonomies.
- Meta boxes.
- Admin columns.
- Shortcodes.
- Elementor category.
- Elementor widgets.
- Dependency checks.
- Schema helpers.

### Phase 5 — Forms and booking flow

Build and document all CF7 forms.

Test mail routing and accessibility.

### Phase 6 — Page templates

Build the home page first, then:

- About.
- Services.
- Speaking.
- Consulting.
- Books.
- Credentials.
- Media.
- Contact.
- Booking hub.
- Thank-you page.

### Phase 7 — Image integration

1. Rename.
2. Compress.
3. Generate responsive derivatives.
4. Assign images.
5. Verify focal points.
6. Add alt text.
7. Test mobile crops.
8. Measure LCP and CLS.

### Phase 8 — Demo content and import

Build importable content and Elementor templates.

### Phase 9 — QA

Run:

- Coding standards.
- Security review.
- Accessibility review.
- Performance review.
- Responsive review.
- Plugin conflict review.
- Form delivery review.
- Content verification review.

### Phase 10 — Release packaging

Produce clean install ZIP files for:

- Parent theme.
- Child theme.
- Companion plugin.
- Documentation.
- Demo content.

Ensure the installable theme ZIP contains `style.css` at the correct theme root.

---

## 32. Codex Working Rules

At the start of every phase:

1. Read existing documentation.
2. Inspect current files.
3. State the exact files to be created or modified.
4. Make the smallest coherent change.
5. Run relevant checks.
6. Report results.
7. Update documentation and changelog.
8. Stop at a logical review point.

Never:

- Delete existing working code without explaining why.
- Rewrite the whole codebase for a small change.
- Introduce paid-plugin dependence.
- Hard-code page IDs.
- Hard-code Elementor template IDs.
- Hard-code production URLs.
- Store credentials in Git.
- Invent client facts.
- Invent testimonials.
- Invent organisation relationships.
- Copy third-party theme source code.
- Bundle unlicensed fonts, icons, photos, scripts, or plugins.
- Use deprecated WordPress APIs.
- suppress PHP errors instead of fixing causes.
- output raw unescaped metadata.
- assume the 16 images are licensed for public resale.

When uncertain:

- Add the issue to `/docs/assumptions.md`.
- Use a clearly labelled placeholder.
- Keep the feature configurable.
- Ask for approval before encoding a potentially false public claim.

---

## 33. Coding Conventions

Use:

- PHP 8-compatible syntax within the chosen minimum support policy.
- WordPress Coding Standards.
- Composer for development tooling.
- npm scripts for CSS/JS linting and production builds.
- BEM-like or component-scoped CSS naming.
- CSS custom properties.
- Vanilla JavaScript modules or a simple bundled structure.
- SVG icons.
- `wp_enqueue_script()` and `wp_enqueue_style()`.
- File versioning based on theme/plugin version or file modification time in development.
- Hooks and filters for extensibility.

Example scripts:

```json
{
  "scripts": {
    "lint:css": "stylelint \"theme/benson-mukandiwa/assets/src/css/**/*.css\"",
    "lint:js": "eslint \"theme/benson-mukandiwa/assets/src/js/**/*.js\"",
    "build": "npm run build:css && npm run build:js",
    "test": "npm run lint:css && npm run lint:js"
  }
}
```

---

## 34. Definition of Done

The project is complete only when:

- The theme installs and activates without fatal errors.
- The companion plugin installs and activates without fatal errors.
- The child theme works.
- The website works with Elementor Free.
- The website works with Contact Form 7.
- Forms are documented and tested.
- The main content remains available if the theme changes.
- The site remains usable if Elementor is deactivated.
- The site remains usable if Contact Form 7 is deactivated.
- All major pages have responsive layouts.
- The 16 images have an allocation and optimisation plan.
- The hero image is optimised.
- Accessibility tests have been performed.
- Performance tests have been performed.
- Security review has been performed.
- All public claims are verified or clearly flagged.
- No unlicensed third-party assets are included.
- Demo content imports successfully.
- Documentation is sufficient for another administrator or developer.
- Installable ZIP packages are produced.
- Changelog and version numbers are correct.

---

## 35. First Codex Task

Begin with Phase 0 only.

Perform the following:

1. Inspect the repository.
2. Inspect the supplied website requirement specification.
3. Inspect the professional profile.
4. Locate the folder containing the approximately 16 photographs.
5. Do not write the production theme yet.
6. Create:
   - `/docs/discovery-report.md`
   - `/docs/content-map.md`
   - `/docs/image-inventory.md`
   - `/docs/assumptions.md`
   - `/docs/approval-checklist.md`
7. Summarise:
   - Confirmed objectives.
   - Confirmed audiences.
   - Confirmed pages.
   - Proposed services.
   - Proposed booking pathways.
   - Proposed content types.
   - Image allocation.
   - Missing information.
   - Claims requiring verification.
   - Legal/licensing questions.
8. Recommend the exact Phase 1 architecture.
9. Stop and wait for review before building the theme.

Use clear tables in the discovery documents. Do not make unverified claims appear final.
