<?php
/**
 * Adds widget styles to the Elementor builder.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_core_elementor_styles' ) ) {
	/**
	 * Enqueues Elementor Editor Style
	 *
	 * @return void
	 */
	function heartland_core_elementor_styles() {
		if ( ! heartland_core_header_footer_experiment_active() ) {
			return;
		}

		$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		wp_enqueue_style(
			'heartland-core-editor',
			plugins_url( '/assets/css/editor' . $suffix . '.css', heartland_core_plugin() ),
			array(),
			HEARTLAND_THEME_VERSION
		);
	}
}

add_action( 'elementor/editor/after_enqueue_scripts', 'heartland_core_elementor_styles' );
add_action( 'elementor/admin/menu/after_register', 'heartland_core_elementor_styles' );
