## RA Widgets Bundle

RA Widgets Bundle is a collection of six widgets built on the SiteOrigin Widgets API: Button, Call to Action, Headline, Image, Image Carousel, and Testimonial. Base styles are intentionally minimal, and every widget can be restyled or replaced with a custom template.

## Requirements

- WordPress 4.7 or later.
- PHP 7.4 or later.
- [SiteOrigin Widgets Bundle](https://wordpress.org/plugins/so-widgets-bundle/) installed and active.
- WordPress 6.5 or later enforces the `Requires Plugins` dependency declared in the plugin header.

## Build

```sh
npm install
npm run build       # esbuild (JS) + PostCSS/Tailwind (CSS)
npm run dev         # watch mode
npm run translate   # generate languages/ra-widgets-bundle.pot
```

## Installation

1. Upload the plugin files to the `/wp-content/plugins/ra-widgets-bundle` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.

## Features

1. SiteOrigin Widgets API
2. Developer-friendly (the plugin provides minimal styles)
    - Use your own styles
    - Use your own widget template
3. Call-to-Action Widget
4. Headline Widget
5. Button Widget
6. Image Widget
7. Image Carousel Widget (Swiper)
8. Testimonial Widget (Swiper), with the `rawb-testimonial` post type registered by the plugin

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
