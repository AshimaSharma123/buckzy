<?php
/**
 * Title: Product: Hero with selector and stats
 * Slug: buckzy/product-hero
 * Categories: buckzy
 * Keywords: product, hero, iban, currency, stats
 * Description: Page heading (h1) with accent words, intro text, display-only IBAN Currency Selector card and three stat cards (Figma Final > Product page 1020:1047, y 88-662).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-product-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-product-hero"><!-- wp:group {"className":"bz-product-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-wrap">

<!-- wp:group {"className":"bz-product-hero__top","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-hero__top">

<!-- wp:heading {"level":1,"className":"bz-product-title bz-product-hero__title"} -->
<h1 class="wp-block-heading bz-product-title bz-product-hero__title"><?php echo esc_html__( 'Global Clearing &', 'buckzy' ); ?> <span class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Settlement Network', 'buckzy' ); ?></span></h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-product-hero__side","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-hero__side">

<!-- wp:paragraph {"className":"bz-product-text bz-product-hero__intro"} -->
<p class="bz-product-text bz-product-hero__intro"><?php echo esc_html__( 'Buckzy proprietary network support payouts into 150+ countries and collections in 50+ markets. Our global network is constantly expanding. If you don’t see your desired region today, get in touch so we can share what’s coming next!', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-product-selector","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-selector">

<!-- wp:heading {"level":2,"className":"bz-product-selector__title"} -->
<h2 class="wp-block-heading bz-product-selector__title"><?php echo esc_html__( 'IBAN Currency Selector', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-product-selector__field"} -->
<p class="bz-product-selector__field"><?php echo esc_html__( 'Select Currency', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-product-selector__note"} -->
<p class="bz-product-selector__note"><?php echo esc_html__( 'Local payment rails and SWIFT availability must be confirmed per currency with Buckzy', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-product-stats","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-stats"><!-- wp:group {"className":"bz-stat","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stat"><!-- wp:paragraph {"align":"center","className":"bz-stat__value"} -->
<p class="has-text-align-center bz-stat__value">150+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"bz-stat__label"} -->
<p class="has-text-align-center bz-stat__label"><?php echo esc_html__( 'PAY-OUT Countries', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-stat","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stat"><!-- wp:paragraph {"align":"center","className":"bz-stat__value"} -->
<p class="has-text-align-center bz-stat__value">50+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"bz-stat__label"} -->
<p class="has-text-align-center bz-stat__label"><?php echo esc_html__( 'Collections', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-stat","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stat"><!-- wp:paragraph {"align":"center","className":"bz-stat__value"} -->
<p class="has-text-align-center bz-stat__value">20+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"bz-stat__label"} -->
<p class="has-text-align-center bz-stat__label"><?php echo esc_html__( 'IBAN Currencies', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
