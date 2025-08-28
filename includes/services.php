<?php
/**
 * Services Custom Post Type.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_core_services_posttype' ) ) {
	/**
	 * Registers the Services post type.
	 */
	function heartland_core_services_posttype() {
		$args = array(
			'label'               => __( 'Services', 'heartland' ),
			'description'         => '',
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'has_archive'         => false,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'delete_with_user'    => false,
			'exclude_from_search' => false,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'rewrite'             => array(
				'slug'       => 'services',
				'with_front' => true,
			),
			'query_var'           => true,
			'menu_icon'           => 'dashicons-clipboard',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields', 'excerpt', 'elementor' ),
		);

		register_post_type( 'service', $args );
	}
}

add_action( 'init', 'heartland_core_services_posttype' );

if ( ! function_exists( 'heartland_core_services_scripts' ) ) {
	/**
	 * Registers scripts used with the services.
	 *
	 * @throws \Error Missing assets.
	 */
	function heartland_core_services_scripts() {
		$dir        = heartland_core_plugin_dir() . '/assets/js';
		$suffix     = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';
		$handle     = 'heartland-widgets-service';
		$asset_path = "$dir/$handle.asset.php";
		$asset_url  = plugins_url( 'assets/js/', heartland_core_plugin() );
		if ( ! file_exists( $asset_path ) ) {
			throw new \Error( 'You need to run `npm run build` for the "heartland-core" plugin first.' );
		}

		$script_asset = require $asset_path;

		wp_register_script(
			$handle,
			"$asset_url/$handle$suffix.js",
			$script_asset['dependencies'],
			$script_asset['version'],
			false
		);
	}
}

add_action( 'wp_enqueue_scripts', 'heartland_core_services_scripts' );
