<?php
/**
 * Uninstall handler for RA Widgets Bundle.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove plugin options for a single site.
 */
function rawb_uninstall_site() {
	delete_option( 'rawb_version' );
	delete_option( 'rawb_testimonials_migrated' );
	delete_option( 'rawb_testimonials_copy_result' );
}

if ( is_multisite() ) {
	$rawb_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $rawb_site_ids as $rawb_site_id ) {
		switch_to_blog( $rawb_site_id );
		rawb_uninstall_site();
		restore_current_blog();
	}
} else {
	rawb_uninstall_site();
}
