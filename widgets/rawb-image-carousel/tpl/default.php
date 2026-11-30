<?php
/**
 * Image carousel widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rawb_widget_title = isset( $instance['title'] ) ? $instance['title'] : '';

if ( $rawb_widget_title ) {
	echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $rawb_widget_title ) ) . wp_kses_post( $args['after_title'] );
}

$rawb_widget_id = isset( $args['widget_id'] ) ? $args['widget_id'] : '';
$rawb_widget_id = preg_replace( '/[^0-9]/', '', $rawb_widget_id );

echo '<div class="image-carousel-widget">';

$rawb_classes   = array();
$rawb_classes[] = 'rawb-image-carousel';
$rawb_classes[] = 'swiper';
if ( ! empty( $class ) ) {
	$rawb_classes[] = sanitize_html_class( $class );
}

$rawb_attr = array(
	'id'            => 'image-carousel-' . (int) $rawb_widget_id,
	'class'         => esc_attr( implode( ' ', $rawb_classes ) ),
	'data-instance' => (int) $rawb_widget_id,
);

$rawb_attributes = array(
	'id'            => 'image-carousel-' . (int) $rawb_widget_id,
	'items'         => $slides,
	'navigation'    => $navigation ? 'true' : 'false',
	'pagination'    => $pagination ? 'true' : 'false',
	'autoplay'      => $autoplay ? 'true' : 'false',
	'smartspeed'    => $duration,
	'autoplayspeed' => $speed,
	'lazyload'      => $lazyload ? 'true' : 'false',
	'center'        => $center ? 'true' : 'false',
	'slidesmobile'  => $slides_mobile,
	'slidestablet'  => $slides_tablet,
	'loop'          => $loop ? 'true' : 'false',
	'margin'        => $margin,
);

wp_localize_script( 'rawb-widgets-js', 'imagecarousel' . (int) $rawb_widget_id, $rawb_attributes );

if ( is_array( $images ) && ! is_wp_error( $images ) ) :
	?>
	<div
	<?php
	foreach ( $rawb_attr as $rawb_name => $rawb_value ) {
		echo esc_attr( preg_replace( '/[^a-zA-Z0-9_-]/', '', $rawb_name ) ) . '="' . esc_attr( $rawb_value ) . '" ';
	}
	?>
	>
		<div class="swiper-wrapper">
			<?php
			foreach ( $images as $rawb_image ) :
				if ( empty( $rawb_image['image'] ) ) {
					continue;
				}
				$rawb_image_link = isset( $rawb_image['link'] ) ? ( function_exists( 'sow_esc_url' ) ? sow_esc_url( $rawb_image['link'] ) : esc_url( $rawb_image['link'] ) ) : '';
				$rawb_image_attr = $lazyload ? array( 'loading' => 'lazy' ) : array();
				?>
				<div class="swiper-slide">
					<?php if ( ! empty( $rawb_image_link ) ) : ?>
						<a href="<?php echo esc_url( $rawb_image_link ); ?>">
					<?php endif; ?>
					<?php
					echo wp_get_attachment_image( $rawb_image['image'], $size, false, $rawb_image_attr );
					if ( $lazyload ) {
						echo '<div class="swiper-lazy-preloader"></div>';
					}
					?>
					<?php if ( ! empty( $rawb_image_link ) ) : ?>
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
