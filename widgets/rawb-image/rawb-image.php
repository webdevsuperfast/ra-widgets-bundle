<?php
/**
 * Widget Name: RA Image
 * Description: Simple image widget
 * Author: Rotsen Mark Acob
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class RAWB_Image_Widget
 *
 * SiteOrigin widget for images.
 */
class RAWB_Image_Widget extends SiteOrigin_Widget {
	/**
	 * RAWB_Image_Widget constructor.
	 */
	public function __construct() {
		parent::__construct(
			'rawb-image',
			__( 'RA Image', 'ra-widgets-bundle' ),
			array(
				'description' => __( 'Simple image widget', 'ra-widgets-bundle' ),
			),
			array(),
			array(
				'image' => array(
					'type' => 'media',
					'label' => __( 'Image', 'ra-widgets-bundle' ),
					'library' => 'image',
				),
				'link' => array(
					'type' => 'link',
					'label' => __( 'Link', 'ra-widgets-bundle' ),
				),
				'target' => array(
					'type'    => 'select',
					'label'   => __( 'Link target', 'ra-widgets-bundle' ),
					'default' => '_self',
					'options' => array(
						'_self'  => __( 'Self', 'ra-widgets-bundle' ),
						'_blank' => __( 'Blank', 'ra-widgets-bundle' ),
					),
				),
				'caption' => array(
					'type' => 'text',
					'label' => __( 'Caption', 'ra-widgets-bundle' ),
				),
				'size' => array(
					'type' => 'select',
					'label' => __( 'Size', 'ra-widgets-bundle' ),
					'options' => rawb_thumb_sizes(),
				),
				'alignment' => array(
					'type'    => 'select',
					'label'   => __( 'Alignment', 'ra-widgets-bundle' ),
					'default' => 'none',
					'options' => array(
						'none'   => __( 'None', 'ra-widgets-bundle' ),
						'left'   => __( 'Left', 'ra-widgets-bundle' ),
						'center' => __( 'Center', 'ra-widgets-bundle' ),
						'right'  => __( 'Right', 'ra-widgets-bundle' ),
					),
				),
				'class' => array(
					'type'  => 'text',
					'label' => __( 'Class', 'ra-widgets-bundle' ),
				),
				'alt' => array(
					'type'  => 'text',
					'label' => __( 'Alt text', 'ra-widgets-bundle' ),
				),
				'id' => array(
					'type'  => 'text',
					'label' => __( 'ID', 'ra-widgets-bundle' ),
				),
				'autop' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Paragraph wrapping', 'ra-widgets-bundle' ),
					'default' => false,
				),
				'before' => array(
					'type'  => 'text',
					'label' => __( 'Before image content', 'ra-widgets-bundle' ),
				),
				'after' => array(
					'type'  => 'text',
					'label' => __( 'After image content', 'ra-widgets-bundle' ),
				),
			),
			plugin_dir_path( __FILE__ )
		);
	}

	/**
	 * Initialize widget: enqueue assets.
	 */
	public function initialize() {
		wp_enqueue_style( 'rawb-css' );
	}

	/**
	 * Get template variables.
	 *
	 * @param array $instance Widget instance.
	 * @param array $args Widget args.
	 * @return array
	 */
	public function get_template_variables( $instance, $args ) {
		$link = isset( $instance['link'] ) ? $instance['link'] : '';
		if ( is_array( $link ) ) {
			$link = isset( $link['url'] ) ? $link['url'] : '';
		}

		return array(
			'image'     => ! empty( $instance['image'] ) ? $instance['image'] : '',
			'size'      => isset( $instance['size'] ) ? $instance['size'] : 'full',
			'url'       => $link,
			'target'    => isset( $instance['target'] ) && '_blank' === $instance['target'] ? '_blank' : '_self',
			'caption'   => isset( $instance['caption'] ) ? $instance['caption'] : '',
			'class'     => isset( $instance['class'] ) ? $instance['class'] : '',
			'alignment' => isset( $instance['alignment'] ) ? $instance['alignment'] : '',
			'alt'       => isset( $instance['alt'] ) ? $instance['alt'] : '',
			'id'        => isset( $instance['id'] ) ? $instance['id'] : '',
			'autop'     => isset( $instance['autop'] ) ? $instance['autop'] : false,
			'before'    => isset( $instance['before'] ) ? $instance['before'] : '',
			'after'     => isset( $instance['after'] ) ? $instance['after'] : '',
		);
	}

	/**
	 * Get template name.
	 *
	 * @param array $instance Widget instance.
	 * @return string
	 */
	public function get_template_name( $instance ) {
		return 'default';
	}

	/**
	 * Get style name.
	 *
	 * @param array $instance Widget instance.
	 * @return string
	 */
	public function get_style_name( $instance ) {
		return '';
	}
}

siteorigin_widget_register( 'rawb-image', __FILE__, 'RAWB_Image_Widget' );
