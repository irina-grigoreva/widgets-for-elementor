<?php
/**
 * Plugin Name: HeartLand Core
 * Description: Plugin adding Elementor Widgets
 * Author: Irina Grigoreva
 * Version: 0.0.1
 * Requires at least: 6.6.2
 * Tested up to: 6.6.2
 * Requires PHP: 8.0
 * License: Private
 * Text Domain: heartland
 * Tags: accessibility-ready, flexible-header, custom-menu, custom-logo, featured-images, translation-ready,
 *
 * Requires Plugins: elementor
 * Elementor tested up to: 3.24.0
 * Elementor Pro tested up to: 3.24.0
 *
 * @package Heartland
 */

if ( ! defined( 'HEARTLAND_THEME_VERSION' ) ) {
	define( 'HEARTLAND_THEME_VERSION', '0.0.1' );
}

if ( ! function_exists( 'heartland_core_plugin' ) ) {
	/**
	 * Returns the plugin file.
	 *
	 * @return string
	 */
	function heartland_core_plugin() {
		return __FILE__;
	}
}

if ( ! function_exists( 'heartland_core_plugin_dir' ) ) {
	/**
	 * Returns the plugin directory for this plugin.
	 *
	 * @return string
	 */
	function heartland_core_plugin_dir() {
		return plugin_dir_path( heartland_core_plugin() );
	}
}

if ( ! function_exists( 'heartland_core_register_widgets' ) ) {
	/**
	 * Registration for core plugin Elementor widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	function heartland_core_register_widgets( $widgets_manager ) {
		require_once heartland_core_plugin_dir() . '/widgets/class-hero.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-heropage.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-projects.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-services.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-tabs.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-why.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-button.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-narrowbanner.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-faq.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-companytop.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-listsection.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-logosection.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-subservicetop.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-team.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-testimonials.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-servesection.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-spacer.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-industries.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-ourservices.php';
		require_once heartland_core_plugin_dir() . '/widgets/class-featureitems.php';

		$widgets_manager->register( new \Heartland_Core\Hero() );
		$widgets_manager->register( new \Heartland_Core\HeroPage() );
		$widgets_manager->register( new \Heartland_Core\Projects() );
		$widgets_manager->register( new \Heartland_Core\Services() );
		$widgets_manager->register( new \Heartland_Core\Tabs() );
		$widgets_manager->register( new \Heartland_Core\Why() );
		$widgets_manager->register( new \Heartland_Core\Button() );
		$widgets_manager->register( new \Heartland_Core\NarrowBanner() );
		$widgets_manager->register( new \Heartland_Core\FAQ() );
		$widgets_manager->register( new \Heartland_Core\CompanyTop() );
		$widgets_manager->register( new \Heartland_Core\ListSection() );
		$widgets_manager->register( new \Heartland_Core\LogoSection() );
		$widgets_manager->register( new \Heartland_Core\SubserviceTop() );
		$widgets_manager->register( new \Heartland_Core\Team() );
		$widgets_manager->register( new \Heartland_Core\Testimonials() );
		$widgets_manager->register( new \Heartland_Core\ServeSection() );
		$widgets_manager->register( new \Heartland_Core\Spacer() );
		$widgets_manager->register( new \Heartland_Core\Industries() );
		$widgets_manager->register( new \Heartland_Core\OurServices() );
		$widgets_manager->register( new \Heartland_Core\FeatureItems() );

	}
}

add_action( 'elementor/widgets/register', 'heartland_core_register_widgets' );

/**
 * Core Common Functions.
 */
require_once heartland_core_plugin_dir() . '/includes/functions.php';

/**
 * Services.
 */
require_once heartland_core_plugin_dir() . '/includes/services.php';

/**
 * Industries.
 */
require_once heartland_core_plugin_dir() . '/includes/industries.php';

/**
 * Projects.
 */
require_once heartland_core_plugin_dir() . '/includes/projects.php';

/**
 * Register Elementor categories.
 */
require_once heartland_core_plugin_dir() . '/includes/widget-categories.php';

/**
 * Hook styles into the Elementor builder.
 */
require_once heartland_core_plugin_dir() . '/includes/elementor-styles.php';

/**
 * Admin cleanup scripts.
 */
require_once heartland_core_plugin_dir() . '/includes/admin-cleanup.php';

/**
 * Plugin Activation.
 */
require_once heartland_core_plugin_dir() . '/includes/plugin-activation.php';

/**
 * Image functions.
 */
require_once heartland_core_plugin_dir() . '/includes/image.php';

/**
 * Plugin Mod.
 */
require_once heartland_core_plugin_dir() . '/includes/plugin-mod.php';

/**
 * Templates.
 */
require_once heartland_core_plugin_dir() . '/includes/templates.php';

/**
 * Button classes.
 */
require_once heartland_core_plugin_dir() . '/includes/button-classes.php';
