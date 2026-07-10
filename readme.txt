=== RA Widgets Bundle ===
Contributors: FrodoBean
Donate link: https://paypal.me/webdevsuperfast
Tags: siteorigin, siteorigin-page-builder, siteorigin-widgets, siteorigin-widgets-api, widgets, bundle
Requires at least: 4.7
Tested up to: 4.9.2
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

Button Widget have three predefined styles(flat, rounded and wire). The styles are being rendered through their respective LESS stylesheet.

= Image Carousel Widget =

The Image Carousel Widget lets you create a slideshow of images using the [Owl Carousel](https://owlcarousel2.github.io/OwlCarousel2/) jQuery plugin.

= Testimonial Widget = 

The Testimonial Widget lets you create a slideshow of testimonials using the [Owl Carousel](https://owlcarousel2.github.io/OwlCarousel2/) jQuery plugin. You will need to create a custom post type named 'Testimonial' to be able to use this.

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

= Do you plan on adding styles in the future? = 

The door isn't close to adding some styles in the near future but for now I leave it as it is.

== Development ==

This plugin uses modern web development tools. For developers:

### Build Tools

1. `npm install` - Install dependencies
2. `gulp` - Compile SCSS to CSS and minify JS
3. `gulp translation` - Generate languages/ra-widgets-bundle.pot for translations

### Build Artifacts

The following files are generated during the build process and should be committed:

- `public/css/widget.css` - Compiled styles from Less files
- `public/js/widget.min.js` - Minified widget JavaScript
- `public/js/owl.carousel.min.js` - Minified Owl Carousel JavaScript (MIT License)
- `languages/ra-widgets-bundle.pot` - Translation template

### Key Directories

- `widgets/` - All widget definitions
  - Each widget in `widgets/{slug}/` with matching PHP filename (e.g., `rawb-button/rawb-button.php`)
  - `widgets/rawb-button/` includes three LESS styles: `default.less`, `flat.less`, `wire.less`
- `lib/misc.php` - Helper functions (like `rawb_thumb_sizes()`)
- `public/scss/widget.scss` - Main SCSS entry point using Bourbon, Neat, and Owl Carousel

### Source Locations

- **Owl Carousel**: https://github.com/OwlCarousel2/OwlCarousel2 (MIT License, minified in public/js/owl.carousel.min.js)
- **Bourbon & Neat**: https://github.com/kaf/libsass-bourbon, https://github.com/kaf/libsass-neat (in node_modules)

### Getting Started

1. Install dependencies: `npm install`
2. Build the plugin: `gulp`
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
