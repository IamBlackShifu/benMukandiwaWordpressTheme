# Phase 0 Discovery Report

**Project:** Benson Mukandiwa premium WordPress theme and companion plugin  
**Status:** Discovery only — no production theme or plugin has been created  
**Prepared:** 20 July 2026  
**Verification convention:** `Confirmed` means confirmed by the supplied master brief or directly visible in a supplied file. It does not mean a public biographical claim has been independently verified.

## Executive summary

The requested product is a premium, conversion-focused WordPress presence positioning Benson Mukandiwa around Customer Experience, leadership, consulting, speaking, facilitation, coaching, authorship, and thought leadership. It must remain manageable with Elementor Free and native WordPress, use Contact Form 7 for enquiries, separate portable content into a companion plugin, and degrade gracefully when optional plugins are absent.

The repository initially contained one master brief and 19 JPEGs. A requirements specification and a May 2025 Brilliance Magazine profile were subsequently supplied and reviewed before Phase 1. These provide a working headline, initial offers, biography, credentials, roles, recognitions, and book titles. They remain source material rather than automatic launch approval: public claims and final copy must be checked against primary sources and approved by the client.

## Repository audit

| Item | Found | Finding | Consequence |
|---|---:|---|---|
| Master prompt | Yes | `Benson_Mukandiwa_WordPress_Codex_Master_Prompt.md` | Authoritative scope and working rules |
| Supplied images | Yes | 19 JPEGs in `/images`; expected count was approximate | All 19 inventoried; do not force all into layouts |
| Website requirement specification | Yes | Version 1.0 DOCX supplied after initial discovery | Confirms hero direction, four core services, pages, forms, and social channels |
| Professional profile/CV | Partial | May 2025 Brilliance Magazine profile supplied | Strong copy source; claims remain approval-required and should be checked against cited primary sources |
| Existing WordPress code | No | Repository is otherwise empty | Phase 1 begins from a clean architecture baseline |
| Logo/brand kit | No | No logo, vector marks, brand manual, or font licences | Use a text fallback and system-safe typography until supplied |
| Books/assets | Partial | Profile names at least ten books; no Benson book covers supplied. One photo shows Benson holding a third-party book | Create draft book records only after metadata review; do not imply the pictured book is Benson’s |
| Contact details | No | No approved email, phone, address, hours, or social URLs | Use configuration fields and documented placeholders |
| Testimonials/logos | No | No approved testimonials or client logo pack | Demo records must be clearly labelled placeholders |
| Legal documents | No | No privacy, terms, cookie, or media consent records | Legal approval is a launch gate |

## Confirmed objectives

| Objective | Status | Design/technical response |
|---|---|---|
| Establish international authority | Confirmed by brief | Evidence-led hero, credentials, media, recognitions, speaking footage |
| Generate speaking bookings | Confirmed by brief | Persistent “Book Benson” CTA and dedicated speaking route |
| Generate consulting/advisory enquiries | Confirmed by brief | Outcome-led services and consultation request route |
| Promote coaching, workshops, and facilitation | Confirmed by brief | Audience-specific service taxonomy and routed forms |
| Promote books and publications | Confirmed by brief | Book CPT with external purchase links; facts pending |
| Show credentials, awards, affiliations, media, and organisations | Confirmed by brief | Governed CPTs with verification/approval status |
| Allow non-technical editing | Confirmed by brief | Elementor Free plus native WordPress fallbacks |
| Avoid paid form dependencies | Confirmed by brief | Contact Form 7 integration only |
| Meet commercial-quality standards | Confirmed by brief | Theme/plugin separation, accessibility, performance, security, documentation |

## Profile-sourced content available for approval

The May 2025 Brilliance Magazine profile provides a usable editorial source for Benson’s experience-enhancement philosophy, CX/EX nexus, leadership and management credentials, professional roles, international judging, and publications. It reports more than two decades of experience; a Global Gurus 2025 Customer Experience ranking of eighth; a 2023 Customer Experience Hall of Fame induction; Chartered Manager Fellow and Certified Practicing Manager credentials; and multiple regional and international roles. These statements are **not yet marked verified for launch**. Each must retain a source link and pass client approval.

The profile also names at least ten publications spanning 2011–2025. The six-book home-page selection should be chosen for current commercial relevance after covers, metadata, retailer links, and exact titles have been confirmed.

