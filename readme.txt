=== RA Widgets Bundle ===
Contributors: FrodoBean
Donate link: https://paypal.me/webdevsuperfast
Tags: siteorigin, siteorigin-widgets, widgets, page-builder, testimonials
Requires at least: 4.7
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: so-widgets-bundle
Stable tag: 2.2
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
* **Testimonial** - testimonial slideshow powered by [Swiper](https://swiperjs.com/), using the built-in `rawb-testimonial` post type.

= Testimonials =

The plugin registers `rawb-testimonial`. Add entries under **Testimonials > Add New** in the WordPress admin, then place the Testimonial widget. The widget's **Post type** setting can also display entries from a post type registered by another plugin.

Upgrading from 2.0? Sites with entries in the old `testimonial` post type get an admin notice offering a one-click copy into `rawb-testimonial`. Copying leaves originals and comments untouched.

== Installation ==

1. Install and activate the [SiteOrigin Widgets Bundle](https://wordpress.org/plugins/so-widgets-bundle/) plugin.
2. Install RA Widgets Bundle through **Plugins > Add New**, or upload the plugin ZIP through **Plugins > Add New > Upload Plugin**.
3. Activate RA Widgets Bundle through the **Plugins** screen.
4. Add widgets through **Appearance > Widgets**, the block editor, or the SiteOrigin Page Builder.

== Development ==

The plugin source is available on [GitHub](https://github.com/webdevsuperfast/ra-widgets-bundle).

Bundled frontend assets are built from the sources included in the plugin:

* `public/js/sources/widget.js` is bundled and minified to `public/js/widget.min.js` with esbuild.
* `public/css/widget.css` is generated with Tailwind CSS 4 and PostCSS from the widget templates.

To rebuild the assets:

```sh
npm install
npm run build
```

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

1. Image widget settings: image, link, link target, caption, size, alignment, and custom attributes.
2. Testimonial widget settings: slideshow options and testimonial query controls.
3. Headline widget settings: title, subtitle, and heading tag.
4. Call to Action widget settings: combined image and button sections.
5. Button widget settings: text, link, design, colors, and icon options.
6. Image Carousel widget settings: slides, autoplay, navigation, and layout options.

== Other Notes ==

= Credits =

* [Swiper](https://swiperjs.com/) - MIT License.
* [Tailwind CSS](https://tailwindcss.com/) - MIT License.

== Changelog ==

= 2.2 =
* Declared the SiteOrigin Widgets Bundle dependency via `Requires Plugins`.
* Limited the missing-dependency and testimonial migration notices to their relevant admin screens.
* Cleaned up plugin options on uninstall, including multisite networks.
* Removed unused legacy SCSS and image assets.
* Updated development documentation and linting for PHP 7.4+ compatibility.

= 2.1 =
* Renamed the testimonial post type to `rawb-testimonial` to avoid collisions with other plugins.
* Added an admin notice that copies legacy `testimonial` entries on request; originals stay untouched.
* Added a **Post type** setting to the Testimonial widget, defaulting to `rawb-testimonial`.
* Flush rewrite rules once on activation or upgrade.

= 2.0 =
* Replaced Owl Carousel with Swiper in the Image Carousel and Testimonial widgets.
* Rebuilt the frontend styles and scripts with Tailwind CSS 4, esbuild, and PostCSS.
* Added a link target option to the Image widget, with rel="noopener noreferrer" for new tabs.
* Registered the testimonial post type automatically.
* Hardened all widget templates with escaping, sanitization, and direct-access guards.
* Fixed widgets failing to render when saved settings were missing keys.
* Added safer defaults for Button padding, width, and template selection.
* Updated the translation template and tested up to WordPress 7.1.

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

= 2.2 =
Requires WordPress 6.5+ to enforce the plugin dependency. Uninstall now removes plugin options.

= 2.1 =
Post type renamed to `rawb-testimonial`. Existing `testimonial` entries get an opt-in copy tool in the admin.

= 2.0 =
Major release. Image Carousel and Testimonial now use Swiper, the testimonial post type is registered by the plugin, and widget markup changed. Review any custom widget templates before upgrading.

= 1.0.3 =
Removed the popup content widget and unused files.
