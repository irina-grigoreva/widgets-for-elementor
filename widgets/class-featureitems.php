<?php
/**
 * Elementor Why Widget.
 *
 * @package Heartland
 */

namespace Heartland_Core;

/**
 * Why Widget.
 */
class FeatureItems extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_feature_items';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Feature Items', 'heartland' );
	}

	/**
	 * Returns the icon class name for this widget.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-code heartland-icon';
	}

	/**
	 * Returns an array of categories this widget belongs to.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'heartland' );
	}

	/**
	 * Returns an array of keywords the enduser can search on in the Elementor library.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'heartland', 'feature' );
	}

	/**
	 * Calls the parent method with false to remove the common controls.
	 *
	 * @param bool $with_common_controls To render the control with common controls.
	 */
	public function get_stack( $with_common_controls = true ) {
		return parent::get_stack( false );
	}

	/**
	 * Register content controls under content tab.
	 */
	protected function register_content_tab() {
		$this->start_controls_section(
			'section_content_text_path',
			array(
				'label' => esc_html__( 'Feature Item', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		// Repeater for stats items.
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'item_icon',
			array(
				'label'   => esc_html__( 'Item Image', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'item_title',
			array(
				'label' => esc_html__( 'Item Title', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$repeater->add_control(
			'item_description',
			array(
				'label' => esc_html__( 'Item Description', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'features',
			array(
				'label'       => esc_html__( 'Feature Items', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/feature-1.png',
						),
						'item_title'       => esc_html__( '50+', 'heartland' ),
						'item_description' => esc_html__( 'Short Description', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/feature-2.png',
						),
						'item_title'       => esc_html__( '230+', 'heartland' ),
						'item_description' => esc_html__( 'Short Description', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/feature-3.png',
						),
						'item_title'       => esc_html__( '4509', 'heartland' ),
						'item_description' => esc_html__( 'Short Description', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/feature-4.png',
						),
						'item_title'       => esc_html__( '500%', 'heartland' ),
						'item_description' => esc_html__( 'Short Description', 'heartland' ),
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register widget controls.
	 *
	 * @access protected
	 */
	protected function register_controls() {
		$this->register_content_tab();
	}

	/**
	 * Written as a PHP template that generates the frontend output.
	 *
	 * @return void
	 */
	protected function render() {
		$features = $this->get_settings_for_display( 'features' );

		get_template_part(
			'template-parts/feature-items',
			null,
			array(
				'features' => $features,
			)
		);
	}

	/**
	 * Written as a JS template that generates the preview output in the editor.
	 *
	 * @return void
	 */
	protected function content_template() {
		get_template_part(
			'template-parts/feature-items',
			null,
			array(
				'features' => '{{ settings.features }}',
			)
		);
	}
}
