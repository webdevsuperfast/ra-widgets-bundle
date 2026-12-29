<?php
/**
 * RA Widgets Bundle
 *
 * @package RA_Widgets_Bundle
 * @author Rotsen Mark Acob
 * @copyright Copyright (c) 2026 Rotsen Mark Acob
 * @license GPL-2.0-or-later
 *
 * Plugin Name: RA Widgets Bundle
 * Plugin URI: https://github.com/webdevsuperfast/ra-widgets-bundle
 * Description: A collection of widgets for WordPress built using the SiteOrigin Widgets API.
 * Version:    2.2
 * Requires at least: 4.7
 * Requires PHP: 7.4
 * Requires Plugins: so-widgets-bundle
 * Author:     Rotsen Mark Acob
 * Author URI: https://webdevsuperfast.github.io
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ra-widgets-bundle
 * Domain Path: /languages
 */

/**
 * RA Widgets Bundle
 *
 * Main plugin bootstrap for RA Widgets Bundle.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RAWB_VERSION', '2.2' );
define( 'RAWB_TESTIMONIAL_POST_TYPE', 'rawb-testimonial' );

require_once plugin_dir_path( __FILE__ ) . 'lib/misc.php';

if ( is_admin() ) {
	require_once plugin_dir_path( __FILE__ ) . 'lib/migration.php';
}

/**
 * Activation hook.
 */
function rawb_activate() {
	if ( ! class_exists( 'SiteOrigin_Widget' ) ) {
		deactivate_plugins( plugin_basename( __FILE__ ) );
		wp_die(
			esc_html__( 'RA Widgets Bundle requires the SiteOrigin Widgets Bundle plugin to be active.', 'ra-widgets-bundle' )
		);
	}

	rawb_register_testimonial_cpt();
	flush_rewrite_rules();
	update_option( 'rawb_version', RAWB_VERSION );
}
register_activation_hook( __FILE__, 'rawb_activate' );

/**
 * Main plugin class.
 */
class RAWB_Widgets_Bundle {
	/**
	 * RAWB_Widgets_Bundle constructor.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'rawb_enqueue_scripts' ) );
	}

	/**
	 * Register/enqueue frontend assets.
	 */
	public function rawb_enqueue_scripts() {
		if ( is_admin() ) {
			return;
		}

		wp_register_style( 'rawb-css', plugin_dir_url( __FILE__ ) . 'public/css/widget.css', array(), RAWB_VERSION );
		wp_register_style( 'rawb-swiper-css', plugin_dir_url( __FILE__ ) . 'public/css/swiper.css', array(), RAWB_VERSION );

		wp_register_script( 'rawb-widgets-js', plugin_dir_url( __FILE__ ) . 'public/js/widget.min.js', array(), RAWB_VERSION, true );
	}
}

/**
 * Register widget folder early so SiteOrigin scanner finds widgets.
 * Hook at file scope (not inside class constructor) to beat SiteOrigin's plugins_loaded scan.
 */
add_filter(
	'siteorigin_widgets_widget_folders',
	function ( $folders ) {
		$folders[] = plugin_dir_path( __FILE__ ) . 'widgets/';
		return $folders;
	}
);

/**
 * Register namespaced testimonial CPT if not already registered.
 */
function rawb_register_testimonial_cpt() {
	if ( post_type_exists( RAWB_TESTIMONIAL_POST_TYPE ) ) {
		return;
	}

	register_post_type(
		RAWB_TESTIMONIAL_POST_TYPE,
		array(
			'labels'       => array(
				'name'          => __( 'Testimonials', 'ra-widgets-bundle' ),
				'singular_name' => __( 'Testimonial', 'ra-widgets-bundle' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'rawb-testimonials' ),
		)
	);
}
add_action( 'init', 'rawb_register_testimonial_cpt' );

/**
 * Flush rewrite rules once after plugin upgrade.
 */
function rawb_maybe_upgrade() {
	$version = (string) get_option( 'rawb_version', '' );

	if ( version_compare( $version, RAWB_VERSION, '>=' ) ) {
		return;
	}

	rawb_register_testimonial_cpt();
	flush_rewrite_rules();
	update_option( 'rawb_version', RAWB_VERSION );
}
add_action( 'admin_init', 'rawb_maybe_upgrade' );

/**
 * Bootstrap on plugins_loaded to ensure SiteOrigin is available.
 */
function rawb_bootstrap() {
	if ( ! class_exists( 'SiteOrigin_Widget' ) ) {
		add_action( 'admin_notices', 'rawb_missing_dependency_notice' );
		return;
	}

	new RAWB_Widgets_Bundle();
}
add_action( 'plugins_loaded', 'rawb_bootstrap' );

/**
 * Admin notice when SiteOrigin Widgets Bundle missing.
 */
function rawb_missing_dependency_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || 'plugins' !== $screen->id ) {
		return;
	}
	?>
	<div class="notice notice-warning is-dismissible">
		<p><?php esc_html_e( 'RA Widgets Bundle requires the SiteOrigin Widgets Bundle plugin to be active.', 'ra-widgets-bundle' ); ?></p>
	</div>
	<?php
}
