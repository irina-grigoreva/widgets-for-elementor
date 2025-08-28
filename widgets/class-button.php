<?php
/**
 * Elementor Button Widget.
 *
 * @package Heartland
 */

namespace Heartland_Core;

/**
 * Button Widget.
 */
class Button extends \Elementor\Widget_Base {
	/**
	 * Returns the base name for the widget.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'heartland_core_button';
	}

	/**
	 * Returns the public facing title for the widget.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Button', 'heartland' );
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
		return array( 'heartland', 'button' );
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
				'label' => esc_html__( 'Button', 'heartland' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Click Me', 'heartland' ),
				'ai'      => array(
					'active' => false,
				),
			)
		);

		$this->add_control(
			'href',
			array(
				'label' => esc_html__( 'Link', 'heartland' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$this->add_control(
			'variant',
			array(
				'label'   => esc_html__( 'Variant', 'heartland' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => array(
					'primary' => 'Primary',
					'neutral' => 'Neutral',
				),
				'default' => 'primary',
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
		$text    = $this->get_settings_for_display( 'text' );
		$href    = $this->get_settings_for_display( 'href' );
		$variant = $this->get_settings_for_display( 'variant' );

		$url = '';
		if ( isset( $href['url'] ) ) {
			$url = $href['url'];
		}

		get_template_part(
			'template-parts/button',
			null,
			array(
				'content'           => $text,
				'variant'           => $variant,
				'href'              => $url,
				'target'            => isset( $href['is_external'] ) && 'on' === $href['is_external'] ? '_new' : '',
				'rel'               => isset( $href['nofollow'] ) && 'on' === $href['nofollow'] ? 'nofollow' : '',
				'custom_attributes' => isset( $href['custom_attributes'] ) ? $href['custom_attributes'] : '',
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
			'heartland_core_button_render_atts',
			function () {
				return "{{{ view.getRenderAttributeString( 'button' ) }}}";
			}
		);

		?>
		<#
		const variant_classes = {
			primary: '<?php echo esc_attr( implode( ' ', heartland_core_get_button_classes_for_variant( 'primary' ) ) ); ?>',
			neutral: '<?php echo esc_attr( implode( ' ', heartland_core_get_button_classes_for_variant( 'neutral' ) ) ); ?>',
		};

		view.addRenderAttribute(
			'button',
			{
				'class': variant_classes[settings.variant],
				'href' : settings.href.url,
				'target': settings.href.is_external === 'on' ? '_new' : '',
				'rel': settings.href.nofollow === 'on' ? 'nofollow' : ''
			}
		);

		#>
		<?php
		get_template_part(
			'template-parts/button',
			null,
			array(
				'content' => '{{ settings.text }}',
				'variant' => '{{ settings.variant }}',
			)
		);
	}
}
