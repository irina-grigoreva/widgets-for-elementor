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
class Industries extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_industries';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Industries', 'heartland' );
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
		return array( 'heartland', 'industries' );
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
				'label' => esc_html__( 'Industries', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'Industries we serve', 'heartland' ),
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
				'default'     => __( 'In the last decade, Heartland has received MAGICouncil Awards for Excellence for our work on these properties:', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		// Repeater for stats items.
		$list_1 = new \Elementor\Repeater();
		$list_2 = new \Elementor\Repeater();
		$list_3 = new \Elementor\Repeater();

		$list_1->add_control(
			'text',
			array(
				'label' => esc_html__( 'Text', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$list_2->add_control(
			'text',
			array(
				'label' => esc_html__( 'Text', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$list_3->add_control(
			'branch',
			array(
				'label' => esc_html__( 'Branch', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$list_3->add_control(
			'company_name',
			array(
				'label' => esc_html__( 'Company Name', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$list_3->add_control(
			'address',
			array(
				'label' => esc_html__( 'Address', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
			)
		);

		$this->add_control(
			'list_1',
			array(
				'label'       => esc_html__( 'Industries List 1', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $list_1->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'text' => esc_html__( 'Retail and Mixed Use Properties', 'heartland' ),
					),
					array(
						'text' => esc_html__( 'Condominium Associations', 'heartland' ),
					),
					array(
						'text' => esc_html__( 'Industrial & Corporate Campuses', 'heartland' ),
					),
					array(
						'text' => esc_html__( 'Institutional & Healthcare', 'heartland' ),
					),
					array(
						'text' => esc_html__( 'Senior Living Communities', 'heartland' ),
					),
				),
			)
		);

		$this->add_control(
			'list_2',
			array(
				'label'       => esc_html__( 'Industries List 1', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $list_2->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'text' => esc_html__( 'Commercial Sites', 'heartland' ),
					),
					array(
						'text' => esc_html__( 'Multi-Unit Rentals', 'heartland' ),
					),
					array(
						'text' => esc_html__( 'Hospitality', 'heartland' ),
					),
					array(
						'text' => esc_html__( 'Government Agencies', 'heartland' ),
					),
				),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Description', 'heartland' ),
				'label_block' => true,
				'default'     => __(
					'<p class="mb-2 text-xl font-bold leading-tight">Where We Serve</p>
								<p class="text-xl leading-tight">Proudly Serving</p>',
					'heartland'
				),
				'type'        => \Elementor\Controls_Manager::WYSIWYG,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'list_3',
			array(
				'label'       => esc_html__( 'Industries List 2', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $list_3->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'branch'       => esc_html__( 'Chicagoland', 'heartland' ),
						'company_name' => wp_kses_post( 'Grayslake Branch – Corporate Office', 'heartland' ),
						'address'      => wp_kses_post( '31745 N. Alleghany Rd. <br />Grayslake, IL 60030', 'heartland' ),
					),
					array(
						'company_name' => wp_kses_post( 'Aurora Branch', 'heartland' ),
						'address'      => wp_kses_post( '1289 Aurora Avenue <br />Lane Aurora, IL 60505', 'heartland' ),
					),
					array(
						'company_name' => wp_kses_post( 'Aurora Branch', 'heartland' ),
						'address'      => wp_kses_post( '3200 S Kolin Avenue <br />Chicago, IL 60623', 'heartland' ),
					),
					array(
						'branch'       => esc_html__( 'Kenosha County', 'heartland' ),
						'company_name' => wp_kses_post( 'Kenosha County', 'heartland' ),
						'address'      => wp_kses_post( '31745 N. Alleghany Rd. <br />Grayslake, IL 60030', 'heartland' ),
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
		$excerpt      = $this->get_settings_for_display( 'excerpt' );
		$company_name = $this->get_settings_for_display( 'company_name' );
		$list_1       = $this->get_settings_for_display( 'list_1' );
		$list_2       = $this->get_settings_for_display( 'list_2' );
		$list_3       = $this->get_settings_for_display( 'list_3' );
		$description  = $this->get_settings_for_display( 'description' );

		get_template_part(
			'template-parts/industries',
			null,
			array(
				'title'        => $title,
				'excerpt'      => $excerpt,
				'description'  => $description,
				'company_name' => $company_name,
				'list_1'       => $list_1,
				'list_2'       => $list_2,
				'list_3'       => $list_3,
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
			'template-parts/industries',
			null,
			array(
				'title'        => '{{ settings.title }}',
				'excerpt'      => '{{ settings.excerpt }}',
				'description'  => '{{ settings.description }}',
				'company_name' => '{{ settings.company_name }}',
				'list_1'       => '{{ settings.list_1 }}',
				'list_2'       => '{{ settings.list_2 }}',
				'list_3'       => '{{ settings.list_3 }}',
			)
		);
	}
}
