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
class ListSection extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_list_section';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'List Section', 'heartland' );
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
		return array( 'heartland', 'List', 'section' );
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
				'label' => esc_html__( 'List Section', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => get_template_directory_uri() . '/assets/images/image-22.png',
				),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'Our Awards', 'heartland' ),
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
				'default'     => __( 'In the last decade, Heartland has received MAGICouncil Awards for Excellence for our work on these properties:', 'heartland' ),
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
				'label' => esc_html__( 'Item Text', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'list',
			array(
				'label'       => esc_html__( 'Advantages', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'item_text' => esc_html__( 'Country Club Plaza - 2014 Distinction Award', 'heartland' ),
					),
					array(
						'item_text' => esc_html__( 'Corporate Woods – 2011 Grand Award', 'heartland' ),
					),
					array(
						'item_text' => esc_html__( 'Village Shalom – 2011 Distinction Award', 'heartland' ),
					),
					array(
						'item_text' => esc_html__( 'Waddell and Reed – 2008 Grand Award', 'heartland' ),
					),
					array(
						'item_text' => esc_html__( 'James B. Nutter – 2007 Grand Award', 'heartland' ),
					),
					array(
						'item_text' => esc_html__( 'Lighton Plaza – 2007 Grand Award', 'heartland' ),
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
		$image       = $this->get_settings_for_display( 'image' );
		$list        = $this->get_settings_for_display( 'list' );

		get_template_part(
			'template-parts/list-section',
			null,
			array(
				'title'       => $title,
				'description' => $description,
				'image'       => $image,
				'list'        => $list,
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
			'template-parts/list-section',
			null,
			array(
				'title'       => '{{ settings.title }}',
				'description' => '{{ settings.description }}',
				'image'       => '{{ settings.image }}',
				'list'        => '{{ settings.list }}',
			)
		);
	}
}
