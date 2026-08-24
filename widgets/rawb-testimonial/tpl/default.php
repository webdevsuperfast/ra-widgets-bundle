<?php
/**
 * Testimonial widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$widget_id = isset( $args['widget_id'] ) ? $args['widget_id'] : '';
$widget_id = preg_replace( '/[^0-9]/', '', $widget_id );

$classes = array();
$classes[] = 'rawb-testimonial';
$classes[] = 'swiper';

if ( ! empty( $class ) ) {
	$classes[] = sanitize_html_class( $class );
}

$attributes = array(
	'class'         => esc_attr( implode( ' ', $classes ) ),
	'id'            => 'testimonial-' . (int) $widget_id,
	'data-instance' => (int) $widget_id,
);

$testimonial_id = 'testimonial-' . (int) $widget_id;

$vars = array(
	'id'              => $testimonial_id,
	'items'           => $slides,
	'margin'          => $margin,
	'duration'        => $duration,
	'autoplayspeed'   => $speed,
	'autoplay'        => $autoplay ? 'true' : 'false',
	'navigation'      => $navigation ? 'true' : 'false',
	'pagination'      => $pagination ? 'true' : 'false',
	'autowidth'       => false,
	'lazyload'        => $lazyload ? 'true' : 'false',
	'center'          => $center ? 'true' : 'false',
	'mergefit'        => false,
	'loop'            => $loop ? 'true' : 'false',
	'slidesMobile'    => $slides_mobile,
	'slidesTablet'    => $slides_tablet,
);

$post_args = array(
	'post_type'      => 'testimonial',
	'posts_per_page' => $numpost,
	'order'          => in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC',
	'orderby'        => $orderby,
);

$loop_query = new WP_Query( $post_args );
?>

<?php if ( $loop_query->have_posts() ) : ?>
	<?php
	wp_localize_script( 'rawb-widgets-js', 'testimonial' . (int) $widget_id, $vars );
	?>

	<div
	<?php
	foreach ( $attributes as $name => $value ) {
		printf( '%s="%s" ', esc_attr( preg_replace( '/[^a-zA-Z0-9_-]/', '', $name ) ), esc_attr( $value ) );
	}
	?>
	>
	<div class="swiper-wrapper">
	<?php
	while ( $loop_query->have_posts() ) :
		$loop_query->the_post();
		?>
		<div class="swiper-slide">
			<div class="testimonial-wrapper">
				<div class="testimonial-copy">
					<?php if ( has_post_thumbnail() ) { ?>
						<div class="testimonial-image">
							<?php if ( $lazyload ) { ?>
								<?php
								echo get_the_post_thumbnail(
									get_the_ID(),
									$size,
									array(
										'class'    => 'swiper-lazy',
										'data-src' => get_the_post_thumbnail_url( get_the_ID(), $size ),
									)
								);
								?>
								<div class="swiper-lazy-preloader"></div>
							<?php } else { ?>
								<?php echo get_the_post_thumbnail( get_the_ID(), $size ); ?>
							<?php } ?>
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
