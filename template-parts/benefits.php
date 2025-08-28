<?php
/**
 * Benefits template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );

?>
<section class="px-5 py-10 md:py-14 lg:py-20">
	<div class="mx-auto max-w-screen-xl">
		<div class="mb-10 justify-between gap-5 lg:mb-16">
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
		</div>
		<div class="flex items-stretch justify-between gap-10 flex-col-reverse lg:flex-row lg:flex-nowrap lg:gap-16">
			<div class="w-full">
				<?php if ( ! empty( $heartland_core_context['image'] ) ) : ?>
					<img class="rounded-md h-full w-full object-cover" src="<?php echo esc_url( $heartland_core_context['image'] ); ?>" />
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $heartland_core_context['items'] ) && is_array( $heartland_core_context['items'] ) ) : ?>
				<div class="w-full grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-14 md:gap-y-14 text-base md:text-lg !leading-tight">
					<?php
					foreach ( $heartland_core_context['items'] as $heartland_core_service ) :
						get_template_part(
							'template-parts/benefit-loop-item',
							null,
							$heartland_core_service
						);
						?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>