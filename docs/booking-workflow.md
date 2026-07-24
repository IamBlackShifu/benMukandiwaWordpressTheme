# Booking and Enquiry Workflow

## Visitor flow

```text
Visitor chooses a need
→ Booking hub explains the route
→ Relevant Contact Form 7 form is shown
→ Client-side and server-side validation
→ Notification sent to configured business inbox
→ Visitor receives acknowledgement
→ Internal qualification and prioritisation
→ Discovery conversation, clarification, or polite decline
→ Scope, fee, terms, and availability agreed outside the public form
→ Booking or engagement confirmed by the authorised team
```

## Booking hub routes

| Route | Form | Intended visitor | Primary qualification factors |
|---|---|---|---|
| Speaking | Speaking Booking Request | Conference organisers, executives, event planners | Date, location, format, audience, theme, outcome, budget |
| Consulting | Consultation Request | Executives, HR/People, CX and institutional leaders | Challenge, service area, sector, outcome, timeline, budget |
| Workshop | Workshop or Training Request | L&D, HR, business-unit and institutional leaders | Learning need, participants, mode, duration, timing |
| Coaching | Individual Coaching Enquiry | Executives, professionals, entrepreneurs | Goal, fit, mode, timing |
| Media | Media or Interview Request | Editors, producers, podcast and broadcast teams | Outlet, format, topic, audience, deadline |
| Books | Book or Bulk Order Enquiry | Readers, organisations, training programmes | Title, quantity, format, destination, required date |
| General | General Contact | Partnerships and uncertain/general needs | Purpose and sufficient context for routing |

## Internal triage model

| Stage | Owner | Action | Visitor communication |
|---|---|---|---|
| Received | Mail system | Deliver notification and acknowledgement | Automatic acknowledgement only |
| Validated | Coordinator | Check completeness, legitimacy, consent, and correct route | Ask concise clarification if needed |
| Qualified | Engagement owner | Assess fit, priority, conflicts, date, scope, and commercial viability | Propose discovery step or decline respectfully |
| Discovery | Benson or authorised lead | Clarify outcomes, stakeholders, constraints, and success measures | Meeting notes and agreed next step |
| Proposal | Authorised commercial owner | Define scope, fees, travel, deliverables, terms, and validity | Formal proposal outside CF7 |
| Confirmed | Authorised owner | Record signed terms and payment requirements | Written confirmation |
| Closed | Coordinator | Retain or delete records under approved policy | Final follow-up where appropriate |

## Controls

- No public response-time promise is included until the responsible team approves a realistic service level.
- Use protected mail aliases where forms require different internal owners.
- Grant mailbox access on least-privilege principles and define leave/failure cover.
- Never forward submissions to personal accounts without approval.
- Record decisions in the organisation’s approved workflow system, not public WordPress fields.
- Treat attachments as out of scope for version 1.

## Future calendar integration

BM Site Settings supports an external scheduling URL. Display “Schedule a Discovery Call” only when an approved URL exists. A calendar link may offer a discovery slot; it must not imply final engagement confirmation. Any future calendar integration requires a separate privacy, accessibility, data-flow, and licensing review.

