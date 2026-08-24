<?php
/**
 * Widget Name: RA Image Carousel
 * Description: Image carousel widget
 * Author: Rotsen Mark Acob
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class RAWB_Image_Carousel_Widget
 *
 * @package RA_Widgets_Bundle
 */
class RAWB_Image_Carousel_Widget extends SiteOrigin_Widget {
	/**
	 * RAWB_Image_Carousel_Widget constructor.
	 */
	public function __construct() {
		parent::__construct(
			'rawb-image-carousel',
			__( 'RA Image Carousel', 'ra-widgets-bundle' ),
			array(
				'description' => __( 'Image carousel widget', 'ra-widgets-bundle' ),
			),
			array(),
			array(
				'images' => array(
					'type' => 'repeater',
					'label' => __( 'Images', 'ra-widgets-bundle' ),
					'fields' => array(
						'image' => array(
							'type' => 'media',
							'library' => 'image',
							'label' => __( 'Image', 'ra-widgets-bundle' ),
						),
						'caption' => array(
							'type' => 'text',
							'label' => __( 'Caption', 'ra-widgets-bundle' ),
						),
						'link' => array(
							'type'  => 'link',
							'label' => __( 'Link', 'ra-widgets-bundle' ),
						),
					),
				),
				'autoplay' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Autoplay', 'ra-widgets-bundle' ),
					'default' => true,
				),
				'speed' => array(
					'type'    => 'number',
					'label'   => __( 'Autoplay speed', 'ra-widgets-bundle' ),
					'default' => 3000,
				),
				'slides' => array(
					'type'    => 'number',
					'label'   => __( 'Slides per view', 'ra-widgets-bundle' ),
					'default' => 1,
				),
				'navigation' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Navigation arrows', 'ra-widgets-bundle' ),
					'default' => false,
				),
				'pagination' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Pagination dots', 'ra-widgets-bundle' ),
					'default' => false,
				),
				'loop' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Loop', 'ra-widgets-bundle' ),
					'default' => false,
				),
				'lazyload' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Lazy load images', 'ra-widgets-bundle' ),
					'default' => false,
				),
				'center' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Center slides', 'ra-widgets-bundle' ),
					'default' => false,
				),
				'margin' => array(
					'type'    => 'number',
					'label'   => __( 'Slide margin', 'ra-widgets-bundle' ),
					'default' => 0,
				),
				'duration' => array(
					'type'    => 'number',
					'label'   => __( 'Transition speed', 'ra-widgets-bundle' ),
					'default' => 250,
				),
				'slides_mobile' => array(
					'type'    => 'number',
					'label'   => __( 'Slides mobile', 'ra-widgets-bundle' ),
					'default' => 1,
				),
				'slides_tablet' => array(
					'type'    => 'number',
					'label'   => __( 'Slides tablet', 'ra-widgets-bundle' ),
					'default' => 1,
				),
				'size' => array(
					'type'    => 'select',
					'label'   => __( 'Image size', 'ra-widgets-bundle' ),
					'options' => rawb_thumb_sizes(),
					'default' => 'full',
				),
				'class' => array(
					'type'  => 'text',
					'label' => __( 'Class', 'ra-widgets-bundle' ),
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
		wp_enqueue_style( 'rawb-swiper-css' );
		wp_enqueue_script( 'rawb-widgets-js' );
	}

	/**
	 * Get template variables.
	 *
	 * @param array $instance Widget instance.
	 * @param array $args Widget args.
	 * @return array
	 */
	public function get_template_variables( $instance, $args ) {
		return array(
			'images'         => isset( $instance['images'] ) ? $instance['images'] : array(),
			'autoplay'       => isset( $instance['autoplay'] ) ? (bool) $instance['autoplay'] : true,
			'speed'          => isset( $instance['speed'] ) ? (int) $instance['speed'] : 3000,
			'slides'         => isset( $instance['slides'] ) ? (int) $instance['slides'] : 1,
			'navigation'     => isset( $instance['navigation'] ) ? (bool) $instance['navigation'] : false,
			'pagination'     => isset( $instance['pagination'] ) ? (bool) $instance['pagination'] : false,
			'loop'           => isset( $instance['loop'] ) ? (bool) $instance['loop'] : false,
			'lazyload'       => isset( $instance['lazyload'] ) ? (bool) $instance['lazyload'] : false,
			'center'         => isset( $instance['center'] ) ? (bool) $instance['center'] : false,
			'margin'         => isset( $instance['margin'] ) ? (int) $instance['margin'] : 0,
			'duration'       => isset( $instance['duration'] ) ? (int) $instance['duration'] : 250,
			'slides_mobile'  => isset( $instance['slides_mobile'] ) ? (int) $instance['slides_mobile'] : 1,
			'slides_tablet'  => isset( $instance['slides_tablet'] ) ? (int) $instance['slides_tablet'] : 1,
			'size'           => isset( $instance['size'] ) ? $instance['size'] : 'full',
			'class'          => isset( $instance['class'] ) ? $instance['class'] : '',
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

siteorigin_widget_register( 'rawb-image-carousel', __FILE__, 'RAWB_Image_Carousel_Widget' );
