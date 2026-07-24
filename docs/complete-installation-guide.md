# Complete Installation Guide

This guide takes you from an empty online WordPress staging site to a working Benson Mukandiwa test website. No coding is required.

## Fast path for release 1.0.6

Release 1.0.6 can reset and install the production-ready demo automatically:

1. Install and activate the parent theme (and optional child theme).
2. Install and activate BM Core 1.0.6.
3. Install and activate Contact Form 7 and Elementor.
4. Go to **Tools > BM Demo Setup**.
5. On an existing test site, select **Reset imported BM demo** and confirm. This removes importer-owned demo records only.
6. Select **Install complete demo website**.

This creates the pages, approved services and speaking topics, menus, site assignments, 13 approved non-watermarked Benson images, seven Contact Form 7 forms, and 13 Elementor saved templates in one complete run. It also connects the imported forms to the native Contact, Speaking, Consulting, Media, Books, and Book Benson page templates.

If Contact Form 7 or Elementor was not active during installation, activate it and run **Tools > BM Demo Setup** again. The installer is repeatable and skips already imported forms, media, and templates.

Presentation settings are available under **Appearance > Theme Options**. Use that screen for the utility bar, header CTA, sticky header, back-to-top control, home hero text, and brand colours. Use **Appearance > Customize > Site Identity** for the logo.

The detailed manual sections below remain useful for checking, editing, or repairing individual imported items.

## 1. Before you begin

You need:

- An online WordPress staging website running WordPress 6.7+ and PHP 8.1+.
- A WordPress administrator account.
- HTTPS enabled.
- Access to an email/SMTP service for testing forms.
- The three ZIP files from the release folder.

On the staging site, go to **Settings > Reading**, tick **Discourage search engines from indexing this site**, and save. Keep this enabled until the site is approved for launch.

## 2. Understand the release files

| ZIP file | What it contains | What to do with it |
|---|---|---|
| `benson-mukandiwa-1.0.6.zip` | Required parent theme | Upload under **Appearance > Themes** |
| `benson-mukandiwa-child-1.0.6.zip` | Optional safe customisation theme | Upload under **Appearance > Themes**, after the parent |
| `bm-core-1.0.6.zip` | Required content, approved media, forms and reset/demo importer | Upload under **Plugins** |
| `INSTALLATION.md` | This guide | Read locally; do not upload to WordPress |
| `checksums.json` | SHA-256 integrity values | Optional verification for downloaded ZIP files |

## 3. Install and activate the theme

1. Sign in to WordPress.
2. Go to **Appearance > Themes > Add New Theme > Upload Theme**.
3. Choose `benson-mukandiwa-1.0.6.zip`.
4. Select **Install Now**.
5. When installation finishes, select **Activate**.

Optional child theme:

1. Repeat the upload process with `benson-mukandiwa-child-1.0.6.zip`.
2. Activate **Benson Mukandiwa Child**.
3. The parent must remain installed. Do not delete it.

Use the child theme if developers will make site-specific code or CSS changes. For ordinary E2E testing, activating either the parent or child is acceptable.

## 4. Install and activate BM Core

1. Go to **Plugins > Add New Plugin > Upload Plugin**.
2. Choose `bm-core-1.0.6.zip`.
3. Select **Install Now**, then **Activate Plugin**.
4. Go to **Settings > Permalinks**.
5. Select **Post name** and save.

BM Core supplies services, books, speaking topics, testimonials, organisations, recognitions, media records, verification fields, Elementor widgets, and the safe demo importer.

## 5. Create the website structure

1. Go to **Tools > BM Demo Setup**.
2. Read the warning, then select **Import demo structure**.
3. Wait for the success message.
4. Go to **Settings > Reading** and confirm:
   - Homepage displays: **A static page**.
   - Homepage: **Home**.
   - Posts page: **Insights**.
5. Go to **Appearance > Menus** and confirm the Primary, Footer, and Legal menus exist.

The importer is safe to run again. It will not duplicate matching demo records or overwrite existing records. Services, speaking topics, testimonial placeholders, and organisation placeholders remain drafts until reviewed.

## 6. Install the recommended public plugins

Go to **Plugins > Add New Plugin**, search for and install:

1. **Contact Form 7** — required for the prepared enquiry forms.
2. **Elementor Website Builder** — optional for native templates, but required for the complete installer to create and edit the supplied Elementor layouts.

