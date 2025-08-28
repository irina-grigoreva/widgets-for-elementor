<?php
/**
 * The template for displaying footer.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_theme_dynamic_footer' ) ) {
	/**
	 * Outputs the HTML for the dynamic footer.
	 */
	function heartland_theme_dynamic_footer() {
		$site_name      = get_bloginfo( 'name' );
		$show_logo      = heartland_theme_boolean( 'heartland_theme_footer_logo_display' );
		$show_copyright = heartland_theme_boolean( 'heartland_theme_footer_copyright_display' );
		$copyright      = heartland_theme_get_setting( 'heartland_theme_footer_copyright_text' );
		$contact_us     = heartland_theme_get_post_by_slug( 'contact-us', 'page' );
		$policy_page_id = (int) get_option( 'wp_page_for_privacy_policy' );
		$policy_page    = false;

		if ( $policy_page_id ) {
			$policy_page = get_post( $policy_page_id );
		}

		add_filter( 'get_custom_logo', 'heartland_theme_elementor_footer_logo' );
		?>

		<footer id="site-footer" class="site-footer">
			<?php get_template_part( 'template-parts/form-get-in-touch' ); ?>

			<div class="w-full max-w-screen-xl mx-auto p-5 flex flex-col gap-5">
				<div class="flex max-md:flex-col md:justify-between gap-5 items-center">
					<div class="site-branding">
						<?php if ( has_custom_logo() && $show_logo ) : ?>
							<div class="site-logo">
								<?php the_custom_logo(); ?>
							</div>
						<?php elseif ( $show_logo ) : ?>
							<div class="site-title">
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr__( 'Home', 'heartland' ); ?>" rel="home">
									<?php echo esc_html( $site_name ); ?>
								</a>
							</div>
							<?php
						endif;
						?>
					</div>

					<?php if ( $contact_us ) : ?>
						<div>
							<?php
							get_template_part(
								'template-parts/button',
								null,
								array(
									'content' => get_the_title( $contact_us ),
									'href'    => get_permalink( $contact_us->ID ),
									'variant' => 'primary',
								)
							);
							?>
						</div>
					<?php endif; ?>
				</div>

				<div class="border-green-400 border-t"></div>

				<div class="flex max-md:flex-col md:flex-wrap gap-10 md:gap-24">
					<?php
					get_template_part(
						'template-parts/footer-menu',
						null,
						array(
							'label' => __( 'What We Do', 'heartland' ),
							'menu'  => '1',
						)
					);

					get_template_part(
						'template-parts/footer-menu',
						null,
						array(
							'label' => __( 'Who We Serve', 'heartland' ),
							'menu'  => '2',
						)
					);

					get_template_part(
						'template-parts/footer-menu',
						null,
						array(
							'label' => __( 'Our Company', 'heartland' ),
							'menu'  => '3',
						)
					);

					get_template_part(
						'template-parts/footer-menu',
						null,
						array(
							'label' => __( 'Work With Us', 'heartland' ),
							'menu'  => '4',
						)
					);
					?>
				</div>

				<div class="border-green-400 border-t"></div>

				<?php if ( $copyright && '' !== $copyright && $show_copyright ) : ?>
					<div class="flex max-md:flex-col md:justify-between gap-5 select-none">
						<?php if ( $policy_page ) : ?>
							<div>
								<a href="<?php echo esc_attr( get_permalink( $policy_page->ID ) ); ?>">
									<?php echo esc_html( get_the_title( $policy_page ) ); ?>
								</a>
							</div>
						<?php endif; ?>

						<div class="grow hidden md:block"></div>

						<div class="copyright">
							<p><?php echo wp_kses_post( $copyright ); ?>, <?php echo esc_html( gmdate( 'Y' ) ); ?>.</p>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</footer>

		<?php
	}
}

heartland_theme_dynamic_footer();
