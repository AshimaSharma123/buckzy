<?php
/**
 * Title: Card Issuing page: overview (all sections)
 * Slug: buckzy/card-issuing-overview
 * Categories: buckzy
 * Keywords: card issuing, page, overview, starter
 * Block Types: core/post-content
 * Post Types: page
 * Description: Every Card Issuing Solutions section in the Figma order: hero, A Card Issuing Platform Designed To Scale, Flexible Card Programs, Build. Launch. Grow., Secure Transactions, CTA band ("Get Started", Contact Sales) and stats strip. Use it with the "Card Issuing page" template.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The CTA is written here (not buckzy/cta-band) because Figma's button on this
// page reads "Get Started" (same destination as the hero's Get Started).
$buckzy_start = buckzy_page_url( 'contact-sales' );
?>
<!-- wp:pattern {"slug":"buckzy/card-issuing-hero"} /-->

<!-- wp:pattern {"slug":"buckzy/card-issuing-platform"} /-->

<!-- wp:pattern {"slug":"buckzy/card-issuing-programs"} /-->

<!-- wp:pattern {"slug":"buckzy/card-issuing-grow"} /-->

<!-- wp:pattern {"slug":"buckzy/card-issuing-security"} /-->

<!-- wp:group {"className":"bz-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group bz-cta"><!-- wp:heading {"textAlign":"center","className":"bz-cta__title"} -->
<h2 class="wp-block-heading has-text-align-center bz-cta__title"><?php echo esc_html__( 'Ready to Expand your Global Reach?', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-white"} -->
<div class="wp-block-button is-style-bz-white"><a class="wp-block-button__link wp-element-button"<?php echo '' !== $buckzy_start ? ' href="' . esc_url( $buckzy_start ) . '"' : ''; ?>><?php echo esc_html__( 'Get Started', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"buckzy/stats-strip"} /-->
