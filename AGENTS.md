# RA Widgets Bundle — Agent Guide

## What this is

WordPress plugin providing 6 widgets via the SiteOrigin Widgets API. Requires **SiteOrigin Widgets Bundle** plugin active.

## Architecture

- **Entrypoint:** `ra-widgets-bundle.php` — class `RAWB_Widgets_Bundle`, hooks `siteorigin_widgets_widget_folders` to register `widgets/` dir
- **Widgets:** `widgets/rawb-{name}/rawb-{name}.php` — each extends `SiteOrigin_Widget`, registered via `siteorigin_widget_register()` at file bottom. Dir name must match PHP filename (SiteOrigin convention: `$folder/$id/$id.php`).
- **Templates:** `widgets/rawb-*/tpl/*.php`
- **Helpers:** `lib/misc.php` (auto-required) — `rawb_thumb_sizes()`
- **Public assets:** `public/css/widget.css` (Tailwind CSS 4 via PostCSS), `public/css/swiper.css` (Swiper CSS), `public/js/widget.min.js` (esbuild bundles Swiper JS + app code)

## Naming conventions

| Scope | Pattern | Example |
|---|---|---|
| Classes | `RAWB_{Name}_Widget` | `RAWB_CTA_Widget` |
| Widget IDs | `rawb-{name}` | `rawb-cta` |
| Functions | `rawb_*` | `rawb_thumb_sizes` |
| Text domain | `ra-widgets-bundle` | |
| Handles | `rawb-*` | `rawb-css`, `rawb-widgets-js` |

## Build

```sh
npm install
npm run build       # esbuild (JS) + PostCSS/Tailwind (CSS)
npm run dev         # watch mode
npm run translate   # generate languages/ra-widgets-bundle.pot
```

- **CSS:** `public/css/widget.css` is the source file — PostCSS runs Tailwind CSS 4, autoprefixer, cssnano, mqpacker on it in-place
- **Swiper CSS:** `node_modules/swiper/swiper-bundle.css` → `public/css/swiper.css` (separate file, built with 5-min cache)
- **JS:** `public/js/sources/widget.js` → `public/js/widget.min.js` (esbuild, es2015 target, bundles `swiper/bundle` via ESM import)

## Code quality

```sh
composer install
vendor/bin/phpcs --standard=phpcs.xml .
```

PHPCS config at `phpcs.xml`. WordPress standard, `WordPress.Files.FileName` sniff disabled. `vendor/` excluded. **No PHP type checker, no JS tests, no CI.**

## Gotchas

- **Dependency:** `SiteOrigin_Widget` base class lives in the **SiteOrigin Widgets Bundle** plugin — not in this repo. Cannot test without it.
- **Testimonial widget** requires a custom post type named `testimonial` — registered by this plugin via `rawb_register_testimonial_cpt()` but only if not already registered.
- **Back compat:** CTA widget has `modify_instance()` for field renames (`headline` → `title`, `subheadline` → `subtitle`).
- **Child widget nesting:** CTA widget embeds Button + Image widgets via `'type' => 'widget'` fields; `modify_child_widget_form()` strips irrelevant fields from child forms.
- **No autoloader.** Files use `require_once` or rely on SiteOrigin's include mechanism.
- **No namespaces.** All classes in global namespace.
- **PHPCS + large JS:** `vendor/bin/phpcs` may OOM on `widget.min.js` (~153K bundled Swiper). Exclude `public/js/` or raise memory limit if running PHPCS across whole project.
- **Widget enqueue pattern:** Each widget's `initialize()` enqueues only the assets it needs (`rawb-css`, `rawb-swiper-css`, `rawb-widgets-js`). Carousel and testimonial widgets enqueue all three; simpler widgets only enqueue `rawb-css`.
- **SCSS unused:** `public/scss/widget.scss` exists but is not referenced by the build — CSS is authored directly in `public/css/widget.css` with Tailwind directives.
