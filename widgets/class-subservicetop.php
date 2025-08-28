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
class SubserviceTop extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_subservice_top';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Subservice Top', 'heartland' );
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
		return array( 'heartland', 'subservice' );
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
				'label' => esc_html__( 'Subservice Top', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => get_template_directory_uri() . '/assets/images/pexels-photo.jpeg',
				),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'Ensuring Your Property Makes a Lasting Impression', 'heartland' ),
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
				'default'     => __(
					'<p class="mb-6">Qorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam eu turpis molestie, dictum est a, mattis tellus. Sed dignissim, metus nec fringilla accumsan, risus sem sollicitudin lacus, ut interdum tellus elit sed risus. Maecenas eget condimentum velit, sit amet feugiat lectus. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Praesent auctor purus luctus enim egestas, ac scelerisque ante pulvinar. Donec ut rhoncus ex. Suspendisse ac rhoncus nisl, eu tempor urna. Curabitur vel bibendum lorem.</p>
									<p>Curabitur tempor quis eros tempus lacinia. Nam bibendum pellentesque quam a convallis. Sed ut vulputate nisi. Integer in felis sed leo vestibulum venenatis. Suspendisse quis arcu sem. Aenean feugiat ex eu vestibulum vestibulum. Morbi a eleifend magna. Nam metus lacus, porttitor eu mauris a, blandit ultrices nibh. Mauris sit amet magna non ligula vestibulum eleifend. Nulla varius volutpat turpis sed lacinia. Nam eget mi in purus lobortis eleifend. Sed nec ante dictum sem condimentum ullamcorper quis venenatis nisi.</p>',
					'heartland'
				),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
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
		$title       = $this->get_settings_for_display( 'title' );
		$description = $this->get_settings_for_display( 'description' );
		$image       = $this->get_settings_for_display( 'image' );

		get_template_part(
			'template-parts/subservice-top',
			null,
			array(
				'title'       => $title,
				'description' => $description,
				'image'       => $image,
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
			'template-parts/subservice-top',
			null,
			array(
				'title'       => '{{ settings.title }}',
				'description' => '{{ settings.description }}',
				'image'       => '{{ settings.image }}',
			)
		);
	}
}
