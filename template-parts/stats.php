<?php
/**
 * Stats template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_stats' ) ) {
	/**
	 * Output for the stats widget.
	 *
	 * @param array $args Template arguments.
	 * @return void
	 */
	function heartland_core_template_stats( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'text' => __( 'stats', 'heartland' ),
			)
		);

		list('text' => $text) = $args;
		?>

		<div>
			<div class="max-w-screen-xl p-5 mx-auto w-full">
				<div class="font-serif text-2xl">
					<?php echo wp_kses_post( $text ); ?>
				</div>
			</div>
		</div>

		<?php
	}
}

heartland_core_template_stats( $args );
