<?php
/**
 * Widget Name: RA Testimonial
 * Description: Testimonial widget
 * Author: Rotsen Mark Acob
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build post type options for the Testimonial widget.
 *
 * @return array
 */
function rawb_testimonial_post_type_options() {
	$options = array(
		RAWB_TESTIMONIAL_POST_TYPE => __( 'Testimonials', 'ra-widgets-bundle' ),
	);

	$post_types = get_post_types( array( 'public' => true ), 'objects' );

	foreach ( $post_types as $post_type ) {
		if ( in_array( $post_type->name, array( 'attachment', 'revision', 'nav_menu_item' ), true ) ) {
			continue;
		}

		$options[ $post_type->name ] = $post_type->labels->singular_name;
	}

	return $options;
}

/**
 * Class RAWB_Testimonial_Widget
 *
 * @package RA_Widgets_Bundle
 */
class RAWB_Testimonial_Widget extends SiteOrigin_Widget {
	/**
	 * RAWB_Testimonial_Widget constructor.
	 */
	public function __construct() {
		parent::__construct(
			'rawb-testimonial',
			__( 'RA Testimonial', 'ra-widgets-bundle' ),
			array(
				'description' => __( 'Testimonial widget', 'ra-widgets-bundle' ),
			),
			array(),
			array(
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
				'autoplay' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Autoplay', 'ra-widgets-bundle' ),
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
				'post_type' => array(
					'type'    => 'select',
					'label'   => __( 'Post type', 'ra-widgets-bundle' ),
					'default' => RAWB_TESTIMONIAL_POST_TYPE,
					'options' => rawb_testimonial_post_type_options(),
				),
				'numpost' => array(
					'type'    => 'number',
					'label'   => __( 'Number of testimonials', 'ra-widgets-bundle' ),
					'default' => 5,
				),
				'order' => array(
					'type'    => 'select',
					'label'   => __( 'Order', 'ra-widgets-bundle' ),
					'default' => 'DESC',
					'options' => array(
						'ASC'  => 'ASC',
						'DESC' => 'DESC',
					),
				),
				'orderby' => array(
					'type'    => 'select',
					'label'   => __( 'Order by', 'ra-widgets-bundle' ),
					'default' => 'date',
					'options' => array(
						'date'     => __( 'Date', 'ra-widgets-bundle' ),
						'title'    => __( 'Title', 'ra-widgets-bundle' ),
						'rand'     => __( 'Random', 'ra-widgets-bundle' ),
						'modified' => __( 'Modified', 'ra-widgets-bundle' ),
					),
				),
				'size' => array(
					'type'    => 'select',
					'label'   => __( 'Image size', 'ra-widgets-bundle' ),
					'options' => rawb_thumb_sizes(),
					'default' => 'thumbnail',
				),
				'speed' => array(
					'type'    => 'number',
					'label'   => __( 'Autoplay speed', 'ra-widgets-bundle' ),
					'default' => 3000,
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
	 * Fill legacy widget instances with the current post type default.
	 *
	 * @param array $instance Widget instance.
	 * @return array
	 */
	public function modify_instance( $instance ) {
		if ( empty( $instance['post_type'] ) ) {
			$instance['post_type'] = RAWB_TESTIMONIAL_POST_TYPE;
		}

		return $instance;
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

		$post_type = isset( $instance['post_type'] ) && is_string( $instance['post_type'] ) ? $instance['post_type'] : RAWB_TESTIMONIAL_POST_TYPE;

		if ( ! array_key_exists( $post_type, rawb_testimonial_post_type_options() ) ) {
			$post_type = RAWB_TESTIMONIAL_POST_TYPE;
		}

		return array(
			'slides'         => isset( $instance['slides'] ) ? (int) $instance['slides'] : 1,
			'navigation'     => isset( $instance['navigation'] ) ? (bool) $instance['navigation'] : false,
			'pagination'     => isset( $instance['pagination'] ) ? (bool) $instance['pagination'] : false,
			'autoplay'       => isset( $instance['autoplay'] ) ? (bool) $instance['autoplay'] : false,
			'loop'           => isset( $instance['loop'] ) ? (bool) $instance['loop'] : false,
			'lazyload'       => isset( $instance['lazyload'] ) ? (bool) $instance['lazyload'] : false,
			'center'         => isset( $instance['center'] ) ? (bool) $instance['center'] : false,
			'margin'         => isset( $instance['margin'] ) ? (int) $instance['margin'] : 0,
			'duration'       => isset( $instance['duration'] ) ? (int) $instance['duration'] : 250,
			'slides_mobile'  => isset( $instance['slides_mobile'] ) ? (int) $instance['slides_mobile'] : 1,
			'slides_tablet'  => isset( $instance['slides_tablet'] ) ? (int) $instance['slides_tablet'] : 1,
			'post_type'      => $post_type,
			'numpost'        => isset( $instance['numpost'] ) ? (int) $instance['numpost'] : 5,
			'order'          => isset( $instance['order'] ) ? $instance['order'] : 'DESC',
			'orderby'        => isset( $instance['orderby'] ) ? $instance['orderby'] : 'date',
			'size'           => isset( $instance['size'] ) ? $instance['size'] : 'thumbnail',
			'speed'          => isset( $instance['speed'] ) ? (int) $instance['speed'] : 3000,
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

siteorigin_widget_register( 'rawb-testimonial', __FILE__, 'RAWB_Testimonial_Widget' );
