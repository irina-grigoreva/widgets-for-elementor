<?php
/**
 * Button classes.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_core_get_button_classes_for_variant' ) ) {
	/**
	 * Returns an array of classes for the variant argument passed.
	 *
	 * @param string $variant Name of the variant.
	 * @return string[]
	 */
	function heartland_core_get_button_classes_for_variant( $variant = 'primary' ) {
		$classes = array( 'select-none', 'text-center', 'transition-colors', 'inline-block', 'rounded', 'leading-none', 'px-6', 'py-3', 'font-bold' );

		if ( 'primary' === $variant ) {
			return array_merge( $classes, array( 'bg-elementor-1', 'text-neutral-50', 'hover:bg-neutral-50', 'hover:text-elementor-1' ) );
		}

		if ( 'neutral' === $variant ) {
			return array_merge( $classes, array( 'bg-slate-200', 'text-neutral-900', 'hover:bg-neutral-900', 'hover:text-slate-200' ) );
		}

		return $classes;
	}
}
