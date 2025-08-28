<?php
/**
 * Swiper template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_swiper' ) ) {
	/**
	 * Output for the swiper markup.
	 *
	 * @param array $args Template arguments.
	 * @return void
	 */
	function heartland_core_template_swiper( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'class'   => '',
				'content' => '',
				'id'      => '',
			)
		);

		list('content' => $content, 'id' => $id, 'class' => $class_name) = $args;
		$swiper_class = \Elementor\Plugin::$instance->experiments->is_feature_active( 'e_swiper_latest' ) ? 'swiper' : 'swiper-container';

		$settings = array(
			'navigation'           => 'both',
			'autoplay'             => 'yes',
			'pause_on_hover'       => 'yes',
			'pause_on_interaction' => 'yes',
			'autoplay_speed'       => 5000,
			'infinite'             => 'yes',
			'speed'                => 500,
			'image_spacing_custom' => 20,
			'slides_to_show'       => 'auto',
			'centered_slides'      => true,
		);

		$unique_id = wp_create_nonce( $content . $id . $class_name ); ?>
		<div class="elementor-element elementor-element-<?php echo esc_attr( $unique_id ); ?> elementor-arrows-position-inside elementor-pagination-position-outside elementor-widget elementor-widget-image-carousel" data-id="<?php echo esc_attr( $unique_id ); ?>" data-element_type="widget" data-settings="<?php echo esc_attr( wp_json_encode( $settings ) ); ?>" data-widget_type="image-carousel.default">
			<div class="elementor-widget-container mySwiper <?php echo esc_attr( $swiper_class ); ?>">
				<div class="elementor-image-carousel-wrapper <?php echo esc_attr( $class_name ); ?>" dir="ltr">
					<div class="swiper-pagination"></div>
					<div class="elementor-image-carousel swiper-wrapper" aria-live="off">
						<?php echo wp_kses_post( $content ); ?>
					</div>
					<div class="elementor-swiper-button elementor-swiper-button-prev" role="button" tabindex="0">
						<svg aria-hidden="true" class="e-font-icon-svg e-eicon-chevron-left" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
							<path d="M646 125C629 125 613 133 604 142L308 442C296 454 292 471 292 487 292 504 296 521 308 533L604 854C617 867 629 875 646 875 663 875 679 871 692 858 704 846 713 829 713 812 713 796 708 779 692 767L438 487 692 225C700 217 708 204 708 187 708 171 704 154 692 142 675 129 663 125 646 125Z"></path>
						</svg>
					</div>
					<div class="elementor-swiper-button elementor-swiper-button-next" role="button" tabindex="0">
						<svg aria-hidden="true" class="e-font-icon-svg e-eicon-chevron-right" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
							<path d="M696 533C708 521 713 504 713 487 713 471 708 454 696 446L400 146C388 133 375 125 354 125 338 125 325 129 313 142 300 154 292 171 292 187 292 204 296 221 308 233L563 492 304 771C292 783 288 800 288 817 288 833 296 850 308 863 321 871 338 875 354 875 371 875 388 867 400 854L696 533Z"></path>
						</svg>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

heartland_core_template_swiper( $args );
