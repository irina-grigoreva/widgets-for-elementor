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
class LogoSection extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_logo_section';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Logo Section', 'heartland' );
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
		return array( 'heartland', 'logo' );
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
				'label' => esc_html__( 'Logo Section', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'Associations and Affiliations', 'heartland' ),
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
			'logo',
			array(
				'label'   => esc_html__( 'Logo Image', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'item_title',
			array(
				'label'   => esc_html__( 'Logo Title', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Test Company', 'heartland' ),
			)
		);

		$this->add_control(
			'logos',
			array(
				'label'       => esc_html__( 'Logos', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'logo'       => array(
							'url' => get_template_directory_uri() . '/assets/images/logo-1.jpg',
						),
						'item_title' => esc_html__( 'Test Company', 'heartland' ),
					),
					array(
						'logo'       => array(
							'url' => get_template_directory_uri() . '/assets/images/placeholder-img.png',
						),
						'item_title' => esc_html__( 'Test Company', 'heartland' ),
					),
					array(
						'logo'       => array(
							'url' => get_template_directory_uri() . '/assets/images/logo-1.jpg',
						),
						'item_title' => esc_html__( 'Test Company', 'heartland' ),
					),
					array(
						'logo'       => array(
							'url' => get_template_directory_uri() . '/assets/images/placeholder-img.png',
						),
						'item_title' => esc_html__( 'Test Company', 'heartland' ),
					),
					array(
						'logo'       => array(
							'url' => get_template_directory_uri() . '/assets/images/logo-1.jpg',
						),
						'item_title' => esc_html__( 'Test Company', 'heartland' ),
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
		$title       = $this->get_settings_for_display( 'title' );
		$description = $this->get_settings_for_display( 'description' );
		$logos       = $this->get_settings_for_display( 'logos' );

		get_template_part(
			'template-parts/logo-section',
			null,
			array(
				'title'       => $title,
				'description' => $description,
				'logos'       => $logos,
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
			'template-parts/logo-section',
			null,
			array(
				'title'       => '{{ settings.title }}',
				'description' => '{{ settings.description }}',
				'items'       => '{{ settings.logos }}',
			)
		);
	}
}
