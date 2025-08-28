<?php
/**
 * Elementor Projects Widget.
 *
 * @package Heartland
 */

namespace Heartland_Core;

/**
 * Projects Widget.
 */
class Projects extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_projects';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Projects', 'heartland' );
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
		return array( 'heartland', 'projects' );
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
				'label' => esc_html__( 'Featured Projects', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'heartland' ),
				'label_block' => true,
				'default'     => esc_html__( 'Featured Projects', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array(
					'active' => false,
				),
			)
		);

		$projects         = get_posts( 'post_type=project&post_status=publish&numberposts=99orderby=title&order=ASC' );
		$project_options  = array();
		$default_projects = apply_filters( 'heartland_core_projects_widget_default_projects', array() );

		foreach ( $projects as $project ) {
			$project_options[ $project->ID ] = html_entity_decode( get_the_title( $project ) );
		}

		$this->add_control(
			'projects',
			array(
				'label'       => esc_html__( 'Projects', 'heartland' ),
				'label_block' => true,
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $project_options,
				'default'     => $default_projects,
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
		$projects = $this->get_settings_for_display( 'projects' );

		get_template_part(
			'template-parts/projects',
			null,
			array(
				'title'    => $title,
				'projects' => $projects,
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
			'heartland_core_before_project',
			function () {
				?>
				<# if (settings.projects.includes('<?php the_ID(); ?>')) { #>
				<?php
			}
		);

		add_filter(
			'heartland_core_after_project',
			function () {
				echo '<# } #>';
			}
		);

		get_template_part(
			'template-parts/projects',
			null,
			array(
				'title' => '{{ settings.title }}',
			)
		);
	}
}