## Confirmed audiences

The brief confirms CEOs and executives; HR and People leaders; CX professionals; banks; government and public institutions; universities and training organisations; healthcare organisations; NGOs; conference organisers; businesses needing consulting, training, coaching, or transformation; individuals seeking coaching; and readers/buyers of Benson’s books.

Recommended top-level segmentation:

| Path | Primary visitors | Primary intent | Primary CTA |
|---|---|---|---|
| For Organisations | Executives, HR/People, institutions, organisers | Improve experience, culture, leadership, or event outcomes | Request a consultation / Bring Benson to your organisation |
| For Individuals | Professionals, entrepreneurs, readers | Coaching, development, books, selected programmes | Explore coaching / Explore books |
| Media & Partnerships | Editors, podcast hosts, producers, collaborators | Interview, commentary, partnership | Invite Benson / Propose a collaboration |

## Confirmed page architecture

| Page | Status | Primary purpose |
|---|---|---|
| Home | Required | Position, prove, segment, and route visitors |
| About | Required | Executive profile, philosophy, journey, credentials |
| Services | Required | Service discovery by audience and desired outcome |
| Speaking | Required | Keynotes, formats, outcomes, proof, booking |
| Consulting | Required | Problems solved, methodology, engagement model, enquiry |
| Books | Required | Publications, themes, detail pages, external purchase |
| Credentials & Recognition | Required | Governed evidence and verification links |
| Organisations | Optional page / required section | Approved organisations and industries |
| Media | Required | Features, interviews, podcasts, video, press resources |
| Contact | Required | Contact channels and general enquiry |
| Book Benson | Required | Booking pathway selector and routed forms |
| Thank You | Required | Submission confirmation and next steps |
| Blog / Insights | Required | Thought-leadership publishing |
| Search, archives, 404 | Required system views | Findability and graceful recovery |

## Proposed services

These are proposals from the supplied brief, not verified current commercial offers.

| Service group | Proposed offer | Audience | Verification |
|---|---|---|---|
| Experience | Customer Experience Consulting | Organisations | Confirm name, scope, deliverables |
| Experience | Employee Experience Consulting | Organisations | Confirm name, scope, deliverables |
| Experience | Customer-Centric Strategy | Organisations | Confirm distinction from CX consulting |
| Experience | Experience Design & Journey Improvement | Organisations | Confirm delivery capability and wording |
| Leadership | Leadership Advisory | Executives/organisations | Confirm format and eligibility |
| Leadership | Executive Coaching | Individuals/executives | Confirm accreditation, duration, format |
| Transformation | Culture & Organisational Transformation | Organisations | Confirm methodology and proof |
| Training | Service Excellence Training | Organisations | Confirm programme names and durations |
| Training | Workshops & Facilitation | Organisations | Confirm topics and delivery modes |
| Speaking | Corporate Speaking / Keynotes | Events/organisations | Confirm keynote topics and rider/process |
| Business | Business Consulting | Organisations/entrepreneurs | Narrow scope to avoid an overly broad offer |
| Development | Entrepreneurship & Personal Development | Individuals/groups | Confirm current availability |

## Proposed booking pathways

| Visitor choice | Form | Minimum routing information | Internal outcome |
|---|---|---|---|
| Keynote/speaking | Speaking Booking | Event, date, location, audience, format, budget range | Qualification and availability response |
| Consulting/advisory | Consultation Request | Organisation, challenge, desired outcome, timeline | Discovery call proposal |
| Workshop/training | Workshop Request | Topic, participant count, location/mode, dates | Scope and proposal |
| Coaching | Coaching Enquiry | Goal, preferred mode, timing | Suitability review |
| Media/interview | Media Request | Outlet, format, topic, deadline | Media coordination |
| Books/bulk order | Book Enquiry | Title, quantity, destination, deadline | Availability and fulfilment response |
| Partnership/general | General Contact | Purpose and message | Correct-team routing |

“Booking” in version 1 means a structured request followed by human qualification. It must not imply real-time availability or immediate confirmation.

## Proposed content types

