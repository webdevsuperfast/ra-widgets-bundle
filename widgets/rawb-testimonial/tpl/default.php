<?php
/**
 * Testimonial widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rawb_widget_id = isset( $args['widget_id'] ) ? $args['widget_id'] : '';
$rawb_widget_id = preg_replace( '/[^0-9]/', '', $rawb_widget_id );

$rawb_classes   = array();
$rawb_classes[] = 'rawb-testimonial';
$rawb_classes[] = 'swiper';

if ( ! empty( $class ) ) {
	$rawb_classes[] = sanitize_html_class( $class );
}

$rawb_attributes = array(
	'class'         => esc_attr( implode( ' ', $rawb_classes ) ),
	'id'            => 'testimonial-' . (int) $rawb_widget_id,
	'data-instance' => (int) $rawb_widget_id,
);

$rawb_testimonial_id = 'testimonial-' . (int) $rawb_widget_id;

$rawb_vars = array(
	'id'            => $rawb_testimonial_id,
	'items'         => $slides,
	'margin'        => $margin,
	'duration'      => $duration,
	'autoplayspeed' => $speed,
	'autoplay'      => $autoplay ? 'true' : 'false',
	'navigation'    => $navigation ? 'true' : 'false',
	'pagination'    => $pagination ? 'true' : 'false',
	'autowidth'     => false,
	'lazyload'      => $lazyload ? 'true' : 'false',
	'center'        => $center ? 'true' : 'false',
	'mergefit'      => false,
	'loop'          => $loop ? 'true' : 'false',
	'slidesMobile'  => $slides_mobile,
	'slidesTablet'  => $slides_tablet,
);

$rawb_post_type = isset( $post_type ) && is_string( $post_type ) ? sanitize_key( $post_type ) : RAWB_TESTIMONIAL_POST_TYPE;

if ( ! post_type_exists( $rawb_post_type ) ) {
	$rawb_post_type = RAWB_TESTIMONIAL_POST_TYPE;
}

$rawb_post_args = array(
	'post_type'      => $rawb_post_type,
	'posts_per_page' => $numpost,
	'order'          => in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC',
	'orderby'        => $orderby,
);

$rawb_loop_query = new WP_Query( $rawb_post_args );
?>

<?php if ( $rawb_loop_query->have_posts() ) : ?>
	<?php
	wp_localize_script( 'rawb-widgets-js', 'testimonial' . (int) $rawb_widget_id, $rawb_vars );
	?>

	<div
	<?php
	foreach ( $rawb_attributes as $rawb_name => $rawb_value ) {
		printf( '%s="%s" ', esc_attr( preg_replace( '/[^a-zA-Z0-9_-]/', '', $rawb_name ) ), esc_attr( $rawb_value ) );
	}
	?>
	>
	<div class="swiper-wrapper">
	<?php
	while ( $rawb_loop_query->have_posts() ) :
		$rawb_loop_query->the_post();
		?>
		<div class="swiper-slide">
			<div class="testimonial-wrapper">
				<div class="testimonial-copy">
					<?php if ( has_post_thumbnail() ) { ?>
						<div class="testimonial-image">
							<?php
							echo get_the_post_thumbnail(
								get_the_ID(),
								$size,
								$lazyload ? array( 'loading' => 'lazy' ) : array()
							);
							if ( $lazyload ) {
								echo '<div class="swiper-lazy-preloader"></div>';
							}
							?>
						</div>
					<?php } ?>
					<div class="testimonial-content">
						<div class="content-wrap">
							<?php echo wp_kses_post( wpautop( get_the_content(), false ) ); ?>
							<?php echo '<h4>' . esc_html( apply_filters( 'rawb_testimonial_title', get_the_title(), get_the_ID() ) ) . '</h4>'; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php endwhile; ?>
	</div>
	<div class="swiper-pagination"></div>
	<div class="swiper-button-prev"></div>
	<div class="swiper-button-next"></div>
	<?php wp_reset_postdata(); ?>
	</div>
	<?php else : ?>
		<?php echo esc_html__( 'No testimonials found.', 'ra-widgets-bundle' ); ?>
	<?php endif; ?>
