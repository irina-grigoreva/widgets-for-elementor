<?php
/**
 * Hero Slider template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context   = heartland_core_context( $args );
$heartland_core_unique_id = wp_create_nonce();

$heartland_core_settings_slider = array(
	'autoplay'             => 'yes',
	'pause_on_hover'       => 'yes',
	'pause_on_interaction' => 'yes',
	'autoplay_speed'       => 5000,
	'infinite'             => 'yes',
	'speed'                => 500,
	'slides_to_show'       => 1,
	'effect'               => 'fade',
);

?>
<?php if ( ! empty( $heartland_core_context['items'] ) && is_array( $heartland_core_context['items'] ) ) : ?>
<div class="elementor-element elementor-element-<?php echo esc_attr( $heartland_core_unique_id ); ?> elementor-widget elementor-widget-image-carousel w-full first:-mt-header-h" data-id="<?php echo esc_attr( $heartland_core_unique_id ); ?>" data-element_type="widget" data-settings="<?php echo esc_attr( wp_json_encode( $heartland_core_settings_slider ) ); ?>" data-widget_type="image-carousel.default">
	
		<div class="elementor-image-carousel-wrapper swiper w-full first:-mt-header-h" dir="ltr">
			<div class="elementor-image-carousel swiper-wrapper" aria-live="off">
				<?php
				foreach ( $heartland_core_context['items'] as $heartland_core_slide ) :
					$heartland_core_data = heartland_core_context( $heartland_core_slide );
					?>
				<div class="swiper-slide first:pt-header-h w-full first:-mt-header-h bg-cover bg-left-top bg-no-repeat text-white leading-solid relative" style="background-image: url(<?php echo esc_attr( $heartland_core_data['image'] ); ?>)">
					<div class="h-56 md:h-96"></div>

					<div class="max-w-screen-xl p-5 mx-auto w-full relative z-10">
						<h1 class="font-serif text-4xl md:text-5xl lg:text-7xl !leading-tight text-balance select-none">
						<?php echo wp_kses_post( $heartland_core_data['title'] ); ?>
						</h1>
						<a href="#" class="inline-block px-6 mt-4 py-4 bg-gray-100 text-black text-xl font-bold rounded hover:bg-gray-200 transition md:hidden">Contact Us</a>
					</div>

					<div class="h-5 md:h-24"></div>

					<div class="absolute top-0 left-0 w-full h-full bg-gradient-to-tr from-black to-transparent opacity-75"></div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
</div>
<?php endif; ?>
