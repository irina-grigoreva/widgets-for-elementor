<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<main id="content" class="site-main">

	<?php if ( apply_filters( 'heartland_theme_page_title', true ) ) : ?>
		<div class="page-header text-2xl font-serif">
			<h1 class="entry-title"><?php echo esc_html__( 'The page can&rsquo;t be found.', 'heartland' ); ?></h1>
		</div>
	<?php endif; ?>

	<div class="page-content">
		<p><?php echo esc_html__( 'It looks like nothing was found at this location.', 'heartland' ); ?></p>
	</div>

</main>
