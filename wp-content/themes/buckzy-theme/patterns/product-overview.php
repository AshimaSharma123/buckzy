<?php
/**
 * Title: Product page: overview (all sections)
 * Slug: buckzy/product-overview
 * Categories: buckzy
 * Keywords: product, page, overview, starter
 * Block Types: core/post-content
 * Post Types: page
 * Description: Every Product page section in the Figma order (Final > Product page 1020:1047). Offered as a starter layout for new pages; use it with the "Product page" template.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:pattern {"slug":"buckzy/product-hero"} /-->

<!-- wp:pattern {"slug":"buckzy/product-network"} /-->

<!-- wp:pattern {"slug":"buckzy/product-feature-dark"} /-->

<!-- wp:pattern {"slug":"buckzy/product-feature-cards"} /-->

<!-- wp:pattern {"slug":"buckzy/product-split"} /-->

<!-- wp:pattern {"slug":"buckzy/product-split-reverse"} /-->

<!-- wp:group {"className":"bz-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group bz-cta"><!-- wp:heading {"textAlign":"center","className":"bz-cta__title"} -->
<h2 class="wp-block-heading has-text-align-center bz-cta__title"><?php echo esc_html__( 'Ready to Expand your Global Reach?', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-white"} -->
<div class="wp-block-button is-style-bz-white"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Contact Us', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"buckzy/stats-strip"} /-->
