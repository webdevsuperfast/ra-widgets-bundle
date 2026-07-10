# RA Widgets Bundle — Agent Guide

## What this is

WordPress plugin providing 6 widgets via the SiteOrigin Widgets API. Requires **SiteOrigin Widgets Bundle** plugin active.

## Architecture

- **Entrypoint:** `ra-widgets-bundle.php` — class `RAWB_Widgets_Bundle`, hooks `siteorigin_widgets_widget_folders` to register `widgets/` dir
- **Widgets:** `widgets/rawb-{name}/rawb-{name}.php` — each extends `SiteOrigin_Widget`, registered via `siteorigin_widget_register()` at file bottom. Dir name must match PHP filename (SiteOrigin convention: `$folder/$id/$id.php`).
- **Templates:** `widgets/rawb-*/tpl/*.php`
- **Styles (LESS):** `widgets/rawb-button/styles/{default,flat,wire}.less` — only button widget uses them
- **Helpers:** `lib/misc.php` (auto-required) — `rawb_thumb_sizes()`
- **Public assets:** SCSS → `public/css/widget.css`, JS → `public/js/widget.min.js`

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
npm install        # or yarn
gulp               # SCSS → CSS, JS minification, watch
gulp translation   # generate languages/ra-widgets-bundle.pot
```

- **SCSS source:** `public/scss/widget.scss` (Bourbon + Neat + Owl Carousel)
- **JS source:** `public/js/sources/widget.js` → `public/js/widget.min.js`
- **Owl Carousel:** `node_modules/owl.carousel/dist/owl.carousel.js` → `public/js/owl.carousel.min.js`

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
