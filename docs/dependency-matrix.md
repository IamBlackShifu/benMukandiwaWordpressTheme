# Dependency Matrix

| Dependency | Status | Minimum policy | Used for | Failure mode |
|---|---|---|---|---|
| WordPress | Required | Current stable; test one prior major | CMS/runtime | Packages refuse activation only when truly incompatible |
| PHP | Required | 8.1+ proposed | Runtime | Clear admin/activation message; hosting confirmation pending |
| MySQL/MariaDB | Required via WordPress | WordPress-supported | Persistence | Follow WordPress Site Health guidance |
| Elementor Free | Recommended | Current supported release | Visual page editing/custom widgets | Native PHP/page templates remain functional |
| Contact Form 7 | Recommended | Current supported release | Enquiry forms | Contact details and accessible fallback message |
| WooCommerce | Optional | Current supported release | Future direct commerce | External book links remain primary |
| SEO plugin | Optional | Yoast/Rank Math compatibility target | Metadata/schema/sitemaps | Filterable lightweight fallback |
| SMTP plugin/service | Operational recommendation | Host-specific | Reliable delivery | Document test; never bundle credentials |
| Caching/optimisation plugin | Optional | Host-specific | Production performance | Theme remains performant without it |

No paid plugin is required. No dependency may be silently installed, force-activated, remotely loaded, or bundled without compatible licensing.

