<?php
/**
 * Employee Testimonials template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );
?>
<section class="px-5 py-10 md:py-14 lg:py-20 text-white bg-gradient-to-tr from-green-700 to-lime-500">
	<div class="mx-auto max-w-screen-xl">
		<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
			<h2 class="font-serif font-semibold text-4xl lg:text-6xl !leading-tight mb-10 lg:mb-16">
				<?php echo esc_html( $heartland_core_context['title'] ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context['items'] ) && is_array( $heartland_core_context['items'] ) ) : ?>
			<div class="gap-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
				<?php
				foreach ( $heartland_core_context['items'] as $heartland_core_item ) :
					$heartland_core_video = heartland_core_context( $heartland_core_item );
					?>
					<video class="w-full bg-black rounded-md overflow-hidden" controls>
						<source src="<?php echo esc_url( $heartland_core_video['link'] ); ?>" type="video/mp4" />
						Your browser does not support the video tag.
					</video>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>