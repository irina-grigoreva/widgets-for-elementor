<?php
/**
 * Map template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="map-area max-w-fit mx-auto">	
	<div class="map">		
		<!-- Map Image -->
		<div class="map-image">
			<img src="<?php echo esc_url( $args['image'] ); ?>" alt="Map"
				class="h-full max-h-184">
		</div>
		
		<!-- Markers -->
		<?php if ( ! empty( $args['items'] ) ) : ?>
			<?php foreach ( $args['items'] as $heartland_core_i => $heartland_core_marker ) : ?>
				<?php
				$heartland_core_x = get_post_meta( $heartland_core_marker, '_position_x', true );
				$heartland_core_y = get_post_meta( $heartland_core_marker , '_position_y', true );

				if ( ! empty( $heartland_core_x ) && ! empty( $heartland_core_y ) ) :
					?>
					<div id="marker-<?php echo $heartland_core_i + 1; ?>"
						class="marker marker-popup"
						data-title="<?php echo get_the_title( $heartland_core_marker ); ?>"
						data-description="<?php echo get_the_content( $heartland_core_marker ); ?>"
						data-x="<?php echo $heartland_core_x; ?>"
						data-y="<?php echo $heartland_core_y; ?>"
					>
						<svg viewBox="0 0 71 70" fill="#48858E" xmlns="http://www.w3.org/2000/svg">
							<path class="marker-in"
									d="M28.6992 30.0981C28.6992 28.255 29.4314 26.4873 30.7347 25.184C32.0381 23.8806 33.8058 23.1484 35.6489 23.1484C37.4921 23.1484 39.2598 23.8806 40.5631 25.184C41.8664 26.4873 42.5986 28.255 42.5986 30.0981C42.5986 31.9413 41.8664 33.709 40.5631 35.0123C39.2598 36.3157 37.4921 37.0479 35.6489 37.0479C33.8058 37.0479 32.0381 36.3157 30.7347 35.0123C29.4314 33.709 28.6992 31.9413 28.6992 30.0981Z"/>
							<path class="marker-out"
									d="M5.53125 30.0969C5.53616 22.113 8.7112 14.4578 14.3584 8.81405C20.0056 3.17032 27.6628 -1.51174e-06 35.6467 0C52.275 0 65.7621 13.4778 65.7621 30.0969C65.7621 42.4859 59.5629 52.3035 52.919 58.9382C49.9778 61.8831 46.687 64.4567 43.1199 66.6014C41.6281 67.4817 40.2335 68.1767 39.0196 68.6493C37.8752 69.1033 36.6752 69.4554 35.6467 69.4554C34.6181 69.4554 33.4181 69.1033 32.2737 68.6493C30.8569 68.0718 29.4862 67.3872 28.1734 66.6014C24.6064 64.4567 21.3155 61.8831 18.3743 58.9382C11.7304 52.3035 5.53125 42.4859 5.53125 30.0969ZM35.6467 18.5187C32.5747 18.5187 29.6286 19.739 27.4564 21.9112C25.2841 24.0834 24.0638 27.0296 24.0638 30.1015C24.0638 33.1735 25.2841 36.1196 27.4564 38.2918C29.6286 40.464 32.5747 41.6844 35.6467 41.6844C38.7186 41.6844 41.6648 40.464 43.837 38.2918C46.0092 36.1196 47.2295 33.1735 47.2295 30.1015C47.2295 27.0296 46.0092 24.0834 43.837 21.9112C41.6648 19.739 38.7186 18.5187 35.6467 18.5187Z"/>
						</svg>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endif; ?>
		
	</div>

	<!-- Map Popup -->
	<div class="map-popup popup">
		<div class="map-popup-content popup-content">
			<h3 class="map-popup-title">Title</h3>
			<div class="map-popup-description">Description</div>
		</div>
	</div>

</div>