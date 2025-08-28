<?php
/**
 * Why Choose Us template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_features = $args['features'] ?? array();

if ( ! empty( $heartland_core_features ) && is_array( $heartland_core_features ) ) :
	?>
	<section class="py-14">
		<div class="row flex flex-row gap-5 max-w-screen-xl mx-auto">
			<?php
			foreach ( $heartland_core_features as $heartland_core_feature ) :
				$heartland_core_icon        = $heartland_core_feature['item_icon']['url'] ?? '';
				$heartland_core_title_item  = $heartland_core_feature['item_title'] ?? '';
				$heartland_core_description = $heartland_core_feature['item_description'] ?? '';
				?>
				<div class="flex grow flex-col items-center justify-start px-3 py-6">
					<?php if ( ! empty( $heartland_core_icon ) ) : ?>
						<div class="mb-6 w-full h-100 max-w-24">
							<img src="<?php echo esc_url( $heartland_core_icon ); ?>" alt="<?php echo esc_attr( $heartland_core_title_item ); ?>">
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $heartland_core_title_item ) ) : ?>
						<div class="font-serif mb-2 text-4xl font-medium leading-tight text-elementor-1">
							<?php echo esc_html( $heartland_core_title_item ); ?>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $heartland_core_description ) ) : ?>
						<div class="text-lg leading-tight">
							<?php echo esc_html( $heartland_core_description ); ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
