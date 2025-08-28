<?php
/**
 * Services template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_services' ) ) {
	/**
	 * Output for the services widget.
	 *
	 * @param array $args Template arguments.
	 * @return void
	 */
	function heartland_core_template_services( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'title'    => __( 'Creating Landscapes for Life', 'heartland' ),
				'excerpt'  => __( 'Our firm does more than maintain landscapes—we provide long-term solutions that "create landscapes for life".', 'heartland' ),
				'services' => array(),
			)
		);

		list('title' => $title, 'excerpt' => $excerpt, 'services' => $services) = $args;

		$services_query = new WP_Query(
			array(
				'post_type'   => 'service',
				'numberposts' => 99,
				'post__in'    => $services,
				'orderby'     => 'post__in',
			)
		);
		?>
		<div class="bg-gradient-to-tr from-white to-lime-200 bg-cover bg-center">
			<div class="bg-no-repeat bg-right-top" style="background-image: url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/servies-bg.png'); ">
				<div class="py-10 md:py-14 lg:py-20 w-full flex flex-col gap-y-10 md:gap-y-14 bg-contain bg-center w-full">
					<div class="max-w-screen-xl p-5 mx-auto w-full">
						<h2 class="font-serif mb-4 !leading-tight text-4xl md:text-5xl lg:text-h2 font-semibold">
							<?php echo wp_kses_post( $title ); ?>
						</h2>

						<div class="w-full md:w-4/6 lg:w-1/2 text-base md:text-lg lg:text-xl !leading-tight">
							<?php echo wp_kses_post( $excerpt ); ?>
						</div>
					</div>
					<div class="max-w-screen-xl px-5 mx-auto w-full">
						<div class="mx-0 sm:-mx-2.5">
						<?php
						ob_start();
						if ( $services_query->have_posts() ) {
							while ( $services_query->have_posts() ) {
								$services_query->the_post();

								do_action( 'heartland_core_before_service' );
								?>
	
								<div class="swiper-slide w-full sm:w-1/2" role="group" aria-roledescription="slide">
									<div class="swiper-slide-inner">
										<?php get_template_part( 'template-parts/service-loop-item', null, array() ); ?>
									</div>
								</div>
	
								<?php
								do_action( 'heartland_core_after_service' );
							}

							wp_reset_postdata();
						}
						$service_content = ob_get_clean();

						get_template_part(
							'template-parts/swiper',
							null,
							array(
								'class'   => 'heartland-widgets-service',
								'content' => $service_content,
							)
						);
						?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php

		remove_all_actions( 'heartland_core_before_service' );
		remove_all_actions( 'heartland_core_after_service' );
	}
}

heartland_core_template_services( $args );
