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
<section class="pt-40 pb-14 px-5 lg:py-20 bg-no-repeat bg-[right_20px_top_-130px]" style="background-image: url('<?php echo esc_url( $heartland_core_context['background_image'] ); ?>')">
	<div class=" mx-auto max-w-screen-xl">
		<div class="mb-16 flex flex-row justify-between gap-5">
			<div class="w-full lg:w-4/6 lg:max-w-prose">
				<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
					<h2 class="mb-4 font-serif text-4xl font-semibold !leading-tight md:text-5xl lg:text-6xl">
						<?php echo esc_html( $heartland_core_context['title'] ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
					<p class="text-lg !leading-tight lg:text-xl">
						<?php echo esc_html( $heartland_core_context['description'] ); ?>
					</p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $heartland_core_context['link'] ) ) : ?>
				<div class="hidden lg:block">
					<?php
					$heartland_core_args = array(
						'href'              => esc_url( $heartland_core_context['link'] ),
						'content'           => __( 'Request a Proposal', 'heartland' ),
						'variant'           => 'white',
						'custom_attributes' => 'class,inline-block rounded bg-elementor-1 px-6 py-4 text-xl font-bold text-white transition hover:opacity-800',
					);

					get_template_part(
						'template-parts/button',
						null,
						$heartland_core_args
					);
					?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $heartland_core_context['items'] ) && is_array( $heartland_core_context['items'] ) ) : ?>
			<div class="grid grid-cols-1 justify-between gap-10 lg:gap-14 md:grid-cols-2 lg:grid-cols-3">
				<?php
				foreach ( $heartland_core_context['items'] as $heartland_core_service ) :
					get_template_part(
						'template-parts/benefit-loop-item',
						null,
						$heartland_core_service
					);
				endforeach;
				?>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context['link'] ) ) : ?>
			<div class="mt-10 block lg:hidden">
				<?php
				$heartland_core_args = array(
					'href'              => esc_url( $heartland_core_context['link'] ),
					'content'           => __( 'Request a Proposal', 'heartland' ),
					'variant'           => 'white',
					'custom_attributes' => 'class,inline-block rounded bg-elementor-1 px-6 py-4 text-xl font-bold text-white transition hover:opacity-80',
				);

				get_template_part(
					'template-parts/button',
					null,
					$heartland_core_args
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>