Activate each plugin after installation. Use the versions from the official WordPress plugin directory.

The website still has native page templates when Elementor is not installed.

## 7. Install the bundled demo content

The forms, Elementor templates and 13 approved images are bundled inside BM Core. For the normal installation, activate Contact Form 7 and Elementor, then run **Tools > BM Demo Setup > Install complete demo website**. Confirm that the media counter shows **13 of 13**.

The important folders are:

- `demo-content/contact-form-7/` — seven form configuration files.
- `demo-content/elementor/` — page-template JSON files.
- `docs/` — setup, administration, approval, and testing guides.

The installer creates missing items and refreshes its own Elementor saved templates without duplicating them. The folders listed above describe the developer source repository; they are already bundled in BM Core.

## 8. Import an Elementor page layout

This manual fallback is optional. The complete installer already creates the saved templates, and the native theme pages work without Elementor.

1. In WordPress, go to **Templates > Saved Templates**.
2. Select **Import Templates**.
3. On your computer, open the extracted `demo-content/elementor/` folder.
4. Import the required JSON file, such as `home.json` or `speaking.json`.
5. Edit the matching WordPress page with Elementor.
6. Select the folder icon in the Elementor canvas, open **My Templates**, and insert the imported template.
7. Review the page before selecting **Update**.

Available layouts include Home, About, Services, Speaking, Consulting, Books, Credentials, Media, Contact, Book Benson, Thank You, Campaign, and 404.

Do not import all layouts automatically unless you intend to use them. Do not add Elementor Pro-only widgets.

## 9. Activate and use the seven Contact Form 7 forms

The complete installer creates and connects all seven forms automatically. Go to **Contact > Contact Forms** and confirm they are present. Check every form's recipient, sender domain, privacy wording and acknowledgement message before launch. Use the manual steps below only as a fallback.

For each `.txt` file in `demo-content/contact-form-7/`:

1. Go to **Contact > Add New**.
2. Enter the form title shown below.
3. Open the matching text file on your computer.
4. Copy the content under `FORM` into the Contact Form 7 **Form** tab.
5. Copy the settings under `MAIL` into the **Mail** tab.
6. Enable **Mail (2)**, then copy the visitor acknowledgement settings from `MAIL (2)`.
7. Copy any custom text from `MESSAGES` into the **Messages** tab.
8. Save the form.
9. Resolve every Contact Form 7 configuration warning before using it.

Create these forms:

| File | Form title | Recommended page |
|---|---|---|
| `01-general-contact.txt` | General Contact | Contact |
| `02-speaking-booking.txt` | Speaking Booking | Speaking / Book Benson |
| `03-consultation-request.txt` | Consultation Request | Consulting / Book Benson |
| `04-workshop-training-request.txt` | Workshop or Training Request | Services / Book Benson |
| `05-coaching-enquiry.txt` | Individual Coaching Enquiry | Book Benson |
| `06-media-interview-request.txt` | Media or Interview Request | Media / Book Benson |
| `07-book-bulk-order-enquiry.txt` | Book or Bulk Order Enquiry | Books / Book Benson |

### Set up form email correctly

Before testing:

1. Go to **Settings > General** and confirm the Administration Email Address.
2. In each form's **Mail** tab, either keep `[_site_admin_email]` or enter the approved private recipient.
3. Keep the `From` address on the website's own domain, for example `wordpress@yourdomain.com`.
4. Put the visitor's email in `Reply-To`, not `From`.
5. Configure authenticated SMTP or your host's transactional email service.
6. Do not place SMTP passwords in page content, theme files, or this package.

### Place a form on a page

After saving a form, Contact Form 7 displays a shortcode similar to:

```text
[contact-form-7 id="123" title="General Contact"]
```

Use either method:

- Gutenberg/native editor: paste the shortcode into a **Shortcode** block.
- Elementor: use the BM Contact Form widget or Elementor's **Shortcode** widget and paste the shortcode.

Update the page and submit a test form in a private/incognito browser window. Confirm both the internal notification and the visitor's Mail (2) acknowledgement arrive.

Forms create requests only. They do not confirm a booking, reserve a date, take payment, or promise availability.

## 10. Approve and manage media

