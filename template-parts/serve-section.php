<?php
/**
 * Serve Section template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );
?>
<section class="bg-gradient-to-br from-white to-lime-500 px-5 py-14 md:pb-9 md:pt-11">
	<div class="mx-auto flex max-w-screen-lg flex-col items-center justify-between gap-8 text-center text-lg leading-tight md:flex-row md:text-left lg:text-xl lg:leading-tight">
		<div class="w-full md:max-w-lg">
			<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
				<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl">
					<?php echo esc_html( $heartland_core_context['title'] ); ?>
				</h2>
			<?php endif; ?>
			<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
				<p>
					<?php echo wp_kses_post( $heartland_core_context['description'] ); ?>
				</p>
			<?php endif; ?>
			<?php
			$heartland_core_args = array(
				'href'              => esc_url( $heartland_core_context['link'] ),
				'content'           => __( 'Learn more', 'heartland' ),
				'variant'           => 'primary',
				'custom_attributes' => 'class,select-none text-center transition-colors inline-block rounded leading-none px-6 py-5 font-bold bg-elementor-1 text-neutral-50 hover:bg-neutral-50 hover:text-elementor-1 mt-8 lg:mt-14',
			);

			get_template_part(
				'template-parts/button',
				null,
				$heartland_core_args
			);
			?>
		</div>
		<div class="w-full md:max-w-lg">
			<?php
			get_template_part(
				'template-parts/map',
				null,
				$heartland_core_context
			);
			?>
		</div>
	</div>
</section>