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
<section class="bg-gradient-to-l from-green-300 to-elementor-1 py-10 md:py-14 lg:py-20 text-gray-100">
	<div class="max-w-screen-xl mx-auto px-6">
		<div class="mb-7 md:mb-16 flex flex-row justify-between gap-5">
			<div class="w-full lg:w-4/6 lg:max-w-prose">
				<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
				<h2 class="font-serif mb-4 text-4xl !leading-tight md:text-5xl lg:text-6xl font-semibold">
					<?php echo esc_html( $heartland_core_context['title'] ); ?>
				</h2>
				<?php endif; ?>
				<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
				<p class="text-base	md:text-lg lg:text-xl !leading-tight">
					<?php echo wp_kses_post( $heartland_core_context['description'] ); ?>
				</p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $heartland_core_context['link'] ) ) : ?>
			<div class="hidden lg:block">
				<?php
				$heartland_core_button_args = array(
					'href'              => esc_url( $heartland_core_context['link'] ),
					'content'           => __( 'Request a Proposal', 'heartland' ),
					'variant'           => 'white',
					'custom_attributes' => 'class,inline-block px-6 py-4 bg-gray-100 text-gray-800 text-xl font-bold rounded hover:bg-gray-200 transition',
				);
				get_template_part(
					'template-parts/button',
					null,
					$heartland_core_button_args
				);
				?>
			</div>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $heartland_core_context['items'] ) ) : ?>
			<div class="flex flex-col lg:flex-row justify-between gap-10 lg:gap-14">
				<?php
				foreach ( $heartland_core_context['items'] as $heartland_core_item ) :
					get_template_part(
						'template-parts/benefit-loop-item',
						null,
						$heartland_core_item
					);
				endforeach;
				?>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_advantage['link'] ) ) : ?>
		<div class="mt-10 block lg:hidden">
			<?php
			get_template_part(
				'template-parts/button',
				null,
				$heartland_core_button_args
			);
			?>
		</div>
		<?php endif; ?>
	</div>
</section>
