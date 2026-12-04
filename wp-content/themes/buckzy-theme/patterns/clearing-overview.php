<?php
/**
 * Title: Clearing and Settlement page: overview (all sections)
 * Slug: buckzy/clearing-overview
 * Categories: buckzy
 * Keywords: clearing, settlement, product, page, overview, starter
 * Block Types: core/post-content
 * Post Types: page
 * Description: Every Clearing and Settlement section in the Figma order: hero, Pay out Network, features, Advanced Payment Capabilities, Pay-in Network, CTA band ("Talk to Us", Contact Us) and stats strip. Use it with the "Product detail page" template.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The CTA is written here (not buckzy/cta-band) because Figma's button reads "Talk to Us".
$buckzy_talk = buckzy_page_url( 'contact-us' );
?>
<!-- wp:pattern {"slug":"buckzy/clearing-hero"} /-->

<!-- wp:pattern {"slug":"buckzy/clearing-payout-network"} /-->

<!-- wp:pattern {"slug":"buckzy/clearing-features"} /-->

<!-- wp:pattern {"slug":"buckzy/clearing-capabilities"} /-->

<!-- wp:pattern {"slug":"buckzy/clearing-payin"} /-->

<!-- wp:group {"className":"bz-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group bz-cta"><!-- wp:heading {"textAlign":"center","className":"bz-cta__title"} -->
<h2 class="wp-block-heading has-text-align-center bz-cta__title"><?php echo esc_html__( 'Ready to Expand your Global Reach?', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-white"} -->
<div class="wp-block-button is-style-bz-white"><a class="wp-block-button__link wp-element-button"<?php echo '' !== $buckzy_talk ? ' href="' . esc_url( $buckzy_talk ) . '"' : ''; ?>><?php echo esc_html__( 'Talk to Us', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"buckzy/stats-strip"} /-->
