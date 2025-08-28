<?php
/**
 * Projects Custom Post Type.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_core_projects_posttype' ) ) {
	/**
	 * Registers the Projects post type.
	 */
	function heartland_core_projects_posttype() {
		$args = array(
			'label'               => __( 'Projects', 'heartland' ),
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
				'slug'       => 'projects',
				'with_front' => true,
			),
			'query_var'           => true,
			'menu_icon'           => 'dashicons-star-filled',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields', 'excerpt', 'elementor' ),
		);

		register_post_type( 'project', $args );
	}
}

add_action( 'init', 'heartland_core_projects_posttype' );
