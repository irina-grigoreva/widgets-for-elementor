<?php
/**
 * Registers HeartLand Widget categories.
 *
 * @package Heartland
 */

if ( ! function_exists( '' ) ) {
	/**
	 * Creates the categories for the HeartLand widgets.
	 *
	 * @param Elementor\Elements_Manager $elements_manager The Elementor element manager.
	 * @return void
	 */
	function heartland_core_add_elementor_widget_categories( $elements_manager ) {
		$elements_manager->add_category(
			'heartland',
			array(
				'title' => esc_html__( 'HeartLand', 'heartland' ),
				'icon'  => 'fa fa-plug',
			)
		);

		/**
		 * Sorts the categories so that heartland comes first.
		 */
		$reorder_cats = function () {
			uksort(
				// $reorder_cats is run inside a closure on $elements_manager.
				// @phpcs:ignore PHPCompatibility.FunctionDeclarations.NewClosure.ThisFoundOutsideClass
				$this->categories,
				function ( $key_one, $key_two ) {
					if ( 'heartland' === $key_one ) {
						return -1;
					}
					if ( 'heartland' === $key_two ) {
						return 1;
					}
					return 0;
				}
			);
		};

		$reorder_cats->call( $elements_manager );
	}
}

add_action( 'elementor/elements/categories_registered', 'heartland_core_add_elementor_widget_categories', PHP_INT_MAX );
