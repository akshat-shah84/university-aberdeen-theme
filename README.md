# Aberdeen — University of Aberdeen Mumbai WordPress Theme

Custom, mobile-first, performance-optimized WordPress theme built from Figma designs for the **University of Aberdeen Mumbai** home page.

## Requirements

- WordPress 6.4+
- PHP 8.0+
- No plugins required

## Installation

1. Copy the theme folder to `wp-content/themes/aberdeen-theme`.
2. In WP Admin, go to **Appearance → Themes** and activate **Aberdeen**.
3. Activation loads the sample content, images, menus and Home page automatically.
4. Visit the site's front page.

## Build

Source files are in `assets/src/` and production files in `assets/dist/`. The built files are included, so a build is only needed after changing source files.

```bash
npm install
npm run build
```

- `assets/src/css/main.css` → `assets/dist/main.min.css` (`clean-css-cli`)
- `assets/src/js/main.js` → `assets/dist/main.min.js` (`terser`)

Only the minified files are enqueued, with `filemtime()` versions and deferred JavaScript.

## Content Management

- **Custom post types** (`inc/post-types.php`), ordered by `menu_order`:
  - `aberdeen_slide`: hero slides
  - `aberdeen_stat`: statistic cards
  - `aberdeen_why`: "Why Choose Aberdeen" cards
  - `aberdeen_programme`: programme cards
  - `aberdeen_life`: student life cards
  - `aberdeen_enquiry`: private post type storing form submissions
- **Latest News:** standard WordPress posts. The sticky (or newest) post is featured, followed by the next four.
- **Home page sections:** headings, Discover, Careers, Alumni and banner content are read through `aberdeen_get_field()`, which uses post meta with default values.
- **Customizer** (`inc/customizer.php`): header link and button label, footer details, social links and form messages.
- **Menus:** `primary`, `footer` and `legal` locations, plus custom logo support.

## Automatic Seeding

`inc/seed.php` runs on theme activation and is safe to run again without creating duplicates. It imports images from `assets/images/`, creates the pages and menus, and adds 3 slides, 3 statistics, 6 "Why Choose" cards, 2 programmes, 4 student life cards and 5 news posts.

## Enquiry Form

- Accessible popup built with the native `<dialog>` element.
- Programme options depend on the level of interest, and city options depend on the country.
- Validation in the browser and on the server.
- AJAX submission with nonce verification, honeypot, double-submit protection and input sanitization.

## Performance and Images

- Self-hosted Lexend Deca fonts (`.woff2`) with `font-display: swap`; key weights are preloaded.
- WebP images are generated when the server supports them, otherwise JPEG/PNG.
- No Bootstrap, page builder or icon library.

## Lighthouse Results (local server)

| Device | Performance | Accessibility | Best Practices | SEO |
| --- | --- | --- | --- | --- |
| Desktop | 100 | 95 | 100 | 92 |
| Mobile | 98 | 95 | 100 | 92 |

## Notes

- Placeholder text shown in the design (Lorem Ipsum) is kept as sample content.
- The video link and the programme and city options are sample values.