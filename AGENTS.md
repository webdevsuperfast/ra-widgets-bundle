# Repository Guidelines

## Project Overview

WordPress plugin (v2.2, text domain `ra-widgets-bundle`) providing 6 widgets via the **SiteOrigin Widgets Bundle** API. Hard dependency: `SiteOrigin_Widget` base class lives in the SiteOrigin plugin, not this repo.

Widgets: `rawb-button`, `rawb-cta`, `rawb-headline`, `rawb-image`, `rawb-image-carousel`, `rawb-testimonial`.

## Architecture & Data Flow

Entrypoint `ra-widgets-bundle.php` → SiteOrigin scanner → per-widget render.

- Discovery: `siteorigin_widgets_widget_folders` filter (file scope in `ra-widgets-bundle.php`, must stay there to beat SiteOrigin's `plugins_loaded` scan) appends `widgets/`; each subfolder auto-discovered via `Widget Name:` header. Convention: `widgets/<id>/<id>.php` — dir name must match filename.
- Per-widget lifecycle: `__construct($form)` → `initialize()` → `get_template_variables($instance, $args)` → `get_template_name()` (`tpl/<name>.php`) + `get_style_name()`.
- Data flow: admin form schema (`$form` array) → stored `$instance` (`modify_instance()` migrates legacy keys on load) → `get_template_variables()` returns flat `$vars` (extracted as `$title`, `$class`, … in tpl; `$instance`/`$args` also available) → `tpl/default.php` builds `$classes`/`$attributes` arrays, prints escaped markup.
- Assets: entrypoint only **registers** (`rawb_enqueue_scripts()` on `wp_enqueue_scripts`, early-returns on `is_admin()`): `rawb-css`, `rawb-swiper-css`, `rawb-widgets-js`. Each widget's `initialize()` **enqueues** only what it needs.
- Carousel/testimonial pass Swiper config via `wp_localize_script('rawb-widgets-js', 'imagecarousel'.$id / 'testimonial'.$id, …)`, consumed by `public/js/sources/widget.js` (`slideshowInstance()` / `testimonialInstance()` on `DOMContentLoaded`). Testimonial runs its own `WP_Query(post_type=rawb-testimonial)` from `$numpost/$order/$orderby/$size` instead of iterating a repeater; always `wp_reset_postdata()`.
- CTA is composite: embeds Button + Image via `'type' => 'widget'` fields, lazy-loads with `SiteOrigin_Widgets_Bundle::single()->include_widget()` in `initialize()`, strips sub-fields via `modify_child_widget_form()`.
- CPT: `rawb_register_testimonial_cpt()` on `init` registers `rawb-testimonial` (supports `title,editor,thumbnail`, `show_in_rest:true`), guarded by `post_type_exists()`; `uninstall.php` deletes plugin options on uninstall (multisite-aware) and leaves testimonials untouched.

## Key Directories

- `widgets/rawb-*/` — one dir per widget: `<id>.php` + `tpl/default.php`; only `rawb-button` has `styles/{default,flat,wire}.less`.
- `lib/misc.php` — auto-required helper; `rawb_thumb_sizes()` builds `size`-field options from `full` + `get_intermediate_image_sizes()` + `$_wp_additional_image_sizes`. Used by image/carousel/testimonial.
- `public/js/sources/widget.js` — sole JS entry (`import Swiper from 'swiper/bundle'`). Never hand-edit output `public/js/widget.min.js` (156 KB).
- `public/css/` — `widget.css` (Tailwind v4 source **and** in-place build output), `swiper.css` (built from `node_modules/swiper/swiper-bundle.css`, 17.7 KB).
- `scripts/build.mjs` — entire build runner; `scripts/translate.mjs` — POT generator. No `tailwind.config`/`postcss.config` (Tailwind v4, inline config).
- `languages/ra-widgets-bundle.pot` — generated translation template; JS strings (`X-Poedit-SearchPathExcluded-0: *.js`) excluded.

## Development Commands

```sh
npm install
npm run build      # node scripts/build.mjs — esbuild JS + PostCSS/Tailwind CSS
npm run dev        # node scripts/build.mjs --watch (JS only via esbuild context; CSS rebuilt once)
npm run translate  # node scripts/translate.mjs — wp-pot '**/*.php' → languages/ra-widgets-bundle.pot
composer install
vendor/bin/phpcs                       # uses phpcs.xml
vendor/bin/phpcs --standard=phpcs.xml . # explicit form
```

Run `npm run build` before shipping frontend changes. Run `npm run translate` after adding/changing PHP strings and commit the regenerated `.pot`. `npm test` is a placeholder that exits 1 — no JS tests.

## Code Conventions & Common Patterns

Naming: classes `RAWB_{Name}_Widget` (e.g. `RAWB_CTA_Widget`), widget IDs/files/dirs `rawb-{name}`, functions `rawb_*`, handles `rawb-*`, global namespace, no autoloader. Every widget file starts with `ABSPATH` guard.

| Pattern | Example |
|---|---|
| Registration | `siteorigin_widget_register('rawb-cta', __FILE__, 'RAWB_CTA_Widget')` at file bottom |
| Enqueue (simple) | `wp_enqueue_style('rawb-css')` in `initialize()` (`rawb-button/headline/image/cta`) |
| Enqueue (slider) | all three handles in `initialize()` (`rawb-image-carousel`, `rawb-testimonial`) |
| Form fields | `text,link,select,repeater,media,checkbox,color,icon,textarea,section,widget,number`; collapsible group via `section` + `'hide' => true` |
| Repeater | `button`: `item_name/item_label(selector, value_method)`; `carousel`: plain `images[]: media+caption+link` |
| Template select | `get_template_name()` always `'default'` (button/CTA switch on `$instance['settings']['design']`) |
| Style select | button maps design → `default/flat/wire/''`; CTA returns `false`; others `''` |
| Vars | `isset()` + `(bool)/(int)` casts with defaults (carousel/testimonial); flatten `settings.*`, `icon.*`, `link.url/target` |
| Back-compat | `modify_instance()`: button `title→text`; CTA `headline→title`, `subheadline→subtitle` |

Template hardening (all `tpl/default.php`): sanitize widget id via `preg_replace('/[^0-9]/','',$args['widget_id'])` + `(int)` prefix (`btn-`, `image-carousel-`, `testimonial-`); `sanitize_html_class()`; `esc_attr/esc_html/esc_url` (plus `sow_esc_url` fallback); attribute names `preg_replace('/[^a-zA-Z0-9_-]/','',…)`; button allowlists `data-*/aria-*/rel/title`; `wp_kses_post()` for icons/content.

i18n: all PHP strings via `__()`/`esc_html__()` with domain `ra-widgets-bundle` (header declares `Text Domain:` + `Domain Path: /languages`).

## Important Files

- `ra-widgets-bundle.php` — entrypoint: `RAWB_VERSION` (2.2, keep in sync with `readme.txt` Stable tag + header `Version`), `rawb_activate()` (deactivates + `wp_die()` if no `SiteOrigin_Widget`), `RAWB_Widgets_Bundle`, CPT registration, `rawb_bootstrap()` + `rawb_missing_dependency_notice()` (scoped to the Plugins screen).
- `widgets/rawb-button/rawb-button.php` — richest pattern reference: repeater, `section` groups, `get_less_variables()`, `get_style_name()`, `modify_instance()`.
- `widgets/rawb-cta/rawb-cta.php` — composite reference: `type => widget` nesting, `modify_child_widget_form()`, conditional `include_widget()`.
- `widgets/rawb-image-carousel/tpl/default.php:52`, `widgets/rawb-testimonial/tpl/default.php:61` — `wp_localize_script()` Swiper pattern.
- `phpcs.xml` — WordPress standard plus PHPCompatibilityWP (PHP 7.4+), `WordPress.Files.FileName` severity 0, excludes `vendor/*`.
- `package.json:26-31` — canonical script definitions; `composer.json` — PHPCS/WPCS dev-only, no scripts.
- `readme.txt` — WordPress.org canonical readme (Requires 4.7, Requires PHP 7.4, Requires Plugins so-widgets-bundle, Tested 7.2, changelog); `README.md` — short build/feature overview.

## Runtime/Tooling Preferences

- **Node + npm**: ESM `scripts/*.mjs`; no `engines`/`.nvmrc` pin (use current LTS); lockfile v3. Deps: `swiper@^14` runtime; dev: `esbuild@^0.28`, `tailwindcss@^4` + `@tailwindcss/postcss`, `postcss`, `autoprefixer`, `cssnano`, `css-mqpacker`, `wp-pot`, `chokidar` (dead import — watch uses `esbuild.context().watch()`).
- **Composer (PHP dev-only)**: `squizlabs/php_codesniffer:^3.8`, `wp-coding-standards/wpcs:^3.1`, `phpcompatibility/phpcompatibility-wp:^2.1`; `vendor/` gitignored, must `composer install` first. `phpcs.xml` enforces PHP 7.4+ via `PHPCompatibilityWP`. No PHPStan, no autoloader, no namespaces.
- Build in-place quirk: `buildWidgetCSS()` reads and writes `public/css/widget.css` (re-running minifies minified output); `buildSwiperCSS()` skips if `swiper.css` mtime < 5 min.

## Testing & QA

No PHP/JS test suites. CI lives in `.github/workflows/`: `deploy.yml` (PHPCS lint on PR/push, tag-gated build + WordPress.org SVN deploy + GitHub release), `security.yml` (dependency review, OSV, Semgrep, TruffleHog), `wordpress-org-assets.yml` (readme/assets sync), plus `.github/dependabot.yml`. Do not add test infrastructure unasked.

- PHP lint: `vendor/bin/phpcs` (whole repo may OOM on bundled `widget.min.js`; exclude `public/js/` or raise memory: `vendor/bin/phpcs --standard=phpcs.xml widgets lib ra-widgets-bundle.php`). CI gates errors only (`--warning-severity=0`) on explicit paths; `phpcs.xml` disables `Universal.Files.SeparateFunctionsFromOO` because the entrypoint mixes the bootstrap class with file-scope hooks.
- Auto-fix: `vendor/bin/phpcbf` (same ruleset, not in composer scripts).
- JS/CSS QA is `npm run build` succeeding.
- Manual QA requires SiteOrigin Widgets Bundle active (widgets untestable without it) plus `rawb-testimonial` posts for the testimonial widget.
