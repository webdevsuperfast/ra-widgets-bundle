=== RA Widgets Bundle ===
Contributors: FrodoBean
Donate link: https://paypal.me/webdevsuperfast
Tags: siteorigin, siteorigin-widgets, widgets, page-builder, testimonials
Requires at least: 4.7
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A collection of six widgets for the SiteOrigin Widgets API: button, call to action, headline, image, carousel, and testimonials.

== Description ==

RA Widgets Bundle adds six widgets to the [SiteOrigin Widgets Bundle](https://wordpress.org/plugins/so-widgets-bundle/): Button, Call to Action, Headline, Image, Image Carousel, and Testimonial. Styles are intentionally minimal so themes can take full control of the look and behavior, and each widget can be replaced with a custom template.

= Requirements =

* [SiteOrigin Widgets Bundle](https://wordpress.org/plugins/so-widgets-bundle/) installed and active. The widgets are not available without it.
* WordPress 4.7 or later.
* PHP 7.4 or later.

= Included Widgets =

* **Button** - link button with three predefined styles: default, flat, and wire.
* **Call to Action** - combines the Image and Button widgets in one block.
* **Headline** - headline with an optional subheadline.
* **Image** - image with optional link, caption, and alignment controls.
* **Image Carousel** - image slideshow powered by [Swiper](https://swiperjs.com/).
* **Testimonial** - testimonial slideshow powered by [Swiper](https://swiperjs.com/), using the built-in Testimonials post type.

= Testimonials =

The plugin registers a `testimonial` post type. Add entries under **Testimonials > Add New** in the WordPress admin, then place the Testimonial widget.

== Installation ==

1. Install and activate the [SiteOrigin Widgets Bundle](https://wordpress.org/plugins/so-widgets-bundle/) plugin.
2. Install RA Widgets Bundle through **Plugins > Add New**, or upload the plugin ZIP through **Plugins > Add New > Upload Plugin**.
3. Activate RA Widgets Bundle through the **Plugins** screen.
4. Add widgets through **Appearance > Widgets**, the block editor, or the SiteOrigin Page Builder.

== Frequently Asked Questions ==

= Do I need to install SiteOrigin Widgets Bundle for this to work? =

Yes. RA Widgets Bundle extends the SiteOrigin Widgets API and does nothing on its own.

= What do you mean by "Developer-friendly"? =

The plugin ships a minimal set of styles aimed at theme developers, who can restyle the widgets or replace their templates.

= Does this plugin include a CSS framework? =

Base styles are built with Tailwind CSS 4 through PostCSS. Themes can override or extend them through the widget template system.

= Can I use my own widget templates? =

Yes. Every widget renders from a template in its `tpl/` directory, and SiteOrigin Widgets Bundle lets themes override those templates. See the [SiteOrigin Widgets Bundle documentation](https://siteorigin.com/docs/widgets-bundle/) for the template override locations.

== Screenshots ==

1. Image widget settings: image, link, caption, size, alignment, and custom attributes.
2. Testimonial widget settings: slideshow options and testimonial query controls.
3. Headline widget settings: title, subtitle, and heading tag.
4. Call to Action widget settings: combined image and button sections.
5. Button widget settings: text, link, design, colors, and icon options.
6. Image Carousel widget settings: slides, autoplay, navigation, and layout options.

== Other Notes ==

= Development =

The plugin is built with Node.js:

1. `npm install` - install dependencies.
2. `npm run build` - build JavaScript with esbuild and CSS with PostCSS and Tailwind CSS 4.
3. `npm run dev` - rebuild JavaScript on change.
4. `npm run translate` - regenerate `languages/ra-widgets-bundle.pot`.

Built assets are committed to the repository: `public/css/widget.css`, `public/css/swiper.css`, and `public/js/widget.min.js`.

= Credits =

* [Swiper](https://swiperjs.com/) - MIT License.
* [Tailwind CSS](https://tailwindcss.com/) - MIT License.

Source code is available at [github.com/webdevsuperfast/ra-widgets-bundle](https://github.com/webdevsuperfast/ra-widgets-bundle).

== Changelog ==

= 1.0.3 =
* Removed the popup content widget.
* Removed unused files and bundled screenshots.

= 1.0.2 =
* Removed popup content widget.
* Removed magnific popup script.
* Moved widget form fields to constructors.
* Updated translation.
* Added default owl carousel theme.

= 1.0.1 =
* Fixed an issue with Chrome.
* Migrated the package manager to Yarn.

= 1.0 =
* First release.

== Upgrade Notice ==

= 1.0.3 =
Removed the popup content widget and unused files.
