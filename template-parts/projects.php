<?php
/**
 * Projects template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_template_projects' ) ) {
	/**
	 * Output for the project's widget.
	 *
	 * @param array $args Template arguments.
	 *
	 * @return void
	 */
	function heartland_core_template_projects( array $args ): void {
		$args = wp_parse_args(
			$args,
			array(
				'title'    => __( 'Featured Projects', 'heartland' ),
				'projects' => array(),
			)
		);

		list( 'title' => $title, 'projects' => $projects ) = $args;

		$options = array(
			'post_type'   => 'project',
			'numberposts' => 99,
		);

		if ( ! empty( $projects ) ) {
			$options['post__in'] = $projects;
			$options['orderby']  = 'post__in';
		}

		$projects_query = new WP_Query( $options );
		?>
		<section class="bg-cover bg-center bg-cover bg-center">
			<div class="max-w-screen-xl px-5 py-20 mx-auto w-full flex flex-col gap-5">
				<h2 class="font-serif text-4xl leading-tight md:text-5xl lg:text-6xl mb-10 font-semibold">
					<?php echo wp_kses_post( $title ); ?>
				</h2>
				<div class="flex flex-col flex-wrap lg:flex-row lg:flex-nowrap gap-6">
					<?php
					if ( $projects_query->have_posts() ) {
						while ( $projects_query->have_posts() ) {
							$projects_query->the_post();
							do_action( 'heartland_core_before_project' );
							get_template_part( 'template-parts/project-loop-item' );
							do_action( 'heartland_core_after_project' );
						}
						wp_reset_postdata();
					}
					?>
				</div>
			</div>
		</section>
		<?php
		remove_all_actions( 'heartland_core_before_project' );
		remove_all_actions( 'heartland_core_after_project' );
	}
}

heartland_core_template_projects( $args );
