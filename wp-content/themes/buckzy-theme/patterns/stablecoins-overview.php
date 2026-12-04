<?php
/**
 * Title: Stablecoins page: overview (all sections)
 * Slug: buckzy/stablecoins-overview
 * Categories: buckzy
 * Keywords: stablecoins, digital assets, page, overview, starter
 * Block Types: core/post-content
 * Post Types: page
 * Description: Every Stablecoins & Digital Assets section in the Figma order: hero, Digital Asset Infrastructure Built to Scale, Traditional finance. Digital asset potential., CTA band ("Talk to Us", Contact Us) and stats strip. Use it with the "Stablecoins page" template.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The CTA is written here (not buckzy/cta-band) because Figma's button reads
// "Talk to Us" (same band and destination as Clearing and Global Accounts).
$buckzy_talk = buckzy_page_url( 'contact-us' );
?>
<!-- wp:pattern {"slug":"buckzy/stablecoins-hero"} /-->

<!-- wp:pattern {"slug":"buckzy/stablecoins-infrastructure"} /-->

<!-- wp:pattern {"slug":"buckzy/stablecoins-traditional"} /-->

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
