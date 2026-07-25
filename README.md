# Benson Mukandiwa WordPress

Production WordPress theme, optional child theme, and companion plugin for Benson Mukandiwa's speaking, consulting, leadership, customer-experience, and publishing platform.

Developed and published by [Infinity Lines of Code (Pvt) Ltd](https://infinitylinesofcode.com/).

## Repository layout

- `theme/benson-mukandiwa` — installable parent-theme source
- `child-theme/benson-mukandiwa-child` — optional child theme
- `plugin/bm-core` — content types, Elementor widgets, forms integration, theme options, and demo importer
- `demo-content` — editable demo-content sources
- `client-assets` and `images` — approved source media
- `docs` — installation, testing, content, and implementation guides
- `tools` — image and release build utilities
- `release` — generated installable packages; intentionally excluded from Git

## Build WordPress packages

From PowerShell:

```powershell
npm run build:release
```

The command creates:

- `release/benson-mukandiwa-1.0.6.zip`
- `release/benson-mukandiwa-child-1.0.6.zip`
- `release/bm-core-1.0.6.zip`
- `release/INSTALLATION.md`
- `release/checksums.json`

Each ZIP has one correctly named component folder at its root. WordPress will therefore find `benson-mukandiwa/style.css`, `benson-mukandiwa-child/style.css`, or `bm-core/bm-core.php` immediately after unpacking.

## Install

Upload the parent theme ZIP through **Appearance > Themes > Add New Theme > Upload Theme**. Upload BM Core through **Plugins > Add New Plugin > Upload Plugin**. The child theme is optional and must be installed after the parent.

For the complete demo, dependencies, media-approval workflow, Elementor templates, forms, and production checklist, read [`docs/complete-installation-guide.md`](docs/complete-installation-guide.md).

## GitHub workflow

```powershell
git status
git add .
git commit -m "Describe the change"
git push origin main
```

Generated release ZIPs are ignored. Attach them to a GitHub Release instead of committing binary packages to the source branch.
