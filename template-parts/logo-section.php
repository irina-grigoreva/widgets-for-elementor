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
<section class="bg-gray-100 px-5 py-14 lg:py-20">
	<div class="max-w-screen-xl mx-auto mb-10 text-center text-lg leading-tight lg:text-xl lg:leading-tight">
		<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
			<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl">
				<?php echo esc_html($heartland_core_context['title'] ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
			<p><?php echo esc_html( $heartland_core_context['description'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( ! empty( $heartland_core_context['items'] ) && is_array( $heartland_core_context['items'] ) ) : ?>
		<div class="max-w-screen-xl mx-auto grid grid-cols-2 items-center gap-6 text-center sm:grid-cols-3 lg:grid-cols-5 lg:gap-10">
			<?php
			foreach ( $heartland_core_context['items'] as $heartland_core_logo ) :
				$heartland_core_logo_data = heartland_core_context( $heartland_core_logo );
			?>
				<?php if ( ! empty( $heartland_core_logo_data['image'] ) ) : ?>
					<img src="<?php echo esc_url( $heartland_core_logo_data['image'] ); ?>" class="h-full w-full object-contain" alt="<?php echo esc_attr( $heartland_core_logo_data['title'] ); ?>" />
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