| Content type | Ownership | Rationale | Phase 1 decision |
|---|---|---|---|
| Services | Companion plugin | Portable structured offers | Build CPT and native metadata |
| Books | Companion plugin | Portable publication catalogue | Build CPT; data pending |
| Speaking topics | Companion plugin | Reusable topics and booking links | Build CPT |
| Testimonials | Companion plugin | Governed proof with consent status | Build CPT; never invent live records |
| Organisations | Companion plugin | Reusable logos with approval status | Build CPT; keep unpublished by default |
| Recognitions | Companion plugin | Structured credentials and verification | Build CPT |
| Media | Companion plugin | Interviews/features/video/press assets | Build CPT unless standard posts prove sufficient |
| Insights | WordPress posts | Native editorial content | Use categories/tags |
| Pages | WordPress pages | Long-form compositions | PHP fallbacks plus Elementor templates |
| Enquiries | Contact Form 7 | Main form engine | Do not create a competing public form system |

## Benchmark review: John Tschohl

The client-supplied benchmark was reviewed on 20 July 2026. Its homepage uses a strong conversion sequence: authority statement, speaking CTA, organisational proof, pain/outcome framing, service pathways, biography, books, testimonial, video/insights, newsletter, and contact details. Its About page reinforces longevity, international reach, programmes, books, and speaking proof. Sources: [John Tschohl homepage](https://johntschohl.com/) and [About page](https://johntschohl.com/about/).

| Retain as a strategic principle | Surpass in Benson’s execution |
|---|---|
| Immediate positioning and a visible scheduling CTA | More specific visitor outcomes and less generic authority language |
| Proof near the top of the page | Verified, source-linked proof with no zero/placeholder counters |
| Clear offer groupings | Cleaner audience-based decision paths and richer structured services |
| Books, video, and insights as authority assets | Better editorial hierarchy, accessibility, performance, and mobile presentation |
| Repeated opportunities to act | Fewer, context-aware CTAs with less repetition |
| Long-form authority story | Scannable biography layers and governed factual claims |

The benchmark currently exposes repeated content, spelling errors, placeholder-style counters, and legacy shortcode residue on some indexed pages. These are useful quality warnings: Benson’s solution should have QA gates for copy, imported content, empty states, and plugin deactivation.

## Recommended Phase 1 architecture

Phase 1 should create architecture and configuration only—not production page design.

1. Establish the requested monorepo directories and baseline project files.
2. Set minimum support policy: current WordPress plus one prior major version where feasible; PHP 8.1+ proposed, pending hosting confirmation.
3. Define `BensonMukandiwa\Theme` and `BensonMukandiwa\Core` namespaces with Composer development autoloading and WordPress-compatible bootstrap files.
4. Document theme/plugin boundaries and an explicit dependency matrix for Elementor Free, Contact Form 7, optional WooCommerce, and SEO plugins.
5. Specify CPT registration, taxonomies, capabilities, rewrite slugs, REST exposure, metadata schemas, verification states, and archive rules before coding.
6. Define a single settings model for contact details, social URLs, scheduling URL, proof/claims visibility, and presentation settings without hard-coded page IDs.
7. Define render contracts so PHP templates, shortcodes, and Elementor widgets call the same query/view-model layer rather than duplicating markup or business rules.
8. Define the asset pipeline: unminified `assets/src`, production `assets/dist`, conditional handles, no jQuery by default, inline SVG icon strategy, and system font fallback until licensing is resolved.
9. Define accessibility primitives for navigation drawer, tabs, accordions, focus management, reduced motion, forms, carousels, and status messages.
10. Define testing layers: PHP syntax/WPCS, PHPUnit for registration and sanitisation, JS/CSS linting, WordPress integration matrix, accessibility, responsive, performance, and form-delivery checklists.
11. Define demo-data provenance states: `verified`, `approval_required`, and `placeholder`; exclude client photographs from public marketplace demo packaging by default.
12. Record decisions in `/docs/architecture.md`, `/docs/data-model.md`, `/docs/dependency-matrix.md`, `/docs/security.md`, `/docs/testing.md`, and an architecture decision log.

## Phase 0 exit criteria

| Criterion | Result |
|---|---|
| Repository inspected | Complete |
| Supplied documents inspected | Partial: only master prompt was present |
| All supplied images inspected | Complete: 19 of 19 inventoried |
| Objectives/audiences/pages captured | Complete |
| Unknown facts separated from confirmed requirements | Complete |
| Exact Phase 1 architecture recommended | Complete |
| Production code withheld | Complete |
