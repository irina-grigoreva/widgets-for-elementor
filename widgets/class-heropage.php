<?php
/**
 * Elementor Hero Widget.
 *
 * @package Heartland
 */

namespace Heartland_Core;

/**
 * Hero Widget.
 */
class HeroPage extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_hero_page';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Hero Page', 'heartland' );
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
		return array( 'heartland', 'hero' );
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
				'label' => esc_html__( 'Hero Page', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'heartland' ),
				'label_block' => true,
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Transforming landscapes, inspiring lives', 'heartland' ),
				'ai'          => array(
					'active' => false,
				),
			)
		);

		$default_hero_id = heartland_core_get_plugin_mod( 'default_hero_image' );
		$attachment_url  = wp_get_attachment_url( $default_hero_id );

		$this->add_control(
			'background',
			array(
				'label'       => esc_html__( 'Background', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'default'     => array(
					'id'  => $default_hero_id,
					'url' => $attachment_url ? $attachment_url : '',
				),
				'description' => sprintf(
					/* translators: 1: Width number pixel, 2: Height number pixel. */
					esc_html__( 'Suggested image dimensions: %1$s × %2$s pixels.', 'heartland' ),
					'1920',
					'1440'
				),
				'ai'          => array(
					'active' => false,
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
		$text_setting = $this->get_settings_for_display( 'text' );
		$bg_setting   = $this->get_settings_for_display( 'background' );
		$background   = plugins_url( '/assets/images/default-hero.webp', heartland_core_plugin() );

		if ( isset( $bg_setting['url'] ) ) {
			$background = $bg_setting['url'];
		}

		get_template_part(
			'template-parts/hero-page',
			null,
			array(
				'text'       => $text_setting,
				'background' => $background,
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
			'template-parts/hero-page',
			null,
			array(
				'text'       => '{{ settings.text }}',
				'background' => '{{ settings.background.url }}',
			)
		);
	}
}
