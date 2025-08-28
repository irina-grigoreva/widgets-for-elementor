<?php
/**
 * Plugin Mod.
 * Function to work similar to get and set theme_mod.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_core_get_plugin_mod' ) ) {
	/**
	 * A function that works similar to "get_theme_mod" but for this plugin.
	 *
	 * @param string $key Named key to get.
	 * @param mixed  $default_value Optional default value.
	 * @return mixed
	 */
	function heartland_core_get_plugin_mod( $key, $default_value = '' ) {
		$option_key = '_heartland_core_options';
		$found      = null;

		$cached = wp_cache_get( $key, $option_key, false, $found );

		if ( (bool) $found ) {
			return $cached;
		}

		$options = get_option( $option_key );

		if ( isset( $options[ $key ] ) ) {
			$value = apply_filters( 'heartland_core_get_plugin_mod_' . $key, $options[ $key ] );
			wp_cache_set( $key, $value, $option_key );

			return $value;
		}

		return $default_value;
	}
}

if ( ! function_exists( 'heartland_core_set_plugin_mod' ) ) {
	/**
	 * A function that works similar to "set_theme_mod" but for this plugin.
	 *
	 * @param string $key Named key.
	 * @param mixed  $value Data value to set.
	 * @return void
	 */
	function heartland_core_set_plugin_mod( $key, $value ) {
		$option_key = '_heartland_core_options';
		$options    = get_option( $option_key );

		if ( ! is_array( $options ) ) {
			$options = array();
		}

		$options[ $key ] = apply_filters( 'heartland_core_set_plugin_mod_' . $key, $value );

		update_option( $option_key, $options );
		wp_cache_set( $key, $value, $option_key );
	}
}
