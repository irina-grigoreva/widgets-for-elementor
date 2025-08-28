<?php

/**
 * Company Top template part.
 *
 * @package Heartland
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context($args);

if (!empty($heartland_core_context)) :
	foreach ($heartland_core_context['items'] as $heartland_core_item) :
		$heartland_core_company = heartland_core_context($heartland_core_item);
		$heartland_core_classes = '';

		if (!empty($heartland_core_context['bg_image'])) {
			if ('flex-row-reverse' === $heartland_core_company['type_block']) {
				$heartland_core_classes = ' rotate-45 bg-[right_-100px_top_-120px]';
			} else {
				$heartland_core_classes = ' rotate-180 bg-[left_50px_bottom_50px]';
			}
		}
?>
		<section class="py-14 px-5 lg:py-20 relative <?php echo esc_attr($heartland_core_bg_color); ?>">
			<div class="absolute right-0 top-px w-96 h-96 bg-cover bg-contain bg-no-repeat opacity-30 scale-150<?php echo $heartland_core_classes; ?>" style="background-image: url('<?php echo esc_url($heartland_core_context['bg_image']); ?>')"></div>
			<div class="max-w-screen-xl mx-auto flex flex-col-reverse items-center gap-x-14 gap-y-10 lg:<?php echo $heartland_core_company['type_block']; ?>">
				<?php if (!empty($heartland_core_company['image'])) : ?>
					<div class="w-full max-w-full lg:max-w-1/2">
						<img src="<?php echo esc_url($heartland_core_company['image']); ?>" alt="<?php echo esc_attr($heartland_core_company['title']); ?>" class="w-full" />
					</div>
				<?php endif; ?>
				<div class="w-full max-w-full text-lg leading-tight lg:max-w-1/2 lg:text-xl lg:leading-tight">
					<?php if (!empty($heartland_core_company['title'])) : ?>
						<h2 class="mb-4 font-serif text-4xl font-semibold leading-tight lg:text-6xl">
							<?php echo esc_html($heartland_core_company['title']); ?>
						</h2>
					<?php endif; ?>
					<?php if (!empty($heartland_core_company['description'])) : ?>
						<div class="mb-6"><?php echo wp_kses_post($heartland_core_company['description']); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endforeach; ?>
<?php endif; ?>