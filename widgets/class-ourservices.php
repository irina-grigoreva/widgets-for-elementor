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
class OurServices extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_our_services';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Our Services', 'heartland' );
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
		return array( 'heartland', 'our services', 'services' );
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
				'label' => esc_html__( 'Our Services', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'Our Services', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'ai'      => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'excerpt',
			array(
				'label'       => esc_html__( 'Excerpt', 'heartland' ),
				'label_block' => true,
				'default'     => __( 'Our firm provides a range of specialized commercial landscape maintenance services, including:', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'link_href',
			array(
				'label'   => esc_html__( 'Button link', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'ai'      => array(
					'active' => false,
				),
				'default' => esc_html__( '/', 'heartland' ),
			)
		);

		// Repeater for stats items.
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'item_icon',
			array(
				'label'   => esc_html__( 'Item Icon', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'item_title',
			array(
				'label'   => esc_html__( 'Item Title', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '50+', 'heartland' ),
			)
		);

		$repeater->add_control(
			'item_description',
			array(
				'label'   => esc_html__( 'Item Description', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Short Description', 'heartland' ),
			)
		);

		$this->add_control(
			'services',
			array(
				'label'       => esc_html__( 'Services', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/icon-park-outline_success.svg',
						),
						'item_title'       => esc_html__( 'Service Name', 'heartland' ),
						'item_description' => esc_html__( 'Porem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/icon-park-outline_success.svg',
						),
						'item_title'       => esc_html__( 'Service Name', 'heartland' ),
						'item_description' => esc_html__( 'Porem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/icon-park-outline_success.svg',
						),
						'item_title'       => esc_html__( 'Service Name', 'heartland' ),
						'item_description' => esc_html__( 'Porem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/icon-park-outline_success.svg',
						),
						'item_title'       => esc_html__( 'Service Name', 'heartland' ),
						'item_description' => esc_html__( 'Porem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/icon-park-outline_success.svg',
						),
						'item_title'       => esc_html__( 'Service Name', 'heartland' ),
						'item_description' => esc_html__( 'Porem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.', 'heartland' ),
					),
					array(
						'item_icon'        => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/icon-park-outline_success.svg',
						),
						'item_title'       => esc_html__( 'Service Name', 'heartland' ),
						'item_description' => esc_html__( 'Porem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.', 'heartland' ),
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
		$title    = $this->get_settings_for_display( 'title' );
		$excerpt  = $this->get_settings_for_display( 'excerpt' );
		$href     = $this->get_settings_for_display( 'link_href' );
		$services = $this->get_settings_for_display( 'services' );

		get_template_part(
			'template-parts/our-services',
			null,
			array(
				'title'     => $title,
				'excerpt'   => $excerpt,
				'link_href' => $href,
				'services'  => $services,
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
			'template-parts/our-services',
			null,
			array(
				'title'     => '{{ settings.title }}',
				'excerpt'   => '{{ settings.excerpt }}',
				'link_href' => '{{ settings.link_href }}',
				'services'  => '{{ settings.services }}',
			)
		);
	}
}
