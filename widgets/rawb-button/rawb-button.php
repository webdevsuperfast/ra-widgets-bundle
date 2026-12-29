<?php
/**
 * Widget Name: RA Button
 * Description: A simple button widget.
 * Author: Rotsen Mark Acob
 * Author URI: https://rotsenacob.com
 *
 * @package RA_Widgets_Bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class RAWB_Button_Widget
 *
 * SiteOrigin widget for a customizable button.
 */
class RAWB_Button_Widget extends SiteOrigin_Widget {
	/**
	 * RAWB_Button_Widget constructor.
	 */
	public function __construct() {
		parent::__construct(
			'rawb-button',
			__( 'RA Button', 'ra-widgets-bundle' ),
			array(
				'description' => __( 'A simple button widget', 'ra-widgets-bundle' ),
			),
			array(),
			array(
				'text' => array(
					'type' => 'text',
					'label' => __( 'Button text', 'ra-widgets-bundle' ),
				),
				'class' => array(
					'type' => 'text',
					'label' => __( 'Button class', 'ra-widgets-bundle' ),
				),
				'url' => array(
					'type' => 'link',
					'label' => __( 'URL', 'ra-widgets-bundle' ),
				),
				'target' => array(
					'type' => 'select',
					'label' => __( 'Target', 'ra-widgets-bundle' ),
					'default' => '_self',
					'options' => array(
						'_self' => __( 'Self', 'ra-widgets-bundle' ),
						'_blank' => __( 'Blank', 'ra-widgets-bundle' ),
					),
				),
				'attributes' => array(
					'type' => 'repeater',
					'label' => __( 'Add Attribute', 'ra-widgets-bundle' ),
					'item_name' => __( 'Attribute', 'ra-widgets-bundle' ),
					'item_label' => array(
						'selector' => "[id*='attribute']",
						'update_event' => 'change',
						'value_method' => 'val',
					),
					'fields' => array(
						'attribute' => array(
							'type' => 'text',
							'label' => __( 'Attribute', 'ra-widgets-bundle' ),
							'default' => '',
						),
						'value' => array(
							'type' => 'text',
							'label' => __( 'Value', 'ra-widgets-bundle' ),
							'default' => '',
						),
					),
				),
				'settings' => array(
					'type' => 'section',
					'label' => __( 'Button Settings', 'ra-widgets-bundle' ),
					'hide' => true,
					'fields' => array(
						'design' => array(
							'type' => 'select',
							'label' => __( 'Design', 'ra-widgets-bundle' ),
							'options' => array(
								'flat' => __( 'Flat', 'ra-widgets-bundle' ),
								'wire' => __( 'Wire', 'ra-widgets-bundle' ),
								'rounded' => __( 'Rounded', 'ra-widgets-bundle' ),
								'none' => __( 'None', 'ra-widgets-bundle' ),
							),
							'default' => 'rounded',
						),
						'background' => array(
							'type' => 'color',
							'label' => __( 'Background color', 'ra-widgets-bundle' ),
						),
						'background_hover' => array(
							'type' => 'color',
							'label' => __( 'Background hover color', 'ra-widgets-bundle' ),
						),
						'text_size' => array(
							'type' => 'number',
							'label' => __( 'Text size', 'ra-widgets-bundle' ),
							'default' => '16',
						),
						'text_color' => array(
							'type' => 'color',
							'label' => __( 'Text color', 'ra-widgets-bundle' ),
							'default' => '#fff',
						),
						'text_hover' => array(
							'type' => 'color',
							'label' => __( 'Text hover color', 'ra-widgets-bundle' ),
							'default' => '#fff',
						),
						'border' => array(
							'type' => 'number',
							'label' => __( 'Border Size', 'ra-widgets-bundle' ),
							'default' => '1',
						),
						'border_radius' => array(
							'type' => 'number',
							'label' => __( 'Border radius', 'ra-widgets-bundle' ),
							'default' => '3',
						),
						'padding' => array(
							'type'    => 'number',
							'label'   => __( 'Top &amp; Bottom Padding', 'ra-widgets-bundle' ),
							'default' => 0,
						),
						'width' => array(
							'type'    => 'number',
							'label'   => __( 'Width', 'ra-widgets-bundle' ),
							'default' => 0,
						),
					),
				),
				'icon' => array(
					'type' => 'section',
					'label' => __( 'Icon settings', 'ra-widgets-bundle' ),
					'hide' => true,
					'fields' => array(
						'icon' => array(
							'type' => 'icon',
							'label' => __( 'Button icon', 'ra-widgets-bundle' ),
						),
						'size' => array(
							'type' => 'number',
							'label' => __( 'Icon size', 'ra-widgets-bundle' ),
							'default' => '16',
						),
						'color' => array(
							'type' => 'color',
							'label' => __( 'Color', 'ra-widgets-bundle' ),
							'default' => '#fff',
						),
						'color_hover' => array(
							'type' => 'color',
							'label' => __( 'Color hover', 'ra-widgets-bundle' ),
							'default' => '#fff',
						),
						'position' => array(
							'type' => 'select',
							'label' => __( 'Icon position', 'ra-widgets-bundle' ),
							'default' => 'left',
							'options' => array(
								'left' => __( 'Left', 'ra-widgets-bundle' ),
								'right' => __( 'Right', 'ra-widgets-bundle' ),
								'center' => __( 'Center', 'ra-widgets-bundle' ),
							),
						),
					),
				),
				'template' => array(
					'type' => 'select',
					'label' => __( 'Template', 'ra-widgets-bundle' ),
					'default' => 'default',
					'options' => array(
						'default' => __( 'Default', 'ra-widgets-bundle' ),
					),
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
		$settings = isset( $instance['settings'] ) && is_array( $instance['settings'] ) ? $instance['settings'] : array();
		$icon     = isset( $instance['icon'] ) && is_array( $instance['icon'] ) ? $instance['icon'] : array();

		$variables = array(
			'title' => isset( $instance['text'] ) ? $instance['text'] : '',
			'class' => isset( $instance['class'] ) ? $instance['class'] : '',
			'target' => isset( $instance['target'] ) ? $instance['target'] : '_self',
			'url' => isset( $instance['url'] ) ? $instance['url'] : '',
			'design' => isset( $settings['design'] ) ? $settings['design'] : 'rounded',
			'background' => isset( $settings['background'] ) ? $settings['background'] : '',
			'background_hover' => isset( $settings['background_hover'] ) ? $settings['background_hover'] : '',
			'text_color' => isset( $settings['text_color'] ) ? $settings['text_color'] : '#fff',
			'text_hover' => isset( $settings['text_hover'] ) ? $settings['text_hover'] : '#fff',
			'text_size' => isset( $settings['text_size'] ) ? $settings['text_size'] : '16',
			'border' => isset( $settings['border'] ) ? $settings['border'] : '1',
			'border_radius' => isset( $settings['border_radius'] ) ? $settings['border_radius'] : '3',
			'padding' => isset( $settings['padding'] ) ? $settings['padding'] : 0,
			'width' => isset( $settings['width'] ) ? $settings['width'] : 0,
			'icon' => isset( $icon['icon'] ) ? $icon['icon'] : '',
			'icon_size' => isset( $icon['size'] ) ? $icon['size'] : '16',
			'icon_color' => isset( $icon['color'] ) ? $icon['color'] : '#fff',
			'icon_position' => isset( $icon['position'] ) ? $icon['position'] : 'left',
			'attrs' => isset( $instance['attributes'] ) && is_array( $instance['attributes'] ) ? $instance['attributes'] : array(),
		);

		return $variables;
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
		$design = isset( $instance['settings']['design'] ) ? $instance['settings']['design'] : 'rounded';

		switch ( $design ) {
			case 'rounded':
			default:
				return 'default';
				break;
			case 'flat':
				return 'flat';
				break;
			case 'wire':
				return 'wire';
				break;
			case 'none':
				return '';
				break;
		}
	}

	/**
	 * Get LESS variables for styling.
	 *
	 * @param array $instance Widget instance.
	 * @return array
	 */
	public function get_less_variables( $instance ) {
		$settings = isset( $instance['settings'] ) && is_array( $instance['settings'] ) ? $instance['settings'] : array();
		$icon     = isset( $instance['icon'] ) && is_array( $instance['icon'] ) ? $instance['icon'] : array();

		return array(
			'background' => isset( $settings['background'] ) ? $settings['background'] : '',
			'background_hover' => isset( $settings['background_hover'] ) ? $settings['background_hover'] : '',
			'text_color' => isset( $settings['text_color'] ) ? $settings['text_color'] : '#fff',
			'text_hover' => isset( $settings['text_hover'] ) ? $settings['text_hover'] : '#fff',
			'text_size' => ( isset( $settings['text_size'] ) ? $settings['text_size'] : '16' ) . 'px',
			'border' => ( isset( $settings['border'] ) ? $settings['border'] : '1' ) . 'px',
			'border_radius' => ( isset( $settings['border_radius'] ) ? $settings['border_radius'] : '3' ) . 'px',
			'padding' => ! empty( $settings['padding'] ) ? $settings['padding'] . 'px' : '0',
			'width' => ! empty( $settings['width'] ) ? $settings['width'] . 'px' : '0',
			'icon' => isset( $icon['icon'] ) ? $icon['icon'] : '',
			'icon_size' => ( isset( $icon['size'] ) ? $icon['size'] : '16' ) . 'px',
			'icon_color' => isset( $icon['color'] ) ? $icon['color'] : '#fff',
			'icon_hover' => isset( $icon['color_hover'] ) ? $icon['color_hover'] : '#fff',
			'icon_position' => isset( $icon['position'] ) ? $icon['position'] : 'left',
		);
	}

	/**
	 * Modify instance for backwards compatibility.
	 *
	 * @param array $instance Widget instance.
	 * @return array
	 */
	public function modify_instance( $instance ) {
		if ( empty( $instance['text'] ) ) {
			if ( isset( $instance['title'] ) ) {
				$instance['text'] = $instance['title'];
			}

			unset( $instance['title'] );
		}
		return $instance;
	}
}

siteorigin_widget_register( 'rawb-button', __FILE__, 'RAWB_Button_Widget' );
