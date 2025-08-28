<?php
/**
 * Post Image template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_post_image' ) ) {
	/**
	 * Output for the post_image widget.
	 *
	 * @return void
	 */
	function heartland_core_template_post_image() {
		?>

		<div>
			<?php the_title(); ?>
		</div>

		<?php
	}
}

heartland_core_template_post_image( $args );
