<?php
/**
 * Why Choose Us template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );
?>
<section class="bg-gradient-to-tr from-green-700 to-lime-500 px-5 py-14 lg:py-20">
	<div class="mx-auto mb-10 max-w-screen-xl text-center text-lg leading-tight text-white lg:mb-16 lg:text-xl lg:leading-tight">
		<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
			<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl lg:leading-tight">
				<?php echo esc_html( $heartland_core_context['title'] ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
			<div class="mx-auto max-w-screen-sm">
				<p><?php echo esc_html( $heartland_core_context['description'] ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( ! empty( $heartland_core_context['items'] ) && is_array( $heartland_core_context['items'] ) ) : ?>
		<div class="mx-auto max-w-screen-xl items-center gap-x-5 gap-y-5 text-center lg:gap-x-10">
			<div class="swiper-wrapper-test flex justify-between flex-col gap-6 lg:flex-row">
				<?php foreach ( $heartland_core_context['items'] as $heartland_core_testimonial ) : ?>
					<?php
					$heartland_core_testimonial = heartland_core_context( $heartland_core_testimonial );
					?>
					<div class="swiper-slide-test">
						<div class="swiper-slide-inner rounded-md bg-gray-100 p-10 text-left shadow-2xl">
							<?php if ( ! empty( $heartland_core_testimonial['text'] ) ) : ?>
								<div class="mb-8 text-2xl font-medium leading-tight">
									<?php echo esc_html( $heartland_core_testimonial['text'] ); ?>
								</div>
							<?php endif; ?>
							<div class="flex items-center justify-between">
								<div class="flex items-center gap-4">
									<?php if ( ! empty( $heartland_core_testimonial['image'] ) ) : ?>
										<img src="<?php echo esc_html( $heartland_core_testimonial['image'] ); ?>" alt="<?php echo esc_html( $heartland_core_testimonial['title'] ); ?>" class="h-11 w-11 rounded-full" />
									<?php endif; ?>
									<div class="text-base leading-tight">
										<?php if ( ! empty( $heartland_core_testimonial['title'] ) ) : ?>
											<p class="mb-2 font-bold"><?php echo esc_html( $heartland_core_testimonial['title'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $heartland_core_testimonial['description'] ) ) : ?>
											<p class="font-medium"><?php echo esc_html( $heartland_core_testimonial['description'] ); ?></p>
										<?php endif; ?>
									</div>
								</div>
								<div>
									<svg class="w-32 h-6 fill-elementor-1" viewBox="0 0 128 24" xmlns="http://www.w3.org/2000/svg">
										<?php if ( 5 === $heartland_core_testimonial['number'] ) : ?>
											<path d="M12 0L14.6942 8.2918H23.4127L16.3593 13.4164L19.0534 21.7082L12 16.5836L4.94658 21.7082L7.64074 13.4164L0.587322 8.2918H9.30583L12 0Z" />
										<?php endif; ?>
										<?php if ( $heartland_core_testimonial['number'] >= 4 ) : ?>
											<path d="M38 0L40.6942 8.2918H49.4127L42.3593 13.4164L45.0534 21.7082L38 16.5836L30.9466 21.7082L33.6407 13.4164L26.5873 8.2918H35.3058L38 0Z" />
										<?php endif; ?>
										<?php if ( $heartland_core_testimonial['number'] >= 3 ) : ?>
											<path d="M64 0L66.6942 8.2918H75.4127L68.3593 13.4164L71.0534 21.7082L64 16.5836L56.9466 21.7082L59.6407 13.4164L52.5873 8.2918H61.3058L64 0Z" />
										<?php endif; ?>
										<?php if ( $heartland_core_testimonial['number'] >= 2 ) : ?>
											<path d="M90 0L92.6942 8.2918H101.413L94.3593 13.4164L97.0534 21.7082L90 16.5836L82.9466 21.7082L85.6407 13.4164L78.5873 8.2918H87.3058L90 0Z" />
										<?php endif; ?>
										<?php if ( $heartland_core_testimonial['number'] >= 1 ) : ?>
											<path d="M116 0L118.694 8.2918H127.413L120.359 13.4164L123.053 21.7082L116 16.5836L108.947 21.7082L111.641 13.4164L104.587 8.2918H113.306L116 0Z" />
										<?php endif; ?>
									</svg>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>