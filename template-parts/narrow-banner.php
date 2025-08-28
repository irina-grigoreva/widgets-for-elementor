<?php
/**
 * Narrow banner template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_narrow_banner' ) ) {
	/**
	 * Output for the who_where widget.
	 *
	 * @param array $args Template arguments.
	 * @return void
	 */
	function heartland_core_template_narrow_banner( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'text' => __( 'Creating landscapes for <span class="text-green-600 font-serif font-bold text-xl md:text-2xl lg:text-3xl !leading-tight block md:inline">Commercial Sites</span>', 'heartland' ),
			)
		);

		list( 'text' => $text ) = $args;
		?>

		<div>
			<div class="bg-yellow-400">
				<div class="max-w-screen-xl p-5 mx-auto w-full flex flex-col gap-5">
					<div class="text-lg md:text-2xl lg:text-3xl font-medium !leading-tight text-center">
						<?php echo wp_kses_post( $text ); ?>
					</div>
				</div>
			</div>
		</div>

		<?php
	}
}

heartland_core_template_narrow_banner( $args );
