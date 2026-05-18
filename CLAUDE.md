# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What This Is

Institutional website for LANIREM (National Laboratory of Magnetic Resonance Imaging) at UNAM. The site is in Spanish and combines:
- A static HTML/CSS/JS main website (~19 HTML pages)
- A Hugo-generated academic publications portal (`/blog/`, ~1,691 author pages)
- PHP backend for form handling and admin utilities

## Running Locally

No build step required. Serve the root with PHP (needed for form endpoints):

```bash
php -S localhost:8000
```

Or open HTML files directly in a browser for read-only browsing. The main landing page is `index.html`.

## Architecture

### Main Website (Static)
Bootstrap-based responsive site. All pages share the same header/footer structure. CDN dependencies (jQuery, Bootstrap, Owl Carousel, WOW.js, FontAwesome) are loaded from remote URLs — no local bundle.

Global interactivity lives in `assets/js/script.js`: mobile menu, scroll behavior, carousels, WOW animations, and the WhatsApp/phone/maps action links.

### Blog / Publications (`/blog/`)
Hugo-generated static output — **do not hand-edit the generated files**. The source Hugo project is not in this repo. `my_modify_public_paths.sh` is a deployment script that rewrites root-relative paths to relative paths after Hugo builds, so the blog works at the `/blog/` subpath.

### Form Submission Flow
```
contacto.html / sugerencias-y-quejas.html
  → assets/js/sugerencias.js  (jQuery AJAX)
  → sugerencias.php            (PHPMailer → SMTP → lanirem@inb.unam.mx)
```
The PHP handler validates/sanitizes input and returns the string `"exito"` on success; the JS shows `#mexito` or `#merror` accordingly.

### PHP Admin Utilities
`script-function.php` and `nano.php` are password-protected web-based file managers/editors. They reveal their login forms on **Shift+L**. These integrate with a Telegram bot for access logging.

## Key Files

| File | Purpose |
|------|---------|
| `index.html` | Main landing page |
| `assets/js/script.js` | All frontend interactivity |
| `assets/js/sugerencias.js` | Contact form AJAX handler |
| `sugerencias.php` | Contact form backend (PHPMailer) |
| `wp-config.php` | WordPress DB config (legacy, not used by static pages) |
| `my_modify_public_paths.sh` | Post-Hugo path rewriter for blog deployment |
| `blog/` | Hugo output — generated files, treat as read-only |
