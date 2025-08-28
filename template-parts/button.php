<?php
/**
 * The template for displaying a button.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_button_template' ) ) {
	/**
	 * Renders a button.
	 *
	 * @param array $args Template key=>value pair arguments.
	 * @return void
	 */
	function heartland_core_button_template( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'href'              => '',
				'target'            => '',
				'content'           => __( 'Button', 'heartland' ),
				'variant'           => 'primary',
				'rel'               => '',
				'custom_attributes' => '',
				'icon'              => false,
			)
		);

		list('custom_attributes' => $custom_attributes, 'rel' => $rel, 'href' => $href, 'target' => $target, 'content' => $content, 'variant' => $variant, 'icon' => $icon) = $args;

		$class_list = heartland_core_get_button_classes_for_variant( $variant );

		$extra = array();

		if ( ! empty( $custom_attributes ) ) {
			$pairs = explode( '|', $custom_attributes );
			foreach ( $pairs as $pair ) {
				list( $key, $value ) = explode( ',', $pair );

				$extra[] = esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
			}
		}

		$atts = array();

		if ( ! empty( $extra ) ) {
			$atts = array_merge( $atts, $extra );
		}

		if ( ! empty( $class_list ) ) {
			$atts[] = 'class="' . ( implode( ' ', $class_list ) ) . '"';
		}

		if ( ! empty( $href ) ) {
			$atts[] = 'href="' . esc_attr( $href ) . '"';
		}

		if ( ! empty( $target ) ) {
			$atts[] = 'target="' . esc_attr( $target ) . '"';
		}

		if ( ! empty( $ref ) ) {
			$atts[] = 'ref="' . esc_attr( $ref ) . '"';
		}

		$render_atts = trim( apply_filters( 'heartland_core_button_render_atts', implode( ' ', $atts ), $atts ) );

		if ( $href ) :
			?>
			<a <?php echo $render_atts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo wp_kses_post( $content ); ?>
				<?php if ( $icon ) : ?>
					<i class="inline-block align-middle ml-1"><svg width="16" height="16" viewBox="0 0 16 16" fill="#151515" xmlns="http://www.w3.org/2000/svg"><path d="M15 1.5C15 0.947714 14.5523 0.499999 14 0.499999L5 0.5C4.44772 0.499999 4 0.947715 4 1.5C4 2.05228 4.44772 2.5 5 2.5L13 2.5L13 10.5C13 11.0523 13.4477 11.5 14 11.5C14.5523 11.5 15 11.0523 15 10.5L15 1.5ZM2.70711 14.2071L14.7071 2.20711L13.2929 0.792893L1.29289 12.7929L2.70711 14.2071Z"></path></svg></i>
				<?php endif; ?>
			</a>

		<?php else : ?>

			<button <?php echo $render_atts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo wp_kses_post( $content ); ?>
				<?php if ( $icon ) : ?>
					<i class="inline-block align-middle ml-1"><svg width="16" height="16" viewBox="0 0 16 16" fill="#151515" xmlns="http://www.w3.org/2000/svg"><path d="M15 1.5C15 0.947714 14.5523 0.499999 14 0.499999L5 0.5C4.44772 0.499999 4 0.947715 4 1.5C4 2.05228 4.44772 2.5 5 2.5L13 2.5L13 10.5C13 11.0523 13.4477 11.5 14 11.5C14.5523 11.5 15 11.0523 15 10.5L15 1.5ZM2.70711 14.2071L14.7071 2.20711L13.2929 0.792893L1.29289 12.7929L2.70711 14.2071Z"></path></svg></i>
				<?php endif; ?>
			</button>

			<?php
		endif;

		remove_all_filters( 'heartland_core_button_render_atts' );
	}
}

heartland_core_button_template( $args );

