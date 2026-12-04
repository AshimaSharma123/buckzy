<?php
/**
 * Title: Stablecoins page: Traditional finance. Digital asset potential.
 * Slug: buckzy/stablecoins-traditional
 * Categories: buckzy
 * Keywords: stablecoins, digital assets, banking, asset overview
 * Block Types: core/group
 * Post Types: page
 * Description: Tinted full-width band: heading, text and a Learn More button on the left; the "Asset overview" card graphic on the right (Figma "Stablecoins & Digital Assets").
 *
 * "Learn More" has no destination in the docs or Figma (D7), so it is written
 * without a link; add one in the editor once it is decided.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-stablecoins-trad","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-stablecoins-trad"><!-- wp:group {"className":"bz-pd-wrap bz-stablecoins-trad__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-stablecoins-trad__inner"><!-- wp:group {"className":"bz-stablecoins-trad__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stablecoins-trad__text"><!-- wp:heading {"className":"bz-stablecoins-trad__title"} -->
<h2 class="wp-block-heading bz-stablecoins-trad__title"><?php echo esc_html__( 'Traditional finance.', 'buckzy' ); ?><br><?php echo esc_html__( 'Digital asset potential.', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Unify banking, payments and digital asset capabilities with infrastructure designed to support secure operations and evolving customer expectations.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<?php echo buckzy_pd_button_block( __( 'Learn More', 'buckzy' ), '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. Destination pending (D7). ?></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'stablecoins-digital-assets/traditional-img.png', __( '"Asset overview" card ($2,480,650.00, "Illustrative portfolio value", bar chart, dollar badge) on a light blue panel with arcs, about 544 x 383', 'buckzy' ), 'sc-asset' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
