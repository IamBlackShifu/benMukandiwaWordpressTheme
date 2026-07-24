# Installation and E2E Setup

## Server requirements

- WordPress 6.7 or later.
- PHP 8.1 or later.
- HTTPS and pretty permalinks.
- A staging instance that is not indexed by search engines.

## Install the packages

1. In **Appearance > Themes > Add New > Upload Theme**, upload `benson-mukandiwa-0.1.0.zip`.
2. Optionally upload `benson-mukandiwa-child-0.1.0.zip` and activate the child theme. Otherwise activate the parent.
3. In **Plugins > Add New > Upload Plugin**, upload `bm-core-0.1.0.zip` and activate it.
4. Install Contact Form 7 and Elementor from the official WordPress plugin directory. Elementor is optional for native-template testing.
5. Go to **Settings > Permalinks**, choose **Post name**, and save.
6. Go to **Tools > BM Demo Setup** and import the demo structure once.
7. Configure forms using the separate demo bundle, then import only the Elementor templates needed for the test.
8. Upload the supplied client image bundle through the Media Library and assign images following `docs/image-integration.md`.

## Environment configuration

- Keep **Discourage search engines from indexing this site** enabled during testing.
- Configure a staging SMTP service before testing form delivery.
- Replace all example recipient addresses in Contact Form 7.
- Do not publish placeholder testimonials, organisations, credentials, book details, or unverified claims.
- Test administrator and non-administrator sessions separately.

## Removal

Deactivate BM Core to test theme fallbacks. Do not delete BM Core during an active content test: deleting a plugin does not remove its content, but its custom post types will not be registered until the plugin is reactivated.
