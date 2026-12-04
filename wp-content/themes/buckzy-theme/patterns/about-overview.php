<?php
/**
 * Title: About Us page: overview (all sections)
 * Slug: buckzy/about-overview
 * Categories: buckzy
 * Keywords: about, about us, company, page, overview, starter
 * Block Types: core/post-content
 * Post Types: page
 * Description: Every About Us section in the Figma order (Final > About Us 1296:5370). Offered as a starter layout for new pages; use it with the "About Us page" template.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The CTA is written inline (not the buckzy/cta-band pattern) because the
 * About Us button reads "Get Started" and has no link until a destination is
 * approved (D7). The About Us design has no stats strip.
 */
?>
<!-- wp:pattern {"slug":"buckzy/about-hero"} /-->

<!-- wp:pattern {"slug":"buckzy/about-powering"} /-->

<!-- wp:pattern {"slug":"buckzy/about-vision"} /-->

<!-- wp:pattern {"slug":"buckzy/about-mission"} /-->

<!-- wp:pattern {"slug":"buckzy/about-leadership"} /-->

<!-- wp:pattern {"slug":"buckzy/about-licensed"} /-->

<!-- wp:pattern {"slug":"buckzy/about-join"} /-->

<!-- wp:group {"className":"bz-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group bz-cta"><!-- wp:heading {"textAlign":"center","className":"bz-cta__title"} -->
<h2 class="wp-block-heading has-text-align-center bz-cta__title"><?php echo esc_html__( 'Ready to Expand your Global Reach?', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-white"} -->
<div class="wp-block-button is-style-bz-white"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Get Started', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"buckzy/newsletter-band"} /-->
