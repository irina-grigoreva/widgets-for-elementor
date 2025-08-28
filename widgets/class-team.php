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
class Team extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_team';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Team', 'heartland' );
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
		return array( 'heartland', 'team' );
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
				'label' => esc_html__( 'Team member cards', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'heartland' ),
				'default' => __( 'Our Team', 'heartland' ),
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
			'card_foto',
			array(
				'label' => esc_html__( 'Foto', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater->add_control(
			'card_name',
			array(
				'label' => esc_html__( 'Name', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$repeater->add_control(
			'card_bio',
			array(
				'label' => esc_html__( 'Bio', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'team',
			array(
				'label'       => esc_html__( 'Team member card', 'heartland' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'card_foto' => array(
							'url' => get_template_directory_uri() . '/assets/images/placeholder-img.png',
						),
						'card_name' => esc_html__( 'Theresa Webb', 'heartland' ),
						'card_bio'  => esc_html__( 'Marketing Coordinator', 'heartland' ),
					),
					array(
						'card_foto' => array(
							'url' => get_template_directory_uri() . '/assets/images/placeholder-img.png',
						),
						'card_name' => esc_html__( 'Theresa Webb', 'heartland' ),
						'card_bio'  => esc_html__( 'Marketing Coordinator', 'heartland' ),
					),
					array(
						'card_foto' => array(
							'url' => get_template_directory_uri() . '/assets/images/placeholder-img.png',
						),
						'card_name' => esc_html__( 'Theresa Webb', 'heartland' ),
						'card_bio'  => esc_html__( 'Marketing Coordinator', 'heartland' ),
					),
					array(
						'card_foto' => array(
							'url' => get_template_directory_uri() . '/assets/images/placeholder-img.png',
						),
						'card_name' => esc_html__( 'Theresa Webb', 'heartland' ),
						'card_bio'  => esc_html__( 'Marketing Coordinator', 'heartland' ),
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
		$team        = $this->get_settings_for_display( 'team' );

		get_template_part(
			'template-parts/team',
			null,
			array(
				'title'       => $title,
				'description' => $description,
				'team'        => $team,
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
			'template-parts/team',
			null,
			array(
				'title'       => '{{ settings.title }}',
				'description' => '{{ settings.description }}',
				'team'        => '{{ settings.team }}',
			)
		);
	}
}
