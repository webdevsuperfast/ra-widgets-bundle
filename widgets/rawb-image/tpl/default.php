<?php
/**
 * Image widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rawb_widget_title = isset( $title ) ? $title : '';
unset( $title );

if ( $rawb_widget_title ) {
	echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $rawb_widget_title ) ) . wp_kses_post( $args['after_title'] );
}

$rawb_classes   = array();
$rawb_classes[] = sanitize_html_class( $class );
$rawb_classes[] = 'img-responsive';
$rawb_classes[] = sanitize_html_class( $alignment );

$rawb_attributes = array();

$rawb_attributes['class'] = esc_attr( implode( ' ', $rawb_classes ) );
$rawb_attributes['alt']   = esc_attr( $alt );
if ( ! empty( $id ) ) {
	$rawb_attributes['id'] = esc_attr( $id );
}

// Link Target.
$rawb_link_target = isset( $target ) && '_blank' === $target ? '_blank' : '_self';
?>
<div class="image-widget">
	<?php echo wp_kses_post( ( ! empty( $autop ) ) ? wpautop( $before, false ) : $before ); ?>
	<?php
	if ( ! empty( $url ) ) :
		$rawb_link_attrs = array(
			'href'   => $url,
			'target' => $rawb_link_target,
			'title'  => $rawb_widget_title,
		);
		if ( '_blank' === $rawb_link_target ) {
			$rawb_link_attrs['rel'] = 'noopener noreferrer';
		}
		echo '<a';
		foreach ( $rawb_link_attrs as $rawb_name => $rawb_value ) {
			if ( 'href' === $rawb_name ) {
				$rawb_href = function_exists( 'sow_esc_url' ) ? sow_esc_url( $rawb_value ) : esc_url( $rawb_value );
				printf( ' href="%s"', esc_url( $rawb_href ) );
			} else {
				printf( ' %s="%s"', esc_attr( $rawb_name ), esc_attr( $rawb_value ) );
			}
		}
		echo '>';
	endif;
	?>
		<?php echo wp_get_attachment_image( $image, $size, null, $rawb_attributes ); ?>
	<?php
	if ( ! empty( $url ) ) {
		echo '</a>';
	}
	?>
	<?php echo wp_kses_post( ( ! empty( $autop ) ) ? wpautop( $after, false ) : $after ); ?>
</div>
