<?php
/**
 * Hero template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_hero' ) ) {
	/**
	 * Output for the hero widget.
	 *
	 * @param array $args Template arguments.
	 * @return void
	 */
	function heartland_core_template_hero( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'text'       => __( 'Transforming landscapes, inspiring lives', 'heartland' ),
				'background' => plugins_url( '/assets/images/default-hero.webp', heartland_core_plugin() ),
			)
		);

		list( 'text' => $text, 'background' => $background ) = $args;
		?>
		<div class="relative flex first:pt-header-h first:-mt-header-h min-h-40 items-end bg-cover bg-left-top bg-no-repeat px-5 py-14 pt-36 md:min-h-96" style="background-image: url(<?php echo esc_attr( $background ); ?>)">
			<div class="absolute left-0 top-0 h-full w-full bg-gradient-to-tr from-black to-transparent opacity-75"></div>
			<div class="relative mt-10 mx-auto w-full max-w-screen-xl">
				<div class="ml-0 lg:max-w-screen-lg">
					<h1 class="select-none text-balance font-serif text-4xl font-medium text-white md:text-5xl lg:text-7xl">
						<?php echo wp_kses_post( $text ); ?>
					</h1>
				</div>
			</div>
		</div>

		<?php
	}
}

heartland_core_template_hero( $args );
