<?php
/**
 * One-time copy tool for legacy testimonial entries.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post statuses that count as legacy testimonial entries.
 *
 * @return string[]
 */
function rawb_testimonial_legacy_statuses() {
	return array_values( array_diff( array_keys( get_post_stati() ), array( 'trash', 'auto-draft' ) ) );
}

/**
 * Count legacy testimonial entries that can be copied.
 *
 * @return int
 */
function rawb_testimonial_legacy_count() {
	$query = new WP_Query(
		array(
			'post_type'      => 'testimonial',
			'post_status'    => rawb_testimonial_legacy_statuses(),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	return (int) $query->found_posts;
}

/**
 * Whether the legacy copy notice should be shown.
 *
 * @return bool
 */
function rawb_testimonial_can_copy_legacy() {
	if ( get_option( 'rawb_testimonials_migrated' ) ) {
		return false;
	}

	if ( post_type_exists( 'testimonial' ) ) {
		return false;
	}

	return rawb_testimonial_legacy_count() > 0;
}

/**
 * Show copy result or opt-in notice in the admin.
 */
function rawb_testimonial_migration_notices() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || ( 'plugins' !== $screen->id && RAWB_TESTIMONIAL_POST_TYPE !== $screen->post_type ) ) {
		return;
	}

	$result = get_option( 'rawb_testimonials_copy_result' );

	if ( is_array( $result ) ) {
		delete_option( 'rawb_testimonials_copy_result' );

		if ( isset( $result['skipped'] ) ) {
			echo '<div class="notice notice-warning is-dismissible"><p>';
			echo esc_html__( 'Another plugin registers the testimonial post type. No entries were copied.', 'ra-widgets-bundle' );
			echo '</p></div>';

			return;
		}

		$copied = isset( $result['copied'] ) ? absint( $result['copied'] ) : 0;

		echo '<div class="notice notice-success is-dismissible"><p>';
		echo esc_html(
			sprintf(
				/* translators: %d: number of copied testimonials */
				_n( 'Copied %d testimonial.', 'Copied %d testimonials.', $copied, 'ra-widgets-bundle' ),
				$copied
			)
		);
		echo ' ' . esc_html__( 'Original entries and comments were left untouched.', 'ra-widgets-bundle' );
		echo '</p></div>';

		return;
	}

	if ( ! rawb_testimonial_can_copy_legacy() ) {
		return;
	}

	$count = rawb_testimonial_legacy_count();
	$url   = wp_nonce_url( admin_url( 'admin-post.php?action=rawb_copy_testimonials' ), 'rawb_copy_testimonials' );

	echo '<div class="notice notice-info is-dismissible"><p>';
	echo esc_html(
		sprintf(
			/* translators: %d: number of legacy testimonials found */
			_n( 'RA Widgets Bundle now uses the rawb-testimonial post type. %d old testimonial entry was found.', 'RA Widgets Bundle now uses the rawb-testimonial post type. %d old testimonial entries were found.', $count, 'ra-widgets-bundle' ),
			$count
		)
	);
	echo ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Copy entries now', 'ra-widgets-bundle' ) . '</a>';
	echo '</p></div>';
}
add_action( 'admin_notices', 'rawb_testimonial_migration_notices' );

/**
 * Copy legacy testimonial entries into the namespaced post type.
 */
function rawb_copy_legacy_testimonials() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to copy testimonials.', 'ra-widgets-bundle' ) );
	}

	check_admin_referer( 'rawb_copy_testimonials' );

	if ( post_type_exists( 'testimonial' ) ) {
		update_option( 'rawb_testimonials_copy_result', array( 'skipped' => 1 ) );
		wp_safe_redirect( admin_url( 'edit.php?post_type=' . RAWB_TESTIMONIAL_POST_TYPE ) );
		exit;
	}

	$legacy_ids = get_posts(
		array(
			'post_type'      => 'testimonial',
			'post_status'    => rawb_testimonial_legacy_statuses(),
			'posts_per_page' => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	$copied = 0;

	foreach ( array_chunk( $legacy_ids, 20 ) as $batch ) {
		foreach ( $batch as $legacy_id ) {
			$legacy_id = (int) $legacy_id;

			$existing = get_posts(
				array(
					'post_type'      => RAWB_TESTIMONIAL_POST_TYPE,
					'post_status'    => 'any',
					'meta_key'       => '_rawb_testimonial_source_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'     => $legacy_id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'posts_per_page' => 1,
					'fields'         => 'ids',
				)
			);

			if ( ! empty( $existing ) ) {
				continue;
			}

			$legacy_post = get_post( $legacy_id );

			if ( ! $legacy_post ) {
				continue;
			}

			$new_id = wp_insert_post(
				array(
					'post_type'         => RAWB_TESTIMONIAL_POST_TYPE,
					'post_status'       => $legacy_post->post_status,
					'post_title'        => $legacy_post->post_title,
					'post_content'      => $legacy_post->post_content,
					'post_excerpt'      => $legacy_post->post_excerpt,
					'post_author'       => $legacy_post->post_author,
					'post_date'         => $legacy_post->post_date,
					'post_date_gmt'     => $legacy_post->post_date_gmt,
					'post_modified'     => $legacy_post->post_modified,
					'post_modified_gmt' => $legacy_post->post_modified_gmt,
					'post_password'     => $legacy_post->post_password,
					'post_parent'       => $legacy_post->post_parent,
					'post_name'         => $legacy_post->post_name,
					'menu_order'        => $legacy_post->menu_order,
					'comment_status'    => $legacy_post->comment_status,
					'ping_status'       => $legacy_post->ping_status,
				),
				true
			);

			if ( is_wp_error( $new_id ) || ! $new_id ) {
				continue;
			}

			foreach ( get_post_meta( $legacy_post->ID ) as $meta_key => $values ) {
				if ( in_array( $meta_key, array( '_edit_lock', '_edit_last' ), true ) ) {
					continue;
				}

				foreach ( $values as $value ) {
					add_post_meta( $new_id, $meta_key, maybe_unserialize( $value ) );
				}
			}

			foreach ( get_taxonomies( array( 'public' => true ), 'names' ) as $taxonomy ) {
				$term_ids = wp_get_post_terms( $legacy_post->ID, $taxonomy, array( 'fields' => 'ids' ) );

				if ( ! is_wp_error( $term_ids ) && ! empty( $term_ids ) ) {
					wp_set_post_terms( $new_id, $term_ids, $taxonomy );
				}
			}

			update_post_meta( $new_id, '_rawb_testimonial_source_id', $legacy_id );
			++$copied;
		}
	}

	update_option( 'rawb_testimonials_migrated', 1 );

	update_option( 'rawb_testimonials_copy_result', array( 'copied' => $copied ) );

	wp_safe_redirect( admin_url( 'edit.php?post_type=' . RAWB_TESTIMONIAL_POST_TYPE ) );
	exit;
}
add_action( 'admin_post_rawb_copy_testimonials', 'rawb_copy_legacy_testimonials' );
