<?php
/**
 * Template for footer menu.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_theme_template_footer_menu' ) ) {
	/**
	 * Renders the footer menu.
	 *
	 * @param array $args Template key=>value pair arguments.
	 * @return void
	 */
	function heartland_theme_template_footer_menu( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'label' => '',
				'menu'  => '',
			)
		);

		list('label' => $label, 'menu' => $menu_number) = $args;

		$menu = wp_nav_menu(
			array(
				'theme_location' => 'footer-' . $menu_number,
				'fallback_cb'    => false,
				'container'      => false,
				'echo'           => false,
				'link_before'    => '<span class="block py-3 md:py-0">',
				'link_after'     => '</span>',
			)
		);

		$show_menu = heartland_theme_boolean( 'heartland_theme_footer_menu_display_' . $menu_number );

		if ( ! $show_menu || ! $menu ) {
			return;
		}

		?>

		<div class="select-none">
			<div class="mb-3 font-semibold font-serif leading-none"><?php echo esc_html( $label ); ?></div>
			<nav class="site-navigation" aria-label="<?php echo esc_attr( $label ); ?>">
				<?php
				echo $menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</nav>
		</div>

		<?php
	}
}

heartland_theme_template_footer_menu( $args );
