<?php
/**
 * Plugin Activation.
 *
 * @package Heartland
 */

/**
 * Activation functions.
 */
require_once heartland_core_plugin_dir() . '/includes/activation/hero.php';

if ( ! function_exists( 'heartland_core_plugin_activation' ) ) {
	/**
	 * Creates init data on activation.
	 */
	function heartland_core_plugin_activation() {
		do_action( 'heartland_core_activation' );

		heartland_core_set_plugin_mod( 'plugin_activated', time() );
	}
}

register_activation_hook( heartland_core_plugin(), 'heartland_core_plugin_activation' );

if ( ! function_exists( 'heartland_core_should_rewrite_rules' ) ) {
	/**
	 * Rewrite rules after activation and the post_types are declared.
	 */
	function heartland_core_should_rewrite_rules() {
		$rewritten = heartland_core_get_plugin_mod( 'rewritten' );

		if ( ! is_admin() && ! $rewritten ) {
			flush_rewrite_rules( true );

			heartland_core_set_plugin_mod( 'rewritten', time() );
		}
	}
}

add_action( 'init', 'heartland_core_should_rewrite_rules', 100 );
