<?php
/**
 * Tabs template part.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );
?>
<section>
	<div class="py-10 md:py-14 lg:py-20 p-5 bg-cover bg-center w-full flex items-center justify-center">
		<div class="max-w-screen-xl mx-auto w-full">
			<div class="flex flex-col items-left">
				<!-- Tabs -->
				<div class="flex gap-2 text-base md:text-xl leading-tight mb-10">
					<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
						<button data-tab="tab1" class="py-3 px-4 text-gray-600 hover:text-green-700 border-b border-gray-300 hover:border-green-700 focus:outline-none">
							<?php echo esc_html( $heartland_core_context['title'] ); ?>
						</button>
					<?php endif; ?>
					<?php if ( ! empty( $heartland_core_context['title_2']) ) : ?>
						<button data-tab="tab2" class="py-3 px-4 text-gray-600 hover:text-green-700 border-b border-gray-300 hover:border-green-700 focus:outline-none">
							<?php echo esc_html( $heartland_core_context['title_2'] ); ?>
						</button>
					<?php endif; ?>
				</div>
				<!-- content -->
				<div class="">
					<div data-content="tab1">
						<!-- content tab 1 -->
						<div class="flex flex-col lg:flex-row justify-between gap-14">
							<div class="w-full lg:max-w-xl">
								<div class="w-full">
									<div class="mb-12 flex flex-col justify-between">
										<?php if ( ! empty( $heartland_core_context['title'] ) ) : ?>
											<h2 class="font-serif mb-4 text-4xl leading-tight md:text-5xl lg:text-6xl font-semibold">
												<?php echo esc_html( $heartland_core_context['title'] ); ?>
											</h2>
										<?php endif; ?>
										<?php if ( ! empty( $heartland_core_context['description'] ) ) : ?>
											<p class="text-base md:text-lg lg:text-xl !leading-tight lg:w-11/12">
												<?php echo esc_html( $heartland_core_context['description'] ); ?>
											</p>
										<?php endif; ?>
									</div>
									<div class="md:hidden">
										<?php 
											get_template_part( 
												'template-parts/map',
												null,
												$heartland_core_context
											); 
											?>
									</div>

									<?php
									get_template_part(
										'template-parts/industries-loop-item',
										null,
										$heartland_core_context['list_2']
									);
									?>
								</div>
							</div>
							<div class="w-full lg:w-2/6 hidden md:block">
								<?php 
								get_template_part( 
									'template-parts/map',
									null,
									$heartland_core_context
								); 
								?>
							</div>
						</div>
					</div>
					<div data-content="tab2" class="hidden add-bg-tab">
						<div class="flex flex-col lg:flex-row justify-between gap-14">
							<div class="w-full">
								<div class="w-full">
									<div class="w-full lg:max-w-xl">
										<div class=" flex flex-col justify-between">
											<?php if ( ! empty( $heartland_core_context['title_2']) ) : ?>
												<h2 class="font-serif mb-4 text-4xl leading-tight md:text-5xl lg:text-6xl font-semibold">
													<?php echo esc_html(  $heartland_core_context['title_2'] ); ?>
												</h2>
											<?php endif; ?>
											<?php if ( ! empty(  $heartland_core_context['description_2'] ) ) : ?>
												<p class="text-base md:text-lg lg:text-xl !leading-tight lg:w-11/12">
													<?php echo esc_html( $heartland_core_context['description_2'] ); ?>
												</p>
											<?php endif; ?>
										</div>
									</div>
									<?php
									if ( ! empty( $heartland_core_context['items_2'] ) && is_array( $heartland_core_context['items_2'] ) ) :
										?>
									<div class="mt-12 grid w-fuul justify-between gap-10 lg:gap-14 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
										<?php foreach ( $heartland_core_context['items_2'] as $heartland_core_i => $heartland_core_item ) : ?>
											<?php
											$heartland_core_service = heartland_core_context( $heartland_core_item );
										
											$heartland_core_border     = $heartland_core_i < ( count( $heartland_core_list_2 ) - 3 ) ? ' border-b border-solid border-[#48858E]' : '';
											?>
											<div class="w-full flex items-center gap-2<?php echo esc_attr( $heartland_core_border ); ?> pb-4">
												<?php if ( ! empty( $heartland_core_service['image'] ) ) : ?>
													<div class="h-full max-h-20 w-full max-w-20">
														<img src="<?php echo esc_url( $heartland_core_service['image'] ); ?>" alt="<?php echo esc_attr( $heartland_core_service['title'] ); ?>">
													</div>
												<?php endif; ?>
												<div>
													<?php if ( ! empty( $heartland_core_service['title'] ) ) : ?>
														<p class="text-lg font-bold leading-tight">
															<?php echo esc_html( $heartland_core_service['title']); ?>
														</p>
													<?php endif; ?>
												</div>
											</div>
										<?php endforeach; ?>
									</div>
										<?php
									endif;
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</section>
