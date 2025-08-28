<?php
/**
 * Why Choose Us template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_title       = $args['title'] ?? '';
$heartland_core_description = $args['description'] ?? '';
$heartland_core_image       = $args['image']['url'] ?? '';
?>
<section class="py-14 px-5 lg:py-20">
	<?php if ( ! empty( $heartland_core_title ) ) : ?>
		<div class="mx-auto w-full max-w-screen-xl mb-6">
			<h2 class="font-serif text-4xl font-semibold leading-tight lg:max-w-3/4 lg:text-6xl">
				<?php echo esc_html( $heartland_core_title ); ?>
			</h2>
		</div>
	<?php endif; ?>
	<div class="mx-auto w-full max-w-screen-xl flex flex-col items-start gap-x-14 gap-y-10 lg:flex-row">
		<?php if ( ! empty( $heartland_core_description ) ) : ?>
			<div class="w-full max-w-full text-lg leading-tight lg:max-w-1/2 lg:text-xl lg:leading-tight">
				<?php echo wp_kses_post( $heartland_core_description ); ?>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_image ) ) : ?>
			<div class="w-full max-w-full lg:max-w-1/2">
				<img src="<?php echo esc_url( $heartland_core_image ); ?>" alt="<?php echo esc_attr( $heartland_core_title ); ?>" class="w-full" />
			</div>
		<?php endif; ?>
	</div>
</section>
