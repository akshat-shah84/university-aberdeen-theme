# Aberdeen — University of Aberdeen Mumbai WordPress Theme

Custom, mobile-first, performance-optimized WordPress theme built from Figma designs for the **University of Aberdeen Mumbai** homepage.

## Requirements & Compatibility

- WordPress 6.4+ / PHP 8.0+
- **Advanced Custom Fields (Free)**: Uses `acf_add_local_field_group` with `tab`, `text`, `textarea`, `image`, and `url` fields only. Zero ACF Pro features (`repeater`, `flexible_content`, `gallery`, `clone`, `acf_add_options_page`, or ACF blocks) are used.
- Templates safely fall back to post meta (`aberdeen_get_field`) and sensible defaults if ACF is inactive or fields are empty.

## Build Pipeline

Source assets live in `assets/src/` and compiled production files in `assets/dist/`:

```bash
npm install
npm run build
```

- `assets/src/css/main.css` → `assets/dist/main.min.css` (`clean-css-cli`)
- `assets/src/js/main.js` → `assets/dist/main.min.js` (`terser`)

WordPress enqueues only the minified files in `assets/dist/` with `filemtime()` cache-busting versions and `defer` loading for JS.

## Content Model (Editable in wp-admin)

- **Custom Post Types** (`inc/post-types.php`), ordered by `menu_order`:
  - `aberdeen_slide` — Hero Slides (title, excerpt, featured image, link URL)
  - `aberdeen_stat` — Stats cards (`Top 20`, `Top 10`, `95%`)
  - `aberdeen_why` — Why Choose Aberdeen cards (6 cream cards)
  - `aberdeen_programme` — Our Programmes (Undergraduate & Postgraduate cards)
  - `aberdeen_life` — Student Life cards (2×2 grid)
  - `aberdeen_enquiry` — Private CPT storing submitted "Register your interest" leads with custom admin summary columns
- **Latest News**: Standard WordPress `post` entries. Sticky (or newest) post renders in the featured left card; the next four posts populate the right-hand thumbnail list.
- **One-Off Homepage Content** (`inc/fields.php`): Section headings, intros, Discover text/poster/YouTube URL, Careers & Alumni split sections, and both CTA banners ("Ready to Move Forward?" & "Feeling Inspired?").
- **Customizer** (`inc/customizer.php`): Header UK link & CTA label, footer address/phone/copyright, social links (X, Instagram, LinkedIn), and enquiry form consent/thank-you copy — all with sanitize callbacks.
- **Menus**: `primary`, `footer`, and `legal` menu locations, plus `custom-logo` support.

## Automatic Seeding (`inc/seed.php`)

On theme activation (`after_switch_theme`), `aberdeen_run_seed()` idempotently:
- Imports all design imagery from `assets/images/` into the Media Library (deduped via `_aberdeen_seed_asset`).
- Sets the custom logo, creates the **Home** page (and assigns it as the static front page) plus supporting navigation pages.
- Populates `primary`, `footer`, and `legal` menus.
- Seeds 3 Hero Slides, 3 Stats, 6 Why Choose cards, 2 Programmes, 4 Student Life cards, 5 News posts, and all homepage fields.

## Lead Capture Modal & Security (`inc/form.php`)

- Uses a native `<dialog>` element (`closedby="any"` with pointer-bounds light-dismiss fallback, `Esc` support, native focus trapping/return, and CSS `overscroll-behavior: contain` scroll containment).
- Dynamic dependent dropdowns: **Programme of interest** updates from **Level of interest**; **City** updates from **Country**.
- Client-side validation (`:user-invalid` / `.is-invalid` + synced `aria-invalid` and `aria-describedby` error messages) plus server-side validation via `admin-ajax.php` (`wp_ajax_aberdeen_submit_enquiry` / `wp_ajax_nopriv_aberdeen_submit_enquiry`) with WP nonce verification, honeypot anti-spam field, double-submit protection, and sanitized storage in `aberdeen_enquiry`.

## Environment Notes & Autonomous Decisions

- **Missing `design/` folder inside theme**: `design/tokens.txt`, `design/task.pdf`, and standalone exported SVGs/images were not present inside `aberdeen-theme/design/`. The equivalent brief and Figma exports found in `C:\Users\xposs\Downloads\` (`Frontend_Practical_Test.docx (5) (1).pdf`, `Desktop P2 (1).jpg` at `1728×9431`, `Mobile P2.jpg` at `390×14434`, `On Hover Slideshow.jpg`, `University Website/Lead Form W/o Check.png`, and `Thank you!.png`) were inspected directly to extract exact colors, spacing, copy, and clean image assets (`assets/images/`).
- **Fonts**: Self-hosted `Lexend Deca` (`300`, `400`, `500`, `600`, `700` Latin `.woff2`) in `assets/fonts/` with `font-display: swap`; above-the-fold weights (`400`, `500`, `700`) are preloaded in `<head>` instead of external Google Fonts `<link>`/`@import` to eliminate external DNS/TLS/CSS round-trips and maximize PageSpeed / Core Web Vitals.
- **WebP Support**: `inc/images.php` enables automatic WebP conversion via `image_editor_output_format` when `wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) )` returns `true` (on this local XAMPP PHP 8.4.28 build, GD/Imagick WebP support is disabled, so standard JPEG/PNG sizes are generated cleanly without errors).
- **Placeholder Content**: Where Figma showed placeholder copy (e.g., *Why Choose*, *Careers*, *Alumni* Lorem Ipsum text) or sample links/YouTube URL (`https://www.youtube.com/watch?v=bV7w4hQ4W3A`), exact design copy and sensible sample programme/city mappings were seeded and remain fully editable in wp-admin.
