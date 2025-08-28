<?php

/**
 * Spacer template part.
 *
 * @package Heartland
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$heartland_core_context = heartland_core_context( $args );

?>
<div class="bg-gradient-to-tr from-green-700 to-lime-500 min-h-14 md:min-h-20 lg:min-h-28 bg-auto bg-center overflow-hidden relative">
	<div class="bg-cover absolute right-0 top-0 w-6/12 h-80 rotate-180 bg-[right_-100px_top_-150px]" style="background-image: url(<?php echo esc_attr($heartland_core_context['bg_image']); ?>)">
	</div>
	<div class="bg-cover absolute left-0 top-0 w-6/12 h-80 -rotate-260 bg-[left_100px_top_-100px]" style="background-image: url(<?php echo esc_attr($heartland_core_context['bg_image']); ?>)">
	</div>
</div>