<?php
/**
 * Headline widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rawb_classes   = array();
$rawb_classes[] = 'headline-widget';
$rawb_classes[] = sanitize_html_class( $class );

$rawb_attributes          = array();
$rawb_attributes['class'] = esc_attr( implode( ' ', $rawb_classes ) );
?>

<div
<?php
foreach ( $rawb_attributes as $rawb_name => $rawb_value ) {
	printf( '%s="%s" ', esc_attr( preg_replace( '/[^a-zA-Z0-9_-]/', '', $rawb_name ) ), esc_attr( $rawb_value ) );
}
?>
>
	<?php
	$rawb_widget_title = isset( $title ) ? $title : '';
	if ( $rawb_widget_title ) {
		echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $rawb_widget_title ) ) . wp_kses_post( $args['after_title'] );
	}
	if ( ! empty( $subtitle ) ) {
		echo '<p class="subtitle">' . wp_kses_post( apply_filters( 'rawb_subtitle', $subtitle ) ) . '</p>';
	}
	?>
</div>
