<?php
/**
 * Button widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rawb_classes   = array();
$rawb_classes[] = 'btn';
$rawb_classes[] = 'btn-' . sanitize_html_class( $design );
$rawb_classes[] = 'icon-' . sanitize_html_class( $icon_position );

$rawb_classes[] = $class ? sanitize_html_class( $class ) : '';

$rawb_widget_id = isset( $args['widget_id'] ) ? $args['widget_id'] : '';
$rawb_widget_id = preg_replace( '/[^0-9]/', '', $rawb_widget_id );

$rawb_attributes = array();

$rawb_attributes['class']         = esc_attr( implode( ' ', $rawb_classes ) );
$rawb_attributes['target']        = esc_attr( $target );
$rawb_attributes['href']          = ( function_exists( 'sow_esc_url' ) ? sow_esc_url( $url ) : esc_url( $url ) );
$rawb_attributes['id']            = 'btn-' . (int) $rawb_widget_id;
$rawb_attributes['data-instance'] = (int) $rawb_widget_id;

if ( '_blank' === $target ) {
	$rawb_attributes['rel'] = 'noopener noreferrer';
}

if ( is_array( $attrs ) && ! is_wp_error( $attrs ) ) {
	$rawb_allowed_attr_prefixes = array( 'data-', 'aria-' );
	$rawb_allowed_attrs         = array( 'rel', 'title' );

	foreach ( $attrs as $rawb_attr ) {
		$rawb_att = isset( $rawb_attr['attribute'] ) ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $rawb_attr['attribute'] ) : '';
		$rawb_val = isset( $rawb_attr['value'] ) ? $rawb_attr['value'] : '';

		if ( ! $rawb_att ) {
			continue;
		}

		$rawb_allowed = false;
		if ( in_array( $rawb_att, $rawb_allowed_attrs, true ) ) {
			$rawb_allowed = true;
		}
		foreach ( $rawb_allowed_attr_prefixes as $rawb_prefix ) {
			if ( strpos( $rawb_att, $rawb_prefix ) === 0 ) {
				$rawb_allowed = true;
				break;
			}
		}

		if ( $rawb_allowed ) {
			$rawb_attributes[ $rawb_att ] = $rawb_val;
		}
	}
}
?>

<a 
<?php
foreach ( $rawb_attributes as $rawb_name => $rawb_value ) {
	printf( '%s="%s" ', esc_attr( preg_replace( '/[^a-zA-Z0-9_-]/', '', $rawb_name ) ), esc_attr( $rawb_value ) );
}
?>
>
	<span class="button-wrap">
			<?php
			$rawb_widget_title = isset( $title ) ? $title : '';
			unset( $title );

			if ( ! empty( $icon ) ) {
				$rawb_icon_styles = array();
				if ( ! empty( $icon_size ) ) {
					$rawb_icon_styles[] = 'font-size:' . intval( $icon_size ) . 'px';
				}
				if ( ! empty( $icon_color ) ) {
					$rawb_icon_styles[] = 'color:' . esc_attr( $icon_color );
				}

				$rawb_icon = siteorigin_widget_get_icon( $icon, $rawb_icon_styles );
				$rawb_icon = wp_kses_post( $rawb_icon );
			} else {
				$rawb_icon = '';
			}
			?>
			<?php
			switch ( $icon_position ) {
				case 'right':
					echo esc_html( $rawb_widget_title ) . wp_kses_post( $rawb_icon );
					break;
				case 'center':
					echo wp_kses_post( $rawb_icon ) . esc_html( $rawb_widget_title );
					break;
				case 'left':
				default:
					echo wp_kses_post( $rawb_icon ) . esc_html( $rawb_widget_title );
					break;
			}
			?>
	</span>
</a>
