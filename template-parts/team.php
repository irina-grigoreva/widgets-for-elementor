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
$heartland_core_team        = $args['team'] ?? array();

?>
<section class="bg-white px-5 py-14 lg:py-20">
	<div class="mx-auto mb-10 max-w-2xl text-center text-lg leading-tight lg:mb-16 lg:text-xl lg:leading-tight">
		<?php if ( ! empty( $heartland_core_title ) ) : ?>
			<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl">
				<?php echo esc_html( $heartland_core_title ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $heartland_core_description ) ) : ?>
			<p><?php echo esc_html( $heartland_core_description ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( ! empty( $heartland_core_team ) && is_array( $heartland_core_team ) ) : ?>
		<div class="mx-auto max-w-screen-xl">
			<div class="swiper-wrapper-test flex flex-col md:flex-row justify-between gap-6">
				<?php foreach ( $heartland_core_team as $heartland_core_card ) : ?>
					<?php
					$heartland_core_name = $heartland_core_card['card_name'] ?? '';
					$heartland_core_bio  = $heartland_core_card['card_bio'] ?? '';
					$heartland_core_foto = $heartland_core_card['card_foto']['url'] ?? '';
					?>
					<div class="swiper-slide-test">
						<div class="swiper-slide-inner">
							<?php if ( ! empty( $heartland_core_foto ) ) : ?>
								<div class="mx-auto h-full max-h-56 w-full max-w-56">
									<img src="<?php echo esc_url( $heartland_core_foto ); ?>" class="f-wull h-full rounded-md object-cover" alt="<?php echo esc_html( $heartland_core_name ); ?>" />
								</div>
							<?php endif; ?>
							<div class="-mt-4 rounded-md bg-gray-100 p-6 text-center shadow-2xl">
								<?php if ( ! empty( $heartland_core_name ) ) : ?>
									<p class="text-lg font-bold leading-tight"><?php echo esc_html( $heartland_core_name ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $heartland_core_bio ) ) : ?>
									<p class="text-lg font-medium leading-tight"><?php echo esc_html( $heartland_core_bio ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
