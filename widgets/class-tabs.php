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
class Tabs extends \Elementor\Widget_Base {

	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_tabs';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Tabs', 'heartland' );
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
		return array( 'heartland', 'tabs' );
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
				'label' => esc_html__( 'Tabs', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title_1',
			array(
				'label'   => esc_html__( 'Title tab 1', 'heartland' ),
				'default' => __( 'Why Choose Us', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'ai'      => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'excerpt_1',
			array(
				'label'       => esc_html__( 'Excerpt Tab 1', 'heartland' ),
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
			'branch',
			array(
				'label'   => esc_html__( 'Branch Title', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '', 'heartland' ),
			)
		);

		$repeater->add_control(
			'company_name',
			array(
				'label'   => esc_html__( 'Branch Name', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Branch Name', 'heartland' ),
			)
		);

		$repeater->add_control(
			'address',
			array(
				'label'   => esc_html__( 'Branch Address', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => wp_kses_post( 'Branch Address', 'heartland' ),
			)
		);

		$repeater->add_control(
			'position_x',
			array(
				'label'   => esc_html__('Position X', 'heartland'),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('', 'heartland'),
			)
		);

		$repeater->add_control(
			'position_y',
			array(
				'label'   => esc_html__('Position Y', 'heartland'),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('', 'heartland'),
			)
		);

		$this->add_control(
			'tabs_items',
			array(
				'label'       => esc_html__( 'Branch Items', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ branch }}}',
				'default'     => array(
					array(
						'branch'       => esc_html__( 'Chicagoland', 'heartland' ),
						'company_name' => esc_html__( 'Grayslake Branch – Corporate Office', 'heartland' ),
						'address'      => wp_kses_post( '31745 N. Alleghany Rd.<br> Grayslake, IL 60030', 'heartland' ),
						'position_x'   => '43.20',
						'position_y'   => '25.35',
					),
					array(
						'company_name' => esc_html__( 'Aurora Branch', 'heartland' ),
						'address'      => wp_kses_post( '1289 Aurora Avenue<br> Lane Aurora, IL 60505', 'heartland' ),
						'position_x'   => wp_kses_post( '40.40', 'heartland' ),
						'position_y'   => wp_kses_post( '34.20', 'heartland' ),
					),
					array(
						'company_name' => esc_html__( 'Chicago Branch', 'heartland' ),
						'address'      => wp_kses_post( 'Chicago, IL 60623 Illinois', 'heartland' ),
						'position_x'   => '44.83',
						'position_y'   => '41.35',
					),
					array(
						'branch'       => esc_html__( 'Kenosha County', 'heartland' ),
						'company_name' => esc_html__( 'Bristol Branch', 'heartland' ),
						'address'      => wp_kses_post( '14848 104th St.<br> Bristol WI 53142', 'heartland' ),
						'position_x'   => '50.95',
						'position_y'   => '49.90',
					),
				),
			)
		);

		$this->add_control(
			'title_2',
			array(
				'label'   => esc_html__( 'Title tab 2', 'heartland' ),
				'default' => __( 'Where Choose Us', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'ai'      => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'excerpt_2',
			array(
				'label'       => esc_html__( 'Excerpt Tab 2', 'heartland' ),
				'label_block' => true,
				'default'     => __( 'Our firm does more than maintain landscapes—we provide long-term solutions that "create landscapes for life".', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		// Repeater for stats items.
		$repeater_2 = new \Elementor\Repeater();

		$repeater_2->add_control(
			'item_icon',
			array(
				'label'   => esc_html__( 'Item Icon', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater_2->add_control(
			'item_title',
			array(
				'label'   => esc_html__( 'Branch Title', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Branch Title', 'heartland' ),
			)
		);

		$this->add_control(
			'tabs_2_items',
			array(
				'label'       => esc_html__( 'Branch Items', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater_2->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Commercial Sites', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Retail and Mixed Use Properties', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Institutional & Healthcare', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Commercial Sites', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Retail and Mixed Use Properties', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Institutional & Healthcare', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Commercial Sites', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Retail and Mixed Use Properties', 'heartland' ),
					),
					array(
						'item_image' => array(
							'url' => get_template_directory_uri() . '/assets/images/icons/tab-icon.svg',
						),
						'item_title' => esc_html__( 'Institutional & Healthcare', 'heartland' ),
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
		$title_1      = $this->get_settings_for_display( 'title_1' );
		$excerpt_1    = $this->get_settings_for_display( 'excerpt_1' );
		$title_2      = $this->get_settings_for_display( 'title_2' );
		$excerpt_2    = $this->get_settings_for_display( 'excerpt_2' );
		$tabs_items   = $this->get_settings_for_display( 'tabs_items' );
		$tabs_2_items = $this->get_settings_for_display( 'tabs_2_items' );

		get_template_part(
			'template-parts/tabs',
			null,
			array(
				'title_1'      => $title_1,
				'excerpt_1'    => $excerpt_1,
				'title_2'      => $title_2,
				'excerpt_2'    => $excerpt_2,
				'tabs_items'   => $tabs_items,
				'tabs_2_items' => $tabs_2_items,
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
			'template-parts/tabs',
			null,
			array(
				'title_1'   => '{{ settings.title_1 }}',
				'excerpt_1' => '{{ settings.excerpt_1 }}',
				'title_2'   => '{{ settings.title_2 }}',
				'excerpt_2' => '{{ settings.excerpt_2 }}',
				'list_1'    => '{{ settings.tabs_items }}',
				'list_2'    => '{{ settings.tabs_2_items }}',
			)
		);
	}
}
