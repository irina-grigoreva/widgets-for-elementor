<?php
/**
 * Benefit template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );

?>
<div class="w-full">
	<?php if ( ! empty( $heartland_core_context ['image'] ) ) : ?>
		<div class="mb-6 h-full max-h-20 w-full max-w-20">
			<img src="<?php echo esc_url( $heartland_core_context ['image'] ); ?>" alt="<?php echo esc_attr( $heartland_core_context ['title'] ); ?>">
		</div>
	<?php endif; ?>
	<div>
		<?php if ( ! empty( $heartland_core_context ['title'] ) ) : ?>
			<h5 class="mb-3 font-serif text-2xl font-bold leading-tight">
				<?php echo esc_html( $heartland_core_context ['title'] ); ?>
			</h5>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_context ['description'] ) ) : ?>
			<p class="text-lg leading-tight">
				<?php echo esc_html( $heartland_core_context ['description'] ); ?>
			</p>
		<?php endif; ?>
	</div>
</div>