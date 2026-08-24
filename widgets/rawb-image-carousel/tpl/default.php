<?php
/**
 * Image carousel widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$widget_title = isset( $instance['title'] ) ? $instance['title'] : '';

if ( $widget_title ) {
	echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $widget_title ) ) . wp_kses_post( $args['after_title'] );
}

$widget_id = isset( $args['widget_id'] ) ? $args['widget_id'] : '';
$widget_id = preg_replace( '/[^0-9]/', '', $widget_id );

echo '<div class="image-carousel-widget">';

$classes = array();
$classes[] = 'rawb-image-carousel';
$classes[] = 'swiper';
if ( ! empty( $class ) ) {
	$classes[] = sanitize_html_class( $class );
}

$attr = array(
	'id'             => 'image-carousel-' . (int) $widget_id,
	'class'          => esc_attr( implode( ' ', $classes ) ),
	'data-instance'  => (int) $widget_id,
);

$attributes = array(
	'id'              => 'image-carousel-' . (int) $widget_id,
	'items'           => $slides,
	'navigation'      => $navigation ? 'true' : 'false',
	'pagination'      => $pagination ? 'true' : 'false',
	'autoplay'        => $autoplay ? 'true' : 'false',
	'smartspeed'      => $duration,
	'autoplayspeed'   => $speed,
	'lazyload'        => $lazyload ? 'true' : 'false',
	'center'          => $center ? 'true' : 'false',
	'slidesmobile'    => $slides_mobile,
	'slidestablet'    => $slides_tablet,
	'loop'            => $loop ? 'true' : 'false',
	'margin'          => $margin,
);

wp_localize_script( 'rawb-widgets-js', 'imagecarousel' . (int) $widget_id, $attributes );

if ( is_array( $images ) && ! is_wp_error( $images ) ) :
	?>
	<div
	<?php
	foreach ( $attr as $name => $value ) {
		echo esc_attr( preg_replace( '/[^a-zA-Z0-9_-]/', '', $name ) ) . '="' . esc_attr( $value ) . '" ';
	}
	?>
	>
		<div class="swiper-wrapper">
			<?php
			foreach ( $images as $image ) :
				$image_link = isset( $image['link'] ) ? ( function_exists( 'sow_esc_url' ) ? sow_esc_url( $image['link'] ) : esc_url( $image['link'] ) ) : '';
			?>
				<div class="swiper-slide">
					<?php if ( ! empty( $image_link ) ) : ?>
						<a href="<?php echo esc_url( $image_link ); ?>">
					<?php endif; ?>
					<?php
					if ( $lazyload ) {
						echo wp_get_attachment_image(
							$image['image'],
							$size,
							null,
							array(
								'class'    => 'swiper-lazy',
								'data-src' => wp_get_attachment_image_url( $image['image'], $size ),
							)
						);
						echo '<div class="swiper-lazy-preloader"></div>';
					} else {
						echo wp_get_attachment_image( $image['image'], $size );
					}
					?>
					<?php if ( ! empty( $image_link ) ) : ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="swiper-pagination"></div>
		<div class="swiper-button-prev"></div>
		<div class="swiper-button-next"></div>
	</div>
	<?php
endif;
echo '</div>';
