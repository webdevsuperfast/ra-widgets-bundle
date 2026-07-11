# RA Widgets Bundle — Agent Guide

## What this is

WordPress plugin providing 6 widgets via the SiteOrigin Widgets API. Requires **SiteOrigin Widgets Bundle** plugin active.

## Architecture

- **Entrypoint:** `ra-widgets-bundle.php` — class `RAWB_Widgets_Bundle`, hooks `siteorigin_widgets_widget_folders` to register `widgets/` dir
- **Widgets:** `widgets/rawb-{name}/rawb-{name}.php` — each extends `SiteOrigin_Widget`, registered via `siteorigin_widget_register()` at file bottom. Dir name must match PHP filename (SiteOrigin convention: `$folder/$id/$id.php`).
- **Templates:** `widgets/rawb-*/tpl/*.php`
- **Helpers:** `lib/misc.php` (auto-required) — `rawb_thumb_sizes()`
- **Public assets:** `public/css/widget.css` (Tailwind CSS 4 via PostCSS), `public/js/widget.min.js` (esbuild), `public/js/swiper.min.js` (Swiper)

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
- **Swiper CSS:** `node_modules/swiper/swiper-bundle.css` → `public/css/swiper.css`
- **JS source:** `public/js/sources/widget.js` → `public/js/widget.min.js` (esbuild, es2015 target)
- **Swiper JS:** `node_modules/swiper/swiper-bundle.js` → `public/js/swiper.min.js`

## Code quality

```sh
composer install
vendor/bin/phpcs  # WordPress standard, file-name sniffs disabled
```

PHPCS config at `phpcs.xml`. No PHP type checker, no JS tests, no CI.

## Gotchas

- **Dependency:** `SiteOrigin_Widget` base class lives in the **SiteOrigin Widgets Bundle** plugin — not in this repo. Cannot test without it.
- **Testimonial widget** requires a custom post type named `Testimonial` — not registered by this plugin.
- **Back compat:** Widgets have `modify_instance()` for field renames (e.g., `headline` → `title`).
- **Child widget nesting:** CTA widget embeds Button + Image widgets via `'type' => 'widget'` fields; `modify_child_widget_form()` strips irrelevant fields.
- **No autoloader.** Files use `require_once` or rely on SiteOrigin's include mechanism.
- **No namespaces.** All classes in global namespace.
