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
class Testimonials extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_testimonials';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Testimonials', 'heartland' );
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
		return array( 'heartland', 'testimonials' );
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
				'label' => esc_html__( 'Testimonials', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'What our customers say about us', 'heartland' ),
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
				'default'     => __( 'Our firm does more than maintain landscapes—we provide long-term solutions that "create landscapes for life".', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		// Repeater for stats items.
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'item_text',
			array(
				'label' => esc_html__( 'Text', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
			)
		);

		$repeater->add_control(
			'item_foto',
			array(
				'label' => esc_html__( 'Foto', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater->add_control(
			'item_name',
			array(
				'label' => esc_html__( 'Name', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$repeater->add_control(
			'item_bio',
			array(
				'label' => esc_html__( 'Bio', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$repeater->add_control(
			'item_stars',
			array(
				'label' => esc_html__( 'Stars', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'testimonials',
			array(
				'label'       => esc_html__( 'Testimonials', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'item_text' => esc_html__( 'A game-changer for my business. Thank you for your expertise! The guidance and strategies provided by this team have transformed my business into a thriving success.', 'heartland' ),
						'item_foto' => array(
							'url' => get_template_directory_uri() . '/assets/images/foto-2.png',
						),
						'item_name' => esc_html__( 'Esther Howard', 'heartland' ),
						'item_bio'  => esc_html__( 'Web Designer', 'heartland' ),
					),
					array(
						'item_text' => esc_html__( 'An absolute pleasure to work with. They made the process seamless. Working with this team was a seamless and enjoyable experience.', 'heartland' ),
						'item_foto' => array(
							'url' => get_template_directory_uri() . '/assets/images/foto-3.png',
						),
						'item_name' => esc_html__( 'Eleanor Pena', 'heartland' ),
						'item_bio'  => esc_html__( 'Marketing Coordinator', 'heartland' ),
					),
					array(
						'item_text' => esc_html__( 'This team knows their stuff. I\'m grateful for their guidance. The expertise and knowledge demonstrated by this team were invaluable.', 'heartland' ),
						'item_foto' => array(
							'url' => get_template_directory_uri() . '/assets/images/foto-4.png',
						),
						'item_name' => esc_html__( 'Devon Lane', 'heartland' ),
						'item_bio'  => esc_html__( 'Nursing Assistant', 'heartland' ),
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
		$title        = $this->get_settings_for_display( 'title' );
		$description  = $this->get_settings_for_display( 'description' );
		$testimonials = $this->get_settings_for_display( 'testimonials' );

		get_template_part(
			'template-parts/testimonials',
			null,
			array(
				'title'        => $title,
				'description'  => $description,
				'testimonials' => $testimonials,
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
			'template-parts/testimonials',
			null,
			array(
				'title'        => '{{ settings.title }}',
				'description'  => '{{ settings.description }}',
				'testimonials' => '{{ settings.testimonials }}',
			)
		);
	}
}
