<?php
/**
 * Video template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );

?>
<section class="bg-slate-100 px-5 py-10 md:py-14 lg:py-20">
	<div class="mx-auto max-w-screen-xl text-center">
		<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
			<h2 class="mb-4 font-serif text-4xl font-semibold !leading-tight lg:text-6xl">
				<?php echo esc_html( $heartland_core_context['title'] ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
			<div class="text-base !leading-tight md:text-lg lg:text-xl">
				<?php echo esc_html( $heartland_core_context['description'] ); ?>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context['link'] ) ) : ?>
			<div class="mx-auto mt-10 overflow-hidden rounded-md lg:w-11/12">					
				<video class="h-full w-full rounded-lg" controls>
					<source src="<?php echo esc_url( $heartland_core_context['link'] ); ?>" type="video/mp4" />
					Your browser does not support the video tag.
				</video>
			</div>
		<?php endif; ?>
	</div>
</section>
