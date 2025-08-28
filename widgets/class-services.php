<?php
/**
 * Elementor Services Widget.
 *
 * @package Heartland
 */

namespace Heartland_Core;

/**
 * Services Widget.
 */
class Services extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_services';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Services', 'heartland' );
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
		return array( 'heartland', 'services' );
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
	 * Returns the array of script dependencies.
	 */
	public function get_script_depends() {
		return array( 'heartland-widgets-service' );
	}

	/**
	 * Register content controls under content tab.
	 */
	protected function register_content_tab() {
		$this->start_controls_section(
			'section_content_text_path',
			array(
				'label' => esc_html__( 'Services', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'heartland' ),
				'label_block' => true,
				'default'     => __( 'Creating Landscapes for Life', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'excerpt',
			array(
				'label'       => esc_html__( 'Excerpt', 'heartland' ),
				'label_block' => true,
				'default'     => __( 'Our firm does more than maintain landscapes—we provide long-term solutions that "create landscapes for life".', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		$services         = get_posts( 'post_type=service&post_status=publish&numberposts=99orderby=title&order=ASC' );
		$service_options  = array();
		$default_services = apply_filters( 'heartland_core_services_widget_default_services', array() );

		foreach ( $services as $service ) {
			$service_options[ $service->ID ] = html_entity_decode( get_the_title( $service ) );
		}

		$this->add_control(
			'services',
			array(
				'label'       => esc_html__( 'Services', 'heartland' ),
				'label_block' => true,
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $service_options,
				'default'     => $default_services,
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
		$services = $this->get_settings_for_display( 'services' );

		get_template_part(
			'template-parts/services',
			null,
			array(
				'title'    => $title,
				'excerpt'  => $excerpt,
				'services' => $services,
			)
		);
	}

	/**
	 * Written as a JS template that generates the preview output in the editor.
	 *
	 * @return void
	 */
	protected function content_template() {
		add_filter(
			'heartland_core_before_service',
			function () {
				?>
				<# if (settings.services.includes('<?php the_ID(); ?>')) { #>
				<?php
			}
		);

		add_filter(
			'heartland_core_after_service',
			function () {
				echo '<# } #>';
			}
		);

		get_template_part(
			'template-parts/services',
			null,
			array(
				'title'   => '{{ settings.title }}',
				'excerpt' => '{{ settings.excerpt }}',
			)
		);
	}
}
