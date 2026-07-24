# Image Integration Plan

## Packaging boundary

Client photography lives under `/client-assets`, outside the distributable parent theme, child theme, and companion plugin. The marketplace demo must use separately licensed assets unless written redistribution permission is supplied.

## Primary assignments

| Page/content | Asset slug | WordPress assignment | Focal utility | Alt text |
|---|---|---|---|---|
| Home | `benson-mukandiwa-executive-portrait-hero` | Home page featured image / BM Profile Hero | `bm-focus-upper` | Benson Mukandiwa in a navy suit at a professional event |
| About | `benson-mukandiwa-executive-portrait-hero` | About featured image | `bm-focus-upper` | Benson Mukandiwa in a formal executive portrait |
| Speaking | `benson-mukandiwa-speaking-outdoor-feature` | Speaking featured image | `bm-focus-face-left` | Benson Mukandiwa delivering an outdoor speech |
| Consulting | `benson-mukandiwa-presenting-workshop` | Consulting featured image | `bm-focus-center` | Benson Mukandiwa presenting beside a laptop and flip chart |
| Services/workshops | `benson-mukandiwa-facilitating-workshop` | Service or workshop featured image | `bm-focus-right` | Benson Mukandiwa facilitating a workshop with seated participants |
| Training | `benson-mukandiwa-training-session` | Training service featured image | `bm-focus-right` | Benson Mukandiwa addressing participants during a training session |
| Media | `benson-mukandiwa-seamless-africa-panel` | Media record, not hero | `bm-focus-center` | Two views of Benson Mukandiwa speaking on a Seamless Africa panel |
| Profile/editorial | `benson-mukandiwa-gulf-cx-awards-portrait` | Media/profile record with accurate caption | `bm-focus-upper` | Benson Mukandiwa at the Gulf Customer Experience Awards holding a customer experience book |
| Social fallback | `benson-mukandiwa-social-share-1200x630` | SEO/social fallback image | fixed crop | Benson Mukandiwa speaking at an outdoor event |

## Recognition assignments

Recognition graphics belong on `bm_recognition` records, never as generic decorative page imagery. Enter issuer, year, category, source URL, and verification state in BM Core. Publish only after verification and display-right approval. Image text must be repeated in accessible HTML metadata.

## Media Library process

1. Select the largest non-upscaled optimized variant from `manifest.json`.
2. Upload it to WordPress; do not hotlink the repository path.
3. Enter approved alt text and a factual caption where event context matters.
4. Assign the image as the page or structured record’s featured image.
5. Add the documented focal utility in Elementor Advanced → CSS Classes when needed.
6. Confirm the rendered `srcset`, width, height, loading, and `sizes` attributes.
7. Ensure the LCP hero uses eager loading and `fetchpriority="high"`; all below-fold images remain lazy-loaded.
8. Check 320, 390, 768, 1024, 1440, and 1920px crops.

## Restrictions

- Do not publish `benson-mukandiwa-evening-emcee-watermarked` until the watermark owner supplies a suitable licence/source.
- Do not use the book visible in the Gulf CX Awards portrait as evidence of Benson’s authorship.
- Do not display recognisable attendees or organisation/event branding without the required permission.
- Do not upscale low-resolution badges or event collages.
- Do not remove watermarks, alter certificates, or reconstruct badge text.

## Enhancement provenance

Two assets were edited using the built-in image-generation tool in identity-preserve mode. Final prompts constrained changes to exposure, white balance, highlight recovery, sharpness, noise, subtle background cleanup, and photographic finish. Originals remain in `/images`; derived PNGs remain in `/client-assets/images/enhanced-source`.

