<?php
/**
 * Admin cleanup scripts.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_core_clean_dashboard' ) ) {
	/**
	 * Removes Elementor and WP News from the dashboard.
	 */
	function heartland_core_clean_dashboard() {
		remove_meta_box( 'wpforms_reports_widget_lite', 'dashboard', 'normal' );
		remove_meta_box( 'e-dashboard-overview', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_primary', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );
	}
}

add_action( 'admin_init', 'heartland_core_clean_dashboard', PHP_INT_MAX );

if ( ! function_exists( 'heartland_core_restrict_theme_file_editing' ) ) {
	/**
	 * Sets DISALLOW_FILE_EDIT.
	 */
	function heartland_core_restrict_theme_file_editing() {
		if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
			// DISALLOW_FILE_EDIT is an internal WP constant.
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound
			define( 'DISALLOW_FILE_EDIT', true );
		}
	}
}

add_action( 'admin_init', 'heartland_core_restrict_theme_file_editing', PHP_INT_MAX );
