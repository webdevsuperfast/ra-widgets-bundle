<?php
/**
 * Image widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$widget_title = isset( $title ) ? $title : '';
unset( $title );

if ( $widget_title ) {
	echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $widget_title ) ) . wp_kses_post( $args['after_title'] );
}

$classes = array();
$classes[] = sanitize_html_class( $class );
$classes[] = 'img-responsive';
$classes[] = sanitize_html_class( $alignment );

$attributes = array();

 $attributes['class'] = esc_attr( implode( ' ', $classes ) );
 $attributes['alt'] = esc_attr( $alt );
if ( ! empty( $id ) ) {
	$attributes['id'] = esc_attr( $id );
}

// Link Target.
$link_target = isset( $target ) && '_blank' === $target ? '_blank' : '_self';
?>
<div class="image-widget">
	<?php echo wp_kses_post( ( ! empty( $autop ) ) ? wpautop( $before, false ) : $before ); ?>
	<?php
	if ( ! empty( $url ) ) :
		$link_attrs = array(
			'href'   => $url,
			'target' => $link_target,
			'title'  => $widget_title,
		);
		if ( '_blank' === $link_target ) {
			$link_attrs['rel'] = 'noopener noreferrer';
		}
		echo '<a';
		foreach ( $link_attrs as $name => $value ) {
			if ( 'href' === $name ) {
				$href = function_exists( 'sow_esc_url' ) ? sow_esc_url( $value ) : esc_url( $value );
				printf( ' href="%s"', esc_url( $href ) );
			} else {
				printf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
			}
		}
		echo '>';
	endif;
	?>
		<?php echo wp_get_attachment_image( $image, $size, null, $attributes ); ?>
	<?php
	if ( ! empty( $url ) ) {
		echo '</a>';
	}
	?>
	<?php echo wp_kses_post( ( ! empty( $autop ) ) ? wpautop( $after, false ) : $after ); ?>
</div>
