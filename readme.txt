=== RA Widgets Bundle ===
Contributors: FrodoBean
Donate link: https://paypal.me/webdevsuperfast
Tags: siteorigin, siteorigin-page-builder, siteorigin-widgets, siteorigin-widgets-api, widgets, bundle
Requires at least: 4.7
Tested up to: 7.0
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A collection of widgets using the SiteOrigin Widgets API.

== Description ==

RA Widgets Bundle is a collection of widgets that uses the SiteOrigin Widgets API. It comes with minimal set of styles to let the end user take control of its look and behavior. It can also be extended through custom widget templates to suit your website needs and functions. 

= Features =

* SiteOrigin Widgets API
* Developer-friendly(plugin provides minimal styles)
* Use your own set of styles or template
* Call-to-Action Widget
* Button Widget
* Image Widget
* Image Carousel Widget
* Testimonial Widget
* Headline Widget

= Call-to-Action Widget =

It is a widget that combines the Image Widget and the Button Widget that lets you direct site visitors to a desired course of action hence the name call-to-action.

= Button Widget = 

Button Widget has three predefined styles (flat, rounded, wire) rendered via LESS stylesheets in `widgets/rawb-button/styles/`. Primary CSS uses Tailwind CSS 4 via PostCSS.

= Image Carousel Widget =

The Image Carousel Widget lets you create a slideshow of images using the [Swiper](https://swiperjs.com/) library.

= Testimonial Widget = 

The Testimonial Widget lets you create a slideshow of testimonials using the [Swiper](https://swiperjs.com/) library. You will need to create a custom post type named 'Testimonial' to be able to use this.

= Headline Widget = 

The widget lets you have a headline together with a subheadline.

== TODO ==

* In-depth documentation.
* More widgets

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/ra-widgets-bundle` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through 'Plugins' screen in WordPress.

== Frequently Asked Questions ==

= Do I need to install SiteOrigin Widgets Bundle for this to work? =

Yes, You won't be able to use the plugin if you've not installed and activated SiteOrigin Widgets Bundle.

= What do you mean by "Developer-friendly"? =

The plugin comes with minimal set of styles and is targeted to theme developers for them to customize and have their own set of styles.

= Does this plugin include a CSS framework? =

The plugin uses Tailwind CSS 4 for its base styles. Theme developers can override or extend styles using the widget template system.

== Development ==

This plugin uses modern web development tools. For developers:

### Build Tools

1. `npm install` - Install dependencies
2. `npm run build` - esbuild (JS) + PostCSS/Tailwind CSS 4 (CSS)
3. `npm run dev` - Watch mode for development
4. `npm run translate` - Generate languages/ra-widgets-bundle.pot for translations

### Build Artifacts

The following files are generated during the build process and should be committed:

- `public/css/widget.css` - Tailwind CSS 4 styles via PostCSS (processed in-place)
- `public/css/swiper.css` - Swiper styles from node_modules
- `public/js/widget.min.js` - Minified widget JavaScript from `public/js/sources/widget.js`
- `public/js/swiper.min.js` - Minified Swiper JavaScript (MIT License)
- `languages/ra-widgets-bundle.pot` - Translation template

### Key Directories

- `widgets/` - All widget definitions
  - Each widget in `widgets/{slug}/` with matching PHP filename (e.g., `rawb-button/rawb-button.php`)
  - `widgets/rawb-button/styles/` includes three LESS styles: `default.less`, `flat.less`, `wire.less`
- `lib/misc.php` - Helper functions (like `rawb_thumb_sizes()`)
- `public/css/widget.css` - Main CSS source file (Tailwind CSS 4, PostCSS in-place)
- `public/js/sources/widget.js` - Main JS source file (esbuild)

### Source Locations

- **Swiper**: https://swiperjs.com/ (MIT License, minified in `public/js/swiper.min.js`)
- **Tailwind CSS**: https://tailwindcss.com/ (processed via PostCSS in `public/css/widget.css`)

### Getting Started

1. Install dependencies: `npm install`
2. Build the plugin: `npm run build`
3. Activate the plugin in WordPress

== Screenshots ==

1. Button and CTA Widget inside SiteOrigin Widgets screen.
2. Headline, Image, Image Carousel Widget inside SiteOrigin Widgets screen.
3. Testimonial Widget inside SiteOrigin Widgets screen.

== Changelog ==
= 1.0.3 = 
* Removed popup content widget files, removed unneeded files, removed screenshots

= 1.0.2 =
* Removed popup content widget
* Removed magnific popup script
* Moved widget form fields to constructors
* Updated translation
* Added default owl carousel theme

= 1.0.1 =
* Fix issue with Chrome
* Migrate package manager to Yarn

= 1.0 =
* First release

== Upgrade Notice ==

= 1.0.3 =
Removed popup content widget files, removed unneeded files, removed screenshots

= 1.0.2 =
Removed popup content widget
Removed magnific script
Moved widget form fields to constructors
Updated translation
Added default owl carousel theme

= 1.0.1 =
Fix issue with Chrome
Migrate package manager to Yarn

= 1.0 =
First release
