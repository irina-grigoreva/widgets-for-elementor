<?php
/**
 * Post Service Loop template.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_service_loop_item' ) ) {
	/**
	 * Output for the post_image widget.
	 *
	 * @return void
	 */
	function heartland_core_template_service_loop_item() {
		$background_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
		?>
		<div class="group relative flex items-end h-full min-h-96 mx-0 sm:mx-2.5 overflow-hidden rounded-md bg-cover bg-center" style="background-image: url( '<?php echo esc_url($background_image); ?>' );">
			<div class="absolute flex max-h-fit w-full flex-col bg-gradient-to-l from-lime-500/80 to-green-700/80 px-5 text-gray-100 transition-all duration-300 ease-in-out group-hover:max-h-96 sm:px-7 xl:px-10">
				<div class="flex h-32 py-6">
					<h3 class="lg:text-h3 line-clamp-2 max-w-xl font-serif text-2xl font-medium leading-tight transition-all duration-300 ease-in md:text-3xl md:leading-tight lg:text-4xl"><?php the_title(); ?></h3>
				</div>
				<div class="-mb-64 flex h-64 flex-col justify-between py-8 transition-all duration-300 ease-in-out group-hover:mb-0">
					<div class="duration-400 line-clamp-6 max-w-3xl translate-y-8 text-lg leading-tight transition-transform ease-in-out group-hover:-translate-y-5 sm:group-hover:-translate-y-10 lg:group-hover:-translate-y-11"><?php the_excerpt(); ?></div>
					<a href="<?php echo esc_url(get_permalink()); ?>" class="group/button ml-auto flex translate-y-8 flex-nowrap items-center p-2 font-medium leading-tight transition-transform duration-500 ease-in-out group-hover:-translate-y-1 sm:group-hover:-translate-y-10 lg:group-hover:-translate-y-12">
						<span class="relative"> Learn More <span class="absolute inset-x-0 -bottom-1 h-0.5 origin-bottom-left scale-x-0 bg-gray-100 transition-transform duration-300 ease-in-out group-hover/button:scale-x-100"></span></span>
						<svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4 origin-bottom-left transition-transform duration-300 ease-in-out group-hover/button:scale-110" viewBox="0 0 14 15" fill="#F6F6F6">
							<path d="M14 1.5C14 0.947714 13.5523 0.499999 13 0.499999L4 0.5C3.44772 0.499999 3 0.947715 3 1.5C3 2.05228 3.44772 2.5 4 2.5L12 2.5L12 10.5C12 11.0523 12.4477 11.5 13 11.5C13.5523 11.5 14 11.0523 14 10.5L14 1.5ZM1.70711 14.2071L13.7071 2.20711L12.2929 0.792893L0.292893 12.7929L1.70711 14.2071Z" />
						</svg>
					</a>
				</div>
			</div>
		</div>
		<?php
	}
}

heartland_core_template_service_loop_item( $args );
