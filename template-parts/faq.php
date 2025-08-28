<?php
/**
 * Who and Where We Serve template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );
?>
<section class="px-5 py-14 lg:py-20 relative overflow-hidden">
	<div class="absolute right-0 top-px w-96 h-96 bg-contain scale-150 rotate-45 bg-no-repeat bg-[right_-50px_top_-120px]" style="background-image: url('<?php echo esc_url( $heartland_core_context['bg_image'] ); ?>')"></div>
	<div class="mx-auto mb-10 max-w-screen-md text-center text-lg leading-tight lg:mb-16 lg:text-xl lg:leading-tight">
		<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
			<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl">
				<?php echo esc_html( $heartland_core_context['title'] ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
			<p><?php echo esc_html( $heartland_core_context['description'] ); ?></p>
		<?php endif; ?>
	</div>
	<div class="mx-auto grid max-w-screen-xl grid-cols-1 items-start gap-x-5 gap-y-5 text-center md:grid-cols-2 lg:gap-x-10">
		<?php if ( ! empty( $heartland_core_context['items'] ) && is_array( $heartland_core_context['items'] ) ) : ?>
			<?php
			foreach ( $heartland_core_context['items'] as $heartland_core_item ) :
				$heartland_core_service = heartland_core_context( $heartland_core_item );
				?>
				<?php if ( ! empty( $heartland_core_service['title'] ) ) : ?>
					<div class="faq-item group overflow-hidden rounded-md border border-green-700 text-left duration-200 ease-in">
						<div class="faq-question flex cursor-pointer items-center justify-between gap-5 p-4 text-xl font-semibold leading-tight duration-200 ease-in group-hover:bg-gradient-to-tr from-green-700 to-lime-500 group-hover:text-white">
							<?php echo esc_html( $heartland_core_service['title'] ); ?>
							<span class="icon flex h-6 w-6 items-center justify-center text-4xl font-light group-hover:text-white"> + </span>
						</div>
						<?php if ( ! empty( $heartland_core_service['description'] ) ) : ?>
							<div class="faq-answer p-4 text-base leading-tight md:text-xl">
								<?php echo wp_kses_post( $heartland_core_service['description'] ); ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</section>