The client has approved the supplied Benson photographs for website publication, and the complete installer imports the 13 prepared non-watermarked images. Any future image must still pass the approval process below before publication.

Use this approval process for every image you want to publish:

1. **Identify it:** confirm who and what appears in the image, the event, and the date if known.
2. **Confirm ownership:** record the photographer or copyright owner.
3. **Confirm permission:** verify website-use rights, participant consent, and any event/logo/trademark permission.
4. **Check restrictions:** do not approve watermarked files, misleading contexts, or assets without clear rights.
5. **Approve the wording:** review the proposed alt text and caption for factual accuracy.
6. **Record approval:** note Approver, Date, Source/evidence, and status as Approved, Rejected, or Hold.
7. **Upload only when approved:** select the largest suitable non-upscaled JPEG or WebP from `client-assets/images/optimized/` and upload it under **Media > Add New Media File**.
8. Enter approved alt text and a factual caption, then assign it as the page or record's featured image.
9. Check the crop on mobile, tablet, and desktop.

Special restrictions:

- Do not publish the watermarked evening-emcee image without a suitable licence or replacement.
- Do not imply that Benson authored the book visible in the Gulf CX Awards photograph.
- Do not publish recognition graphics until the issuer, year, wording, source URL, and display permission are confirmed.
- Do not publish recognisable attendees or branded event material without the required permission.
- Original files remain untouched; two enhanced portraits are derived assets and still require client approval.

Suggested approval record:

| Filename | Intended use | Rights confirmed | People/event consent | Alt text approved | Approver/date | Decision |
|---|---|---|---|---|---|---|
|  |  | Yes/No | Yes/No/Not applicable | Yes/No |  | Approved/Hold/Rejected |

## 11. Approve written content before publishing

Go to the relevant WordPress record and find **BM Content Details and Verification**.

Use these states:

- **Placeholder:** structural example only; never present it as a real endorsement, relationship, credential, or claim.
- **Approval required:** proposed content waiting for Benson or an authorised reviewer.
- **Verified:** supported by retained evidence and approved for use.

Before publishing any record:

1. Check the title, summary, full copy, audience, outcomes, dates, organisation, and CTA.
2. Add the verification source URL when available.
3. Keep an internal source note describing the evidence and approval.
4. Confirm image rights separately.
5. Change the verification status only after approval.
6. Preview, then publish deliberately.

Never invent testimonials, organisations, awards, book details, statistics, rankings, purchase links, or contact information.

## 12. Complete the basic site settings

Before E2E testing, review:

- **Settings > General:** site title, tagline, timezone, administration email.
- **Appearance > Customize:** logo, colours, header, contact details, CTA, and social links where available.
- **Appearance > Menus:** Primary, Footer, and Legal menu assignments.
- **Settings > Reading:** Home and Insights assignments; staging indexing disabled.
- **Settings > Permalinks:** Post name.
- BM Core settings: approved public identity and contact information.
- Privacy Notice and Terms pages: review the supplied operational wording with the client and appropriate legal adviser for the launch jurisdictions.

## 13. Run the end-to-end test

At minimum, test:

1. Home > Speaking > Speaking Booking form.
2. Home > Consulting > Consultation Request form.
3. Services archive > service detail > CTA.
4. Books archive > book detail and approved external link.
5. Contact, Media, About, Credentials, Organisations, Privacy, Terms, Insights, search, and 404.
6. All seven forms with valid and invalid entries.
7. Keyboard navigation, visible focus, menu operation, labels, error messages, and 200% zoom.
8. Layouts at 320, 375, 768, 1024, 1440, and 1920 CSS pixels.
9. Current Chrome, Firefox, Edge, and Safari where available.
10. Lighthouse mobile and desktop on Home, Speaking, Consulting, and one detail page.

Use `docs/e2e-online-test-checklist.md` to record results and defects.

## 14. Ready-for-launch checklist

Do not remove the staging no-index setting or move to production until:

- Every public claim and biography has approval.
- Every published image has documented rights and contextual approval.
- All placeholders are removed or remain unpublished.
- All seven forms deliver correctly through SMTP.
- Privacy, consent, retention, and legal wording are approved.
- Mobile, accessibility, security, and performance tests pass.
- Backups and rollback procedures are confirmed.
- An authorised person gives final production approval.

For the full approval record, use `docs/approval-checklist.md`.
