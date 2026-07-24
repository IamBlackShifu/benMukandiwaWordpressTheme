# Architecture Decision Log

| ID | Decision | Status | Consequence |
|---|---|---|---|
| ADR-001 | Separate presentation theme from portable `bm-core` plugin | Accepted | Content survives theme changes |
| ADR-002 | Support Elementor Free through adapters and PHP fallbacks | Accepted | No Pro lock-in; more disciplined render contracts |
| ADR-003 | Use Contact Form 7 as the public form engine | Accepted | No competing submission system; routing documented separately |
| ADR-004 | Use native WordPress metadata APIs, not ACF Pro | Accepted | Greater portability; schema/meta-box code required |
| ADR-005 | Use verification states for proof-bearing content | Accepted | Unapproved claims/logos/testimonials excluded by default |
| ADR-006 | Prefer grids over automatic carousels | Accepted | Better accessibility, performance, and scanning |
| ADR-007 | Use vanilla JavaScript and component-scoped CSS | Accepted | Smaller runtime and fewer conflicts |
| ADR-008 | Treat supplied profile as draft source material | Accepted | Faster content preparation without bypassing approval |
| ADR-009 | Use external book commerce in version 1 | Accepted | WooCommerce remains optional |
| ADR-010 | Propose PHP 8.1 minimum, pending hosting confirmation | Proposed | Modern baseline; may need revision for host constraints |

