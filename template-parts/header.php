<?php
/**
 * The template for displaying header.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! heartland_theme_get_header_display() ) {
	return;
}

if ( ! function_exists( 'heartland_theme_dynamic_header' ) ) {
	/**
	 * Outputs the HTML for the dynamic header.
	 */
	function heartland_theme_dynamic_header() {
		// @phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$is_editor = isset( $_GET['elementor-preview'] );
		$site_name = get_bloginfo( 'name' );
		$tagline   = get_bloginfo( 'description', 'display' );
		$show_logo = heartland_theme_boolean( 'heartland_theme_header_logo_display' );
		$show_menu = heartland_theme_boolean( 'heartland_theme_header_menu_display' );
		$menu_args = array(
			'theme_location' => 'menu-1',
			'fallback_cb'    => false,
			'container'      => false,
			'echo'           => false,
			'items_wrap'     => '%3$s',
			'walker'         => new \Heartland_Theme\Header_Menu(),
		);

		$header_nav_menu = wp_nav_menu( $menu_args );
		$contact_us      = heartland_theme_get_post_by_slug( 'contact-us', 'page' );
		?>

<header id="site-header" class="site-header backdrop-blur-sm bg-neutral-900 bg-opacity-70 text-white font-semibold relative z-10">
	<div class="w-full max-w-screen-xl mx-auto p-5 flex max-lg:flex-col items-center gap-5">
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

		<?php if ( $header_nav_menu && $show_menu ) : ?>
			<nav class="site-navigation grow flex justify-end" aria-label="<?php echo esc_attr__( 'Main menu', 'heartland' ); ?>">
				<ul class="flex max-md:flex-wrap gap-5 md:gap-10 items-center max-md:justify-center">
					<?php
					echo $header_nav_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>

					<?php if ( $contact_us ) : ?>
						<div class="w-full block md:hidden"></div>

						<li>
							<?php
							get_template_part(
								'template-parts/button',
								null,
								array(
									'content' => get_the_title( $contact_us ),
									'href'    => get_permalink( $contact_us->ID ),
									'variant' => 'neutral',
								)
							);
							?>
						</li>
					<?php endif; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</header>

		<?php
	}
}

heartland_theme_dynamic_header();
