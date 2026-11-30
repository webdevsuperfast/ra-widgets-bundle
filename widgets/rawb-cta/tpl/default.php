<?php
/**
 * CTA widget template.
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<div class="cta-widget">
	<div class="cta-wrapper">
		<?php if ( ! empty( $display_image ) ) { ?>
			<div class="cta-image">
				<?php $this->sub_widget( 'RAWB_Image_Widget', $args, isset( $instance['image'] ) && is_array( $instance['image'] ) ? $instance['image'] : array() ); ?>
			</div>
		<?php } ?>
		<div class="cta-text">
			<?php
			$rawb_widget_title = isset( $title ) ? $title : '';
			unset( $title );

			if ( $rawb_widget_title ) {
				echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $rawb_widget_title ) ) . wp_kses_post( $args['after_title'] );
			}
			?>
			
			<?php
			if ( ! empty( $subtitle ) ) {
				echo '<p class="subtitle">' . wp_kses_post( $subtitle ) . '</p>';
			}
			?>

			<?php if ( ! empty( $display_content ) ) { ?>
				<?php echo wp_kses_post( $content ); ?>
			<?php } ?>
		</div>
		<?php if ( ! empty( $display_button ) ) { ?>
			<div class="cta-button">
				<?php $this->sub_widget( 'RAWB_Button_Widget', $args, isset( $instance['button'] ) && is_array( $instance['button'] ) ? $instance['button'] : array() ); ?>
			</div>
		<?php } ?>
	</div>
</div>
