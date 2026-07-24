# Contact Form 7 Administrator Guide

## Purpose and boundary

Contact Form 7 is the sole public form engine in version 1. A submission creates a structured request for human review. It does not reserve a date, confirm availability, create a contract, quote a final fee, promise stock, or accept payment.

The copy-ready form pack is in `/demo-content/contact-form-7`. It contains seven forms plus a JSON manifest for auditing.

## Installation sequence

1. Install and activate the current supported Contact Form 7 release.
2. Confirm the WordPress Administration Email is correct, or configure a protected recipient inside each form’s Mail tab.
3. Create the seven forms using the exact titles in `forms-manifest.json`.
4. Copy the `FORM`, `MAIL`, `MAIL (2)`, and `MESSAGES` sections from each corresponding text file.
5. Enable Mail (2) for the visitor acknowledgement.
6. Save and resolve every Contact Form 7 configuration warning before embedding the form.
7. Add each form ID to the relevant BM Contact Form Elementor widget or paste its Contact Form 7 shortcode into a page.
8. Submit test requests from a non-administrator browser session.

## Mail configuration

The public repository uses `[_site_admin_email]` rather than Benson’s live inbox. Production may route forms to separate protected addresses or aliases.

Use the website domain in the `From` address. Do not put the visitor’s email in `From`, because this commonly breaks SPF/DMARC alignment. Put the visitor in `Reply-To`:

```text
From: [_site_title] <wordpress@[_site_domain]>
Reply-To: [contact-name] <[contact-email]>
```

Configure authenticated SMTP or the host’s transactional mail service. Keep credentials outside the repository. Set SPF and DKIM for the sending domain and evaluate DMARC reports.

## Accessibility rules

- Preserve visible `<label>` elements and matching field IDs.
- Do not replace visible labels with placeholders.
- Retain textual `required` indicators.
- Keep related short fields in `.bm-form-grid`; CSS collapses them to one column on narrow screens.
- Place error text adjacent to the field and keep Contact Form 7 response output enabled.
- Do not auto-focus the first field on page load.
- Do not reset the page position before assistive technology can announce the response.
- Test at 400% browser zoom and 320 CSS pixels.

## Privacy and retention

The form acceptance text links to `/privacy-policy/`; update this only if the approved privacy-page slug differs. The privacy notice must identify the data controller, purpose and lawful basis, recipients, cross-border processing where relevant, retention period, rights, complaint route, and contact method.

Version 1 does not add a custom enquiry database. Contact Form 7 ordinarily sends email and does not persist submissions by itself. If Flamingo or another storage plugin is later enabled, perform a privacy review, document retention/deletion, restrict access, and update the notice.

Do not request special-category data, identity documents, health information, payment-card data, passwords, or confidential client records through these forms.

## Spam and abuse controls

Start with Contact Form 7’s supported spam integrations and server-side rate limiting. Configure Akismet or reCAPTCHA only after privacy and consent implications are approved. Prefer low-friction controls and monitor false positives.

- Keep WordPress, Contact Form 7, and integrations updated.
- Use a web application firewall or host rate limiting for sustained abuse.
- Do not expose form recipient addresses publicly.
- Reject executable attachments; version 1 forms accept no uploads.
- Review suspicious links and unusually long repeated submissions.
- Add a honeypot extension only after compatibility and licensing review.

## Deliverability checklist

- [ ] Sending domain has SPF.
- [ ] Transactional mail is DKIM-signed.
- [ ] DMARC policy and reporting are configured.
- [ ] `From` uses the website domain.
- [ ] `Reply-To` uses the visitor’s validated email.
- [ ] Internal notification arrives in Inbox, not Spam.
- [ ] Mail (2) acknowledgement arrives at Gmail, Outlook, and a business-domain test inbox.
- [ ] SMTP logs show accepted delivery without exposing message content unnecessarily.
- [ ] Bounce and failure handling has an operational owner.

## Form-by-form QA

For each form test: blank submission; each missing required field; invalid email; malformed telephone; dates in the past; numeric limits; long text at and above limits; HTML/script input; keyboard-only completion; screen-reader label and error announcement; duplicate submission behavior; spam handling; internal routing; Reply-To; acknowledgement content; narrow mobile layout; and no-JavaScript degradation where feasible.

After any field rename, search the Form, Mail, and Mail (2) tabs for the old mail tag. Contact Form 7 warnings about unavailable mail tags are release blockers.

