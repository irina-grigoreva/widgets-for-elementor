<?php
/**
 * Hero Block Activation.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_activation_hero_block' ) ) {
	/**
	 * Runs on activation to copy the default image into the media library.
	 */
	function heartland_core_activation_hero_block() {
		$default_hero_image = get_posts( 'post_type=attachment&numberposts=1&name=default-hero-image&post_status=any&fields=ids' );
		if ( ! $default_hero_image ) {
			$attach_id = heartland_core_add_to_media_library( heartland_core_plugin_dir() . '/assets/images/default-hero.webp', 'default-hero-image' );
			if ( $attach_id ) {
				heartland_core_set_plugin_mod( 'default_hero_image', $attach_id );
			}
		} else {
			foreach ( $default_hero_image as $attach_id ) {
				heartland_core_set_plugin_mod( 'default_hero_image', $attach_id );
			}
		}
	}
}

add_action( 'heartland_core_activation', 'heartland_core_activation_hero_block' );
