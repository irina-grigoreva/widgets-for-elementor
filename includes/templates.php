<?php
/**
 * Template overrides and hooks.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_add_plugin_path' ) ) {
	/**
	 * Adds the plugin's template-parts to the get_template_part function.
	 *
	 * @param string   $slug      The slug name for the generic template.
	 * @param string   $name      The name of the specialized template or an empty
	 *                            string if there is none.
	 * @param string[] $templates Array of template files to search for, in order.
	 * @param array    $args      Additional arguments passed to the template.
	 */
	function heartland_core_template_add_plugin_path( $slug, $name, $templates, $args ) {
		if ( locate_template( $templates, false, false, $args ) ) {
			return;
		}

		foreach ( $templates as $template ) {
			$path = heartland_core_plugin_dir() . '/' . $template;

			if ( file_exists( $path ) ) {
				load_template( $path, false, $args );
				break;
			}
		}
	}
}

add_action( 'get_template_part', 'heartland_core_template_add_plugin_path', 10, 4 );
