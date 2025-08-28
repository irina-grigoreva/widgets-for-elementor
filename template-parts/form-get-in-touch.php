<?php
/**
 * The template for displaying footer form.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_theme_footer_form' ) ) {
	/**
	 * Outputs the WPForm in the footer.
	 */
	function heartland_theme_footer_form() {
		$wpform = heartland_theme_get_post_by_slug( 'footer-contact-form', 'wpforms' );
		if ( ! $wpform ) {
			return;
		}

		$title            = heartland_theme_get_setting( 'heartland_theme_footer_form_title' );
		$body             = heartland_theme_get_setting( 'heartland_theme_footer_form_body' );
		$background_image = apply_filters( 'heartland_theme_footer_get_in_touch_background', get_stylesheet_directory_uri() . '/assets/images/footer-contact.webp' );

		?>

		<div class="bg-cover bg-center" style="background-image: url(<?php echo esc_attr( $background_image ); ?>);">
			<div class="w-full max-w-screen-xl mx-auto py-16 px-5">
				<div class="p-5 md:p-10 lg:p-16 gap-y-6 gap-x-16 rounded bg-slate-100 grid grid-cols-1 md:grid-cols-2 items-center">
					<div class="flex flex-col gap-4 text-center md:text-left">
						<div class="font-serif font-semibold !leading-tight text-4xl md:text-5xl"><?php echo esc_html( $title ); ?></div>
						<div class="md:w-3/4"><?php echo esc_html( $body ); ?></div>
					</div>

					<div>
						<?php echo do_shortcode( "[wpforms id=\"{$wpform->ID}\"]" ); ?>
					</div>
				</div>
			</div>
		</div>

		<?php
	}
}

heartland_theme_footer_form();
