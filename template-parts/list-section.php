<?php
/**
 * List section template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );

?>
<section class="bg-sky-100 px-5 py-14 lg:py-20">
	<div class="max-w-screen-xl mx-auto flex flex-col items-center gap-x-14 gap-y-10 lg:flex-row">
		<div class="w-full max-w-full text-lg leading-tight lg:max-w-1/2 lg:text-xl lg:leading-tight">
			<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
				<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl">
					<?php echo esc_html( $heartland_core_context['title'] ); ?>
				</h2>
			<?php endif; ?>
			<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
				<p><?php echo esc_html( $heartland_core_context['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $heartland_core_context['items'] ) ) : ?>
				<ul class="mt-5 font-medium">
					<?php
					foreach ( $heartland_core_context['items'] as $heartland_core_item ) :
						$heartland_core_item_data = heartland_core_context( $heartland_core_item );

						if ( ! empty( $heartland_core_item_data ) ) :
							?>
							<li class="mb-4 flex flex-row gap-2.5 border-b border-solid border-slate-400 pb-4">
								<div class="h-5 w-5 rounded-full bg-green-700 lg:h-6 lg:w-6"></div>
								<?php echo esc_html( $heartland_core_item_data['title'] ); ?>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $heartland_core_context['image'] ) ) : ?>
			<div class="w-full max-w-full lg:max-w-1/2">
				<img src="<?php echo esc_url( $heartland_core_context['image'] ); ?>" alt="<?php echo esc_attr( $heartland_core_context['title'] ); ?>" class="w-full" />
			</div>
		<?php endif; ?>
	</div>
</section>
