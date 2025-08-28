<?php
/**
 * Elementor FAQ Widget.
 *
 * @package Heartland
 */

namespace Heartland_Core;

/**
 * FAQ Widget.
 */
class FAQ extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_faq';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'FAQ', 'heartland' );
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
		return array( 'heartland', 'faq' );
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
				'label' => esc_html__( 'FAQ', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'background_image',
			array(
				'label'   => esc_html__('Background Image', 'heartland'),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => heartland_core_plugin_url() . '/assets/images/leaf.png',
				),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'FAQ', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'ai'      => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Description', 'heartland' ),
				'label_block' => true,
				'default'     => __( 'Qorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam eu turpis molestie, dictum est a, mattis tellus.', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		// Repeater for stats items.
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'title',
			array(
				'label' => esc_html__( 'Item Title', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label' => esc_html__( 'Item Description', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'FAQ', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array(
						'title'       => esc_html__( 'Question', 'heartland' ),
						'description' => wp_kses_post( 'Another example answer text can go here for a different question.', 'heartland' ),
					),
					array(
						'title'       => esc_html__( 'Question', 'heartland' ),
						'description' => wp_kses_post( 'Another example answer text can go here for a different question.', 'heartland' ),
					),
					array(
						'title'       => esc_html__( 'Question', 'heartland' ),
						'description' => wp_kses_post( 'Another example answer text can go here for a different question.', 'heartland' ),
					),
					array(
						'title'       => esc_html__( 'Question', 'heartland' ),
						'description' => wp_kses_post( 'Another example answer text can go here for a different question.', 'heartland' ),
					),
					array(
						'title'       => esc_html__( 'Question', 'heartland' ),
						'description' => wp_kses_post( 'Another example answer text can go here for a different question.', 'heartland' ),
					),
					array(
						'title'       => esc_html__( 'Question', 'heartland' ),
						'description' => wp_kses_post( 'Another example answer text can go here for a different question.', 'heartland' ),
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
		$title            = $this->get_settings_for_display( 'title' );
		$description      = $this->get_settings_for_display( 'description' );
		$items            = $this->get_settings_for_display( 'items' );
		$background_image = $this->get_settings_for_display( 'items' );

		get_template_part(
			'template-parts/faq',
			null,
			array(
				'title'            => $title,
				'description'      => $description,
				'items'            => $items,
				'background_image' => $background_image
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
			'template-parts/faq',
			null,
			array(
				'title'            => '{{ settings.title }}',
				'description'      => '{{ settings.description }}',
				'items'            => '{{ settings.items }}',
				'background_image' => '{{ settings.background_image }}',
			)
		);
	}
}
