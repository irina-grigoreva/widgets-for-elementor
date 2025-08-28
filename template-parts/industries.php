<?php
/**
 * Industries widget.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );
?>
<section>
	<div class="px-5 py-14 lg:py-20 bg-gradient-to-r from-lime-400 via-green-500 to-green-700">
		<div class="mx-auto flex max-w-screen-xl flex-col items-start justify-between gap-x-14 gap-y-10 text-white lg:flex-row">
			<div class="w-full max-w-full text-lg leading-tight lg:max-w-xl lg:text-xl lg:leading-tight">
				<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
					<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl">
						<?php echo esc_html( $heartland_core_context['title'] ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
					<p class="text-base md:text-xl">
						<?php echo esc_html( $heartland_core_context['description'] ); ?>
					</p>
				<?php endif; ?>
				<div class="mt-12 text-base font-bold  leading-tight flex flex-col md:flex-row gap-x-10">
					<?php if ( ! empty( $heartland_core_context['list_1'] ) ) : ?>
						<ul class="gap-x-10">
							<?php
							foreach ( $heartland_core_context['list_1'] as $heartland_core_item ) :
								$heartland_core_item_data = heartland_core_context( $heartland_core_item );
								?>
								<li class="mb-2 border-b border-white/50 pb-2"><?php echo esc_html( $heartland_core_item_data['title'] ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( ! empty( $heartland_core_context['list_2'] ) ) : ?>
						<ul class="gap-x-10">
							<?php
							foreach ( $heartland_core_context['list_2'] as $heartland_core_item ) :
								$heartland_core_item_data = heartland_core_context( $heartland_core_item );
								?>
								<li class="mb-2 border-b border-white/50 pb-2 last:border-none"><?php echo esc_html( $heartland_core_item_data['title'] ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
			<div class="w-full max-w-full lg:mt-20 lg:max-w-xl">
				<?php if ( ! empty( $heartland_core_context['text'] ) ) : ?>
					<?php echo wp_kses_post( $heartland_core_context['text'] ); ?>
				<?php endif; ?>
				<?php if ( ! empty( $heartland_core_context['items'] ) ) : ?>
					<?php
					get_template_part(
						'template-parts/industries-loop-item',
						null,
						$heartland_core_context['items']
					);
					?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>