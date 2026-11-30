<?php
/**
 * Misc helper functions.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get an array of registered image sizes.
 *
 * @return array
 */
function rawb_thumb_sizes() {
	global $_wp_additional_image_sizes;

	$sizes = array(
		'full' => __( 'Full', 'ra-widgets-bundle' ),
	);

	$get_intermediate_image_sizes = get_intermediate_image_sizes();

	foreach ( $get_intermediate_image_sizes as $_size ) {
		if ( in_array( $_size, array( 'thumbnail', 'medium', 'large' ), true ) ) {
			$sizes[ $_size ] = ucwords( str_replace( '_', ' ', $_size ) ); // translators: image size name.
		} elseif ( isset( $_wp_additional_image_sizes[ $_size ] ) ) {
			$sizes[ $_size ] = ucwords( str_replace( '_', ' ', $_size ) ); // translators: custom image size name.
		}
	}

	return $sizes;
}
