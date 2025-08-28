<?php
/**
 * Post Project Loop template.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_project_loop_item' ) ) {
	/**
	 * Output for the post_image widget.
	 *
	 * @return void
	 */
	function heartland_core_template_project_loop_item() {
		$background_image = get_the_post_thumbnail_url( get_the_ID(), 'full' );
		?>
			<div
				class="group relative flex w-full lg:w-1/4 h-full min-h-72 md:min-h-96 lg:min-h-128 bg-cover bg-center items-end overflow-hidden rounded-md lg:hover:w-7/12 duration-300 ease-in"
				style="background-image: url('<?php echo esc_url( $background_image ); ?>');">
				<div
					class="absolute left-0 top-0 h-full w-full bg-gradient-to-bl from-gradient-1 to-gradient-2 opacity-80 lg:opacity-25 duration-300 ease-in group-hover:opacity-80 pointer-events-none"></div>
				<div
					class="relative lg:absolute w-full lg:-bottom-full p-10 text-white duration-300 ease-in group-hover:bottom-0">
					<div class="mb-10">
						<h3
							class="font-serif mb-2 text-2xl lg:text-3xl font-medium leading-tight duration-300 ease-in">
							<?php the_title(); ?>
						</h3>
						<div
							class="text-lg leading-tight duration-300 ease-in lg:opacity-0 group-hover:opacity-100">
							<?php the_excerpt(); ?>
						</div>
					</div>
				<?php
				$button_args = array(
					'href'              => esc_url( get_permalink() ),
					'icon'              => 'true',
					'content'           => __( 'Learn More', 'heartland' ),
					'variant'           => 'white',
					'custom_attributes' => 'class,select-none text-center text-xl transition inline-block rounded leading-none px-6 py-5 font-bold bg-neutral-50 text-gray-900 hover:opacity-80',
				);

				get_template_part(
					'template-parts/button',
					null,
					$button_args
				);
				?>
				</div>
			</div>
		<?php
	}
}

heartland_core_template_project_loop_item( $args );
