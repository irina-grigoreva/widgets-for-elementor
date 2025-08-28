<?php
/**
 * Loop Industries Choose Us template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_industry_terms = get_terms(
	array(
		'taxonomy'   => 'industries',
		'hide_empty' => true,
	)
);

if ( ! empty( $args ) && ! is_wp_error( $args ) ) {
	if ( ! empty( $heartland_core_industry_terms ) && ! is_wp_error( $heartland_core_industry_terms ) ) {
		echo '<div class="mt-12 flex flex-col justify-start gap-6 gap-x-10 text-base leading-tight md:flex-row">';
		foreach ( $heartland_core_industry_terms as $heartland_core_term ) {
			// phpcs:disable WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$heartland_core_query_args = array(
				'post_type'      => 'industry',
				'posts_per_page' => 10,
				'post__in'       => $args,
				'tax_query'      => array(
					array(
						'taxonomy' => 'industries',
						'field'    => 'term_id',
						'terms'    => $heartland_core_term->term_id,
					),
				),
				'fields'         => 'ids',
				'orderby'        => 'ID',
				'order'          => 'ASC',
			);

			$heartland_core_query = new WP_Query( $heartland_core_query_args );

			if ( $heartland_core_query->have_posts() ) {
				echo '<div class="w-full max-w-fit">';
				echo '<p class="text-xl font-bold leading-tight">' . esc_html( $heartland_core_term->name ) . '</p>';

				while ( $heartland_core_query->have_posts() ) {
					$heartland_core_query->the_post();
					$heartland_core_position_x = get_post_meta( get_the_ID(), '_position_x', true ) ?? '';
					$heartland_core_position_y = get_post_meta( get_the_ID(), '_position_y', true ) ?? '';

					$heartland_core_content = heartland_core_del_tags( get_the_content(), 'p,br' );

					echo '<p 
                            class="my-2 border-t border-white/50 pt-2 font-bold leading-tight cursor-pointer marker-popup"
                            data-title="' . esc_attr( get_the_title() ) . '" 
                            data-description="' . esc_attr( $heartland_core_content ) . '" 
                            data-x="' . esc_attr( $heartland_core_position_x ) . '"
                            data-y="' . esc_attr( $heartland_core_position_y ) . '"
                        >';
					echo esc_html( get_the_title() );
					echo '</p>';

					echo '<p 
                            class="my-2 cursor-pointer marker-popup border-b border-white/50 last:border-none"
                            data-title="' . esc_attr( get_the_title() ) . '" 
                            data-description="' . esc_attr( $heartland_core_content ) . '" 
                            data-x="' . esc_attr( $heartland_core_position_x ) . '"
                            data-y="' . esc_attr( $heartland_core_position_y ) . '"
                        >';
					echo esc_attr( $heartland_core_content );
					echo '</p>';
				}
				echo '</div>';
			}

			wp_reset_postdata();
		}

		echo '</div>';
	}
}
