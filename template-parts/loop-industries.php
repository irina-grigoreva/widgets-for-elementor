<?php

/**
 * Why Choose Us template part.
 *
 * @package Heartland
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$heartland_core_list = $args['list'] ?? array();

?>

<?php if (!empty($heartland_core_list) && is_array($heartland_core_list)) : ?>
	<div class="mt-12 flex flex-col justify-start gap-6 gap-x-10 text-base leading-tight md:flex-row">
		<?php
		foreach ($heartland_core_list as $heartland_core_i => $heartland_core_item) :
			$heartland_core_branch       = $heartland_core_item['branch'] ?? '';
			$heartland_core_company_name = $heartland_core_item['company_name'] ?? '';
			$heartland_core_address      = $heartland_core_item['address'] ?? '';
			$heartland_core_class_border = isset($heartland_core_list[$heartland_core_i + 1]['branch']) && empty($heartland_core_list[$heartland_core_i + 1]['branch'])
				? 'border-b border-solid border-teal-700 pb-2' : '';
		?>

			<?php if (!empty($heartland_core_branch)) : ?>
				<?php if ($heartland_core_i > 0) : ?>
	</div>
<?php endif; ?>
<div class="w-full max-w-fit">
	<p class="text-xl font-bold leading-tight border-b border-solid border-teal-700 pb-2">
		<?php echo esc_html($heartland_core_branch); ?>
	</p>
<?php endif; ?>

<?php if (!empty($heartland_core_company_name)) : ?>
	<p class="mb-2 border-t border-white/50 pt-2 font-bold leading-tight cursor-pointer marker-popup" data-title="<?php echo wp_strip_all_tags($heartland_core_company_name); ?>" data-description="<?php echo wp_strip_all_tags($heartland_core_address); ?>" data-x="<?php echo wp_strip_all_tags($heartland_core_item['position_x']); ?>" data-y="<?php echo wp_strip_all_tags($heartland_core_item['position_y']); ?>">
		<?php echo esc_html($heartland_core_company_name); ?>
	</p>
<?php endif; ?>
<p class="<?php echo esc_js($heartland_core_class_border); ?> cursor-pointer marker-popup" data-title="<?php echo wp_strip_all_tags($heartland_core_company_name); ?>" data-description="<?php echo wp_strip_all_tags($heartland_core_address); ?>" data-x="<?php echo wp_strip_all_tags($heartland_core_item['position_x']); ?>" data-y="<?php echo wp_strip_all_tags($heartland_core_item['position_y']); ?>">
	<?php if (!empty($heartland_core_address)) : ?>
		<?php echo wp_kses_post($heartland_core_address); ?>
	<?php endif; ?>
</p>
<?php if (count($heartland_core_list) === $heartland_core_i + 1) : ?>
</div>
<?php endif; ?>
<?php endforeach; ?>
</div>
<?php endif; ?>