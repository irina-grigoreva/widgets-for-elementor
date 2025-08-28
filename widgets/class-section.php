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
class Section extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_custom_section';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Section', 'heartland' );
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
		return array( 'heartland', 'section' );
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
			'content_section',
			array(
				'label' => __( 'Content', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'background_color',
			array(
				'label'     => esc_html__( 'Background Color', 'heartland' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .your-class' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'background_image',
			array(
				'label'        => esc_html__( 'Backgound Image', 'heartland' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'heartland' ),
				'label_off'    => esc_html__( 'Hide', 'heartland' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'inner_section',
			array(
				'label' => __( 'Inner Content', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'inner_content',
			array(
				'label'     => __( 'Inner Blocks', 'heartland' ),
				'type'      => \Elementor\Controls_Manager::RAW_HTML,
				'raw'       => __( 'Drag and drop blocks into this section in the Elementor editor.', 'heartland' ),
				'separator' => 'none',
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
		$background_color = $this->get_settings_for_display( 'background_color' );
		$background_image = $this->get_settings_for_display( 'background_image' );

		get_template_part(
			'template-parts/section',
			null,
			array(
				'background_color' => $background_color,
				'background_image' => $background_image,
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
			'template-parts/section',
			null,
			array(
				'background_color' => '{{ settings.background_color }}',
				'background_image' => '{{ settings.background_image }}',
			)
		);
	}
